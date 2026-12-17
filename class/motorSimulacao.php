<?php

/**
 * Motor de regras da simulação (pré-autorização).
 *
 * Reúne as regras de aprovação/negação dos medicamentos, independentes de tela,
 * Caso, Usuário ou sessão, para serem usadas pelo simulador de casos e pelo
 * simulador real. Esta primeira versão apenas MOVEU o código que estava em
 * simulacao/exec.php, sem alterar nenhuma regra.
 */
class MotorSimulacao {

    /**
     * Avalia os itens de uma simulação (passos 1 a 3: valida cada item e aplica a
     * quantidade mínima/máxima por princípio ativo). Não grava nada no banco.
     *
     * @param Estado $estado
     * @param string $sim_dat_prescricao data da prescrição (Y-m-d)
     * @param string $cpf CPF do paciente
     * @param string $crm número do CRM do médico
     * @param string $crm_uf UF do CRM do médico
     * @param array $arrMedicamentosSessao itens: med_var_ean, mc_int_quantidade, mc_var_posologia, mc_dec_preco
     * @param Paciente|null $paciente paciente já carregado (simulação real, com idade calculada); null = busca pelo CPF (casos)
     * @param bool $exigirMedico true (casos): médico fora da base nega o item (30S); false (simulação livre): só nega se o médico existir e estiver inativo
     * @return array itens avaliados (ver chaves em $itens abaixo), com "validacao" (status e código de retorno)
     */
    public static function avaliar($estado, $sim_dat_prescricao, $cpf, $crm, $crm_uf, $arrMedicamentosSessao, $paciente = null, $exigirMedico = true) {
        GF::import(array("preco", "medicamento", "paciente", "medico", "principio"));

        // <editor-fold desc="Passo 1: valida cada item (exceto quantidade por princípio) e soma as quantidades candidatas por princípio">
        $itens = array();
        $qtdCandidataPorPrincipio = array();
        foreach ($arrMedicamentosSessao as $arr) {
            $medicamento = new Medicamento();
            $medicamento->setMed_var_ean($arr["med_var_ean"]);
            $medicamentoDao = new MedicamentoDao();
            $medicamento = $medicamentoDao->selectByEan($medicamento);
            $principio = $medicamento->getPrincipio();
            $intercambialidade = $medicamento->getIntercambialidade();

            $preco = new Preco();
            $precoDao = new PrecoDao();
            $preco = $precoDao->selectByPrincipioAndEstado($principio, $estado);
            $preco_referencia = ($preco->getPre_dec_valor_referencia() * $medicamento->getMed_int_quantidade_apresentacao());
            $total_referencia = ($preco_referencia * $arr["mc_int_quantidade"]);
            $preco_farmacia = $arr["mc_dec_preco"];
            $total_farmacia = ($preco_farmacia * $arr["mc_int_quantidade"]);

            $menor_valor = ($total_farmacia < $total_referencia) ? $total_farmacia : $total_referencia;
            $ms_dec_valor_maximo = self::calcularValorMaximo($menor_valor, $principio->getPri_dec_taxa());
            $ms_dec_valor_cliente = ($total_farmacia - $ms_dec_valor_maximo);
            $ms_dec_valor_ms = $ms_dec_valor_maximo;

            $arrValidar = array(
                "valor_referencia" => $preco->getPre_dec_valor_referencia(),
                "total_referencia" => $total_referencia,
                "total_farmacia" => $total_farmacia,
                "preco" => $arr["mc_dec_preco"],
                "menor_valor" => $menor_valor,
                "taxa" => $principio->getPri_dec_taxa(),
                "valor_maximo" => $ms_dec_valor_maximo,
                "idade_minima" => $principio->getPri_int_idade_minima(),
                "idade_maxima" => $principio->getPri_int_idade_maxima(),
                "cpf" => $cpf,
                "qtd_minima" => $principio->getPri_int_quantidade_minima(),
                "qtd_maxima" => $principio->getPri_int_quantidade_maxima(),
                "qtd_apresentacao" => $medicamento->getMed_int_quantidade_apresentacao(),
                "qtd" => $arr["mc_int_quantidade"],
                "posologia" => $arr["mc_var_posologia"],
                "restricao_sexo" => $principio->getPri_cha_sexo(),
                "validade" => $principio->getPri_int_validade(),
                "data_prescricao" => $sim_dat_prescricao,
                "principo" => $principio->getPri_int_codigo(),
                "intercambialidade" => $intercambialidade->getInt_int_codigo(),
                "crm_uf" => $crm_uf,
                "crm" => $crm,
                "exigir_medico" => $exigirMedico,
                "participa" => $medicamento->getMed_cha_participa(),
                "paciente" => $paciente
            );

            $arrValidacao = self::validarItem($arrValidar);

            if ($arrValidacao["ms_cha_status"] == 'P') {
                $arrValidacao = self::validarRestricoes($arrMedicamentosSessao, $arr["med_var_ean"], $principio->getPri_int_codigo());
            }

            $pri_cod = $principio->getPri_int_codigo();
            $qtd_item = ($arr["mc_int_quantidade"] * $medicamento->getMed_int_quantidade_apresentacao());

            // só itens que passaram nas demais regras contam para a soma do princípio
            if ($arrValidacao["ms_cha_status"] == 'P') {
                if (!isset($qtdCandidataPorPrincipio[$pri_cod])) {
                    $qtdCandidataPorPrincipio[$pri_cod] = 0;
                }
                $qtdCandidataPorPrincipio[$pri_cod] += $qtd_item;
            }

            $itens[] = array(
                "arr" => $arr,
                "medicamento" => $medicamento,
                "principio" => $principio,
                "pri_cod" => $pri_cod,
                "qtd_item" => $qtd_item,
                "total_referencia" => $total_referencia,
                "ms_dec_valor_maximo" => $ms_dec_valor_maximo,
                "ms_dec_valor_ms" => $ms_dec_valor_ms,
                "ms_dec_valor_cliente" => $ms_dec_valor_cliente,
                "validacao" => $arrValidacao
            );
        }
        // </editor-fold>

        // <editor-fold desc="Passo 2: quantidade MÍNIMA por princípio (soma das apresentações)">
        // se a soma das apresentações do princípio não atingir o mínimo, reprova todas
        foreach ($itens as $i => $item) {
            if ($item["validacao"]["ms_cha_status"] == 'P') {
                $qtd_minima = $item["principio"]->getPri_int_quantidade_minima();
                if ($qtdCandidataPorPrincipio[$item["pri_cod"]] < $qtd_minima) {
                    $itens[$i]["validacao"]["ms_cha_status"] = 'N';
                    $itens[$i]["validacao"]["ms_var_autorizacao"] = null;
                    $itens[$i]["validacao"]["ret_cha_codigo"] = "02SM";
                }
            }
        }
        // </editor-fold>

        // <editor-fold desc="Passo 3: quantidade MÁXIMA por princípio (aprova na ordem até o limite, reprova o excedente)">
        $acumuladoPorPrincipio = array();
        foreach ($itens as $i => $item) {
            if ($item["validacao"]["ms_cha_status"] == 'P') {
                $pri_cod = $item["pri_cod"];
                $qtd_maxima = $item["principio"]->getPri_int_quantidade_maxima();
                $qtd_acumulada = isset($acumuladoPorPrincipio[$pri_cod]) ? $acumuladoPorPrincipio[$pri_cod] : 0;
                if (($qtd_acumulada + $item["qtd_item"]) > $qtd_maxima) {
                    $itens[$i]["validacao"]["ms_cha_status"] = 'N';
                    $itens[$i]["validacao"]["ms_var_autorizacao"] = null;
                    $itens[$i]["validacao"]["ret_cha_codigo"] = "02SM";
                } else {
                    $acumuladoPorPrincipio[$pri_cod] = $qtd_acumulada + $item["qtd_item"];
                }
            }
        }
        // </editor-fold>


        return $itens;
    }

