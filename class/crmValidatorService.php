<?php

/**
 * Validação de CRM sob demanda: primeiro a base local (cache) e, se o médico não existir,
 * consulta a busca pública do CFM e grava o resultado na base para as próximas consultas.
 *
 * Retorno de validar(): array com
 *   encontrado (bool), origem ("local" | "cfm" | "nao_encontrado" | "erro_api"),
 *   codigo, nome, crm (ex.: 4582-SE), status ('A' | 'I') e mensagem (quando houver).
 *
 * Atenção: o endereço e o formato do CFM não são uma API oficial/documentada e podem mudar
 * ou exigir captcha. Qualquer falha cai em "erro_api" e não trava o atendimento.
 */
class CrmValidatorService {

    const URL_CFM = 'https://portal.cfm.org.br/api_rest_php/api/v1/medicos/buscar_medicos';
    const TIMEOUT = 6;
    /**
     * Consulta ao vivo no CFM DESLIGADA: o portal exige captcha resolvido por uma pessoa e o CFM não tem API pública sem chave.
     * Enquanto não houver fonte oficial (arquivo TOTAL.zip ou web service com chave), só vale a base local.
     * Para religar uma fonte oficial no futuro, troque para true e ajuste consultarCfm().
     */
    const CONSULTAR_CFM = false;
    const MSG_NAO_ENCONTRADO_BASE = 'Médico não encontrado na base. O CRM não foi validado, mas a simulação segue normalmente.';
    const MSG_ERRO = 'Não foi possível consultar o CFM no momento.';

    /** motivo técnico da última falha na consulta ao CFM (ex.: "HTTP 403"); vai para o log e para a mensagem */
    private $ultimoErro = '';

    private function msgErro() {
        return self::MSG_ERRO . ($this->ultimoErro !== '' ? ' (' . $this->ultimoErro . ')' : '');
    }

    /** grava o diagnóstico da consulta ao CFM em importacoes/importacoes/logs/CFM_AAAA-MM-DD.txt */
    private function registrar($crm, $uf, $detalhe, $corpo = '') {
        $dir = dirname(__DIR__) . '/importacoes/importacoes/logs/';
        if (!is_dir($dir)) {
            return;
        }
        $linha = date('Y-m-d H:i:s') . ' CRM ' . $crm . '-' . $uf . ' | ' . $detalhe . ($corpo !== '' ? ' | ' . substr(preg_replace('/\s+/', ' ', $corpo), 0, 700) : '') . "\n";
        @file_put_contents($dir . 'CFM_' . date('Y-m-d') . '.txt', $linha, FILE_APPEND);
    }

    public function validar($crm, $uf) {
        $crm = Medico::normalizarCrm($crm);
        $uf = Medico::normalizarUf($uf);
        if ($crm === '' || strlen($uf) != 2) {
            return array("encontrado" => false, "origem" => "nao_encontrado", "mensagem" => "Informe o CRM e a UF do CRM.");
        }
        // 1) base local
        $local = $this->buscarLocal($crm, $uf);
        if (!is_null($local)) {
            return $this->resposta($local, "local");
        }
        // 2) CFM (desligado: ver CONSULTAR_CFM)
        if (!self::CONSULTAR_CFM) {
            return array("encontrado" => false, "origem" => "nao_encontrado", "mensagem" => self::MSG_NAO_ENCONTRADO_BASE);
        }
        $cfm = $this->consultarCfm($crm, $uf);
        if ($cfm === false) {
            return array("encontrado" => false, "origem" => "erro_api", "mensagem" => $this->msgErro());
        }
        if (is_null($cfm)) {
            return array("encontrado" => false, "origem" => "nao_encontrado", "mensagem" => "CRM não encontrado no CFM.");
        }
        $medico = new Medico();
        $medico->setMed_var_nome($cfm["nome"]);
        $medico->setMed_var_crm($crm);
        $medico->setMed_cha_uf($uf);
        $medico->setMed_cha_status($cfm["status"]);
        (new MedicoDao())->insert($medico);
        $salvo = $this->buscarLocal($crm, $uf);
        if (is_null($salvo)) {
            return array("encontrado" => false, "origem" => "erro_api", "mensagem" => $this->msgErro());
        }
        return $this->resposta($salvo, "cfm");
    }

    /** @return Medico|null */
    private function buscarLocal($crm, $uf) {
        $medico = new Medico();
        $medico->setMed_var_crm($crm);
        $medico->setMed_cha_uf($uf);
        $medico = (new MedicoDao())->selectByCrm($medico);
        return is_null($medico->getMed_int_codigo()) ? null : $medico;
    }

    private function resposta($medico, $origem) {
        return array("encontrado" => true, "origem" => $origem, "codigo" => $medico->getMed_int_codigo(),
            "nome" => $medico->getMed_var_nome(), "crm" => $medico->getCrmCompleto(), "status" => $medico->getMed_cha_status());
    }