    public static function validarItem($arrValidar) {
        $arrValidacao["ms_cha_status"] = 'P';
        $arrValidacao["ms_var_autorizacao"] = null;
        $arrValidacao["ret_cha_codigo"] = null;

        // restrição por Paciente
        $paciente = $arrValidar["paciente"] ?? null;
        if (is_null($paciente)) {
            $paciente = new Paciente();
            $paciente->setPac_var_cpf($arrValidar["cpf"]);
            $pacienteDao = new PacienteDao();
            $paciente = $pacienteDao->selectByCpf($paciente);
        }
        if ($paciente->getPac_cha_status() != 'A') {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "18S";
            return $arrValidacao;
        }

        // restrição por sexo
        if ($arrValidar["restricao_sexo"] != 'A') {
            if ($arrValidar["restricao_sexo"] != $paciente->getPac_cha_sexo()) {
                $arrValidacao["ms_cha_status"] = 'N';
                $arrValidacao["ret_cha_codigo"] = "47S";
                return $arrValidacao;
            }
        }

        // restrição por idade acima
        if ($paciente->getPac_int_idade() <= $arrValidar["idade_minima"] && $arrValidar["idade_minima"] != $arrValidar["idade_maxima"]) {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "110S";
            return $arrValidacao;
        }
    
        // restrição por idade Entre valores
        if ($paciente->getPac_int_idade() <= $arrValidar["idade_minima"] || $paciente->getPac_int_idade() >= $arrValidar["idade_maxima"]) {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "36SM";
            return $arrValidacao;
        }


        // restrição por CRM
        $medico = new Medico();
        $medico->setMed_var_crm($arrValidar["crm"]);
        $medico->setMed_cha_uf($arrValidar["crm_uf"]);
        $medicoDao = new MedicoDao();
        $medico = $medicoDao->selectByCrm($medico);
        $medicoNaBase = !is_null($medico->getMed_int_codigo());
        if ($medico->getMed_cha_status() != 'A' && ($medicoNaBase || ($arrValidar["exigir_medico"] ?? true))) {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "30S";
            return $arrValidacao;
        }

        // validade da receita
        $data_validade = date('Y-m-d', strtotime($arrValidar["data_prescricao"] . ' + ' . $arrValidar["validade"] . ' days'));
        if (strtotime($data_validade) < strtotime(date('Y-m-d'))) {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "24S";
            return $arrValidacao;
        }


        // medicamento não participa do programa
        if ($arrValidar["participa"] == 'N') {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "34SM";
            return $arrValidacao;
        }

        // o preço informado não pode ser maior que o valor máximo do medicamento (calculado pelo menor valor (V Referência ou V Compra) * taxa)
        if ($arrValidar["taxa"] == 100) {
            if ($arrValidar["total_farmacia"] > $arrValidar["total_referencia"]) {
                $arrValidacao["ms_cha_status"] = 'N';
                $arrValidacao["ret_cha_codigo"] = "33SM";
                return $arrValidacao;
            }
        }

        // valor de venda é menor que R$ 1,00
        if (($arrValidar["menor_valor"]) < 1) {
            $arrValidacao["ms_cha_status"] = 'N';
            $arrValidacao["ret_cha_codigo"] = "30SM";
            return $arrValidacao;
        }

        // Obs.: as quantidades MÍNIMA e MÁXIMA por princípio ativo são validadas
        // em solicitarPreAutorizacao, somando as quantidades de todas as
        // apresentações do mesmo princípio incluídas na simulação.

        return $arrValidacao;
    }