    /** corpo JSON enviado ao CFM (público para a ferramenta de teste) */
    public static function montarCorpo($crm, $uf) {
        return json_encode(array(array(
                "medico" => array("nome" => "", "ufMedico" => $uf, "crmMedico" => $crm, "municipioMedico" => "", "tipoInscricaoMedico" => "",
                    "situacaoMedico" => "", "detalheMedico" => "", "especialidadeMedico" => "", "areaAtuacaoMedico" => ""),
                "page" => 1, "pageNumber" => 1, "pageSize" => 10,
                "inscricao" => $crm, "uf" => $uf)));
    }

    /** POST bruto: array(http, corpo|false, erro, ms). Não interpreta nada. */
    public static function requisitar($url, $corpoJson, $metodo = 'POST') {
        $ini = microtime(true);
        $ch = curl_init($url);
        $opts = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => array("Content-Type: application/json", "Accept: application/json"),
            CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36"
        );
        if ($metodo === 'POST') {
            $opts[CURLOPT_POST] = true;
            $opts[CURLOPT_POSTFIELDS] = $corpoJson;
        }
        curl_setopt_array($ch, $opts);
        $corpo = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $erro = curl_error($ch);
        curl_close($ch);
        return array("http" => $http, "corpo" => $corpo, "erro" => $erro, "ms" => (int) round((microtime(true) - $ini) * 1000));
    }

    public static function explicarHttp($http) {
        if ($http == 404) {
            return ': endereço da consulta não existe no CFM';
        }
        if ($http == 403 || $http == 429) {
            return ': consulta bloqueada pelo CFM';
        }
        if ($http >= 500) {
            return ': serviço do CFM indisponível';
        }
        return '';
    }

    /**
     * @return array|null|false array(nome, status) se achou; null se o CFM respondeu e não achou; false se falhou
     */
    private function consultarCfm($crm, $uf) {
        $this->ultimoErro = '';
        if (!function_exists('curl_init')) {
            $this->ultimoErro = 'extensão cURL do PHP não habilitada';
            $this->registrar($crm, $uf, $this->ultimoErro);
            return false;
        }
        $r = self::requisitar(self::URL_CFM, self::montarCorpo($crm, $uf));
        $resp = $r["corpo"];
        $http = $r["http"];
        $erroCurl = $r["erro"];
        if ($resp === false) {
            $this->ultimoErro = 'sem conexão: ' . $erroCurl;
            $this->registrar($crm, $uf, $this->ultimoErro);
            return false;
        }
        if ($http != 200) {
            $this->ultimoErro = 'HTTP ' . $http . self::explicarHttp($http);
            $this->registrar($crm, $uf, $this->ultimoErro, $resp);
            return false;
        }
        $json = json_decode($resp, true);
        if (!is_array($json)) {
            $this->ultimoErro = 'resposta fora do formato esperado';
            $this->registrar($crm, $uf, $this->ultimoErro, $resp);
            return false;
        }
        // captcha / bloqueio
        if (isset($json["status"]) && $json["status"] === 'error') {
            $this->ultimoErro = 'o CFM recusou a consulta (possível captcha)';
            $this->registrar($crm, $uf, $this->ultimoErro, $resp);
            return false;
        }
        $lista = $json["dados"] ?? ($json["data"] ?? $json);
        if (!is_array($lista)) {
            return null;
        }
        $semCampos = false;
        foreach ($lista as $item) {
            if (!is_array($item)) {
                continue;
            }
            $nome = $item["NM_MEDICO"] ?? ($item["nome"] ?? '');
            $reg = $item["NU_CRM"] ?? ($item["CRM"] ?? ($item["inscricao"] ?? null));
            $ufItem = $item["SG_UF"] ?? ($item["UF"] ?? ($item["uf"] ?? ($item["ufMedico"] ?? ($item["UF_CRM"] ?? ($item["SG_UF_CRM"] ?? null)))));
            // só vale o registro com número E UF idênticos aos informados; sem esses campos não dá para confirmar
            if (is_null($reg) || is_null($ufItem)) {
                $semCampos = true;
                continue;
            }
            if ($nome === '' || Medico::normalizarCrm($reg) !== $crm || Medico::normalizarUf($ufItem) !== $uf) {
                continue;
            }
            $sit = strtoupper(trim((string) ($item["SITUACAO"] ?? ($item["situacao"] ?? ''))));
            $nome = mb_substr(mb_strtoupper(trim(preg_replace('/\s+/', ' ', $nome)), 'UTF-8'), 0, 100, 'UTF-8');
            return array("nome" => $nome, "status" => in_array($sit, array('A', 'ATIVO', 'REGULAR'), true) ? 'A' : 'I');
        }
        if ($semCampos) {
            $this->ultimoErro = 'resposta do CFM sem CRM/UF para conferir';
            $this->registrar($crm, $uf, $this->ultimoErro, $resp);
            return false;
        }
        return null;
    }

}