    public static function validarRestricoes($arrMedicamentosSessao, $med_var_ean, $pri_int_codigo) {
        GF::import(array("principio"));

        $arrValidacao["ms_cha_status"] = 'P';
        $arrValidacao["ms_var_autorizacao"] = null;
        $arrValidacao["ret_cha_codigo"] = null;

        // existe restrição de princípio ativo
        $arrPrincipiosRestritos = array();
        $mysql = new GDbMysql();
        $mysql->execute("SELECT pri.pri_int_codigo FROM principio pri INNER JOIN restricao_principio rp ON (rp.pri_int_codigo_restrito = pri.pri_int_codigo) WHERE rp.pri_int_codigo = ? ", array("i", $pri_int_codigo));
        while ($mysql->fetch()) {
            $arrPrincipiosRestritos[] = $mysql->res["pri_int_codigo"];
        }
        $mysql->close();
        foreach ($arrMedicamentosSessao as $arr) {
            if ($arr["med_var_ean"] != $med_var_ean) {
                $medicamento = new Medicamento();
                $medicamento->setMed_var_ean($arr["med_var_ean"]);
                $medicamentoDao = new MedicamentoDao();
                $medicamento = $medicamentoDao->selectByEan($medicamento);
                if (in_array($medicamento->getPrincipio()->getPri_int_codigo(), $arrPrincipiosRestritos)) {
                    $arrValidacao["ms_cha_status"] = 'N';
                    $arrValidacao["ret_cha_codigo"] = "27S";
                    return $arrValidacao;
                }
            }
        }

        return $arrValidacao;
    }

    public static function calcularValorMaximo($preco, $taxa) {
        $valor = ($preco * ($taxa / 100));
        return $valor;
    }
}
