<?php

/**
 * Importação de médicos da base relacional do CNES (dois arquivos CSV da mesma competência,
 * colocados na pasta do servidor e ligados pela chave CO_PROFISSIONAL_SUS):
 *
 *   tbCargaHorariaSusAAAAMM.csv   vínculos: CO_PROFISSIONAL_SUS, NU_REGISTRO, CO_CONSELHO_CLASSE, CO_CBO, UF/município
 *   tbDadosProfissionalSusAAAAMM.csv   dados: CO_PROFISSIONAL_SUS, NO_PROFISSIONAL
 *
 * Passo 1: lê os vínculos e guarda, por profissional, o CRM e a UF (só médicos: conselho 71 ou CBO 225...).
 * Passo 2: lê os dados e, para quem é médico, pega o nome. Grava em lotes só quem ainda não existe.
 * Leitura em streaming (fgetcsv), sem carregar os arquivos na memória.
 */
class CnesImportService {

    const BATCH = 1000;
    const PROGRESSO_A_CADA = 200000;
    const PREFIXO_VINCULOS = 'tbCargaHorariaSus';
    const PREFIXO_DADOS = 'tbDadosProfissionalSus';

    /** colunas aceitas em cada arquivo (nome do cabeçalho em maiúsculo) */
    private static $mapaVinculos = array(
        "id" => array("CO_PROFISSIONAL_SUS"),
        "crm" => array("NU_REGISTRO", "REGISTRO", "NR_REGISTRO", "NU_CRM"),
        "uf" => array("SG_UF_CRM", "UF_CRM", "UF_REGISTRO"),
        "conselho" => array("CO_CONSELHO_CLASSE", "CONSELHO"),
        "cbo" => array("CO_CBO", "CBO"),
        "ibge" => array("CO_MUNICIPIO", "CO_IBGE", "CO_MUNICIPIO_IBGE", "IBGE", "CO_MUN"),
        "ufestab" => array("SG_UF", "UF")
    );
    private static $mapaDados = array(
        "id" => array("CO_PROFISSIONAL_SUS"),
        "nome" => array("NO_PROFISSIONAL", "NOME_PROFISSIONAL", "NOMEPROF")
    );

    /** 2 primeiros dígitos do código IBGE -> sigla da UF */
    private static $ufIbge = array("11" => "RO", "12" => "AC", "13" => "AM", "14" => "RR", "15" => "PA", "16" => "AP", "17" => "TO",
        "21" => "MA", "22" => "PI", "23" => "CE", "24" => "RN", "25" => "PB", "26" => "PE", "27" => "AL", "28" => "SE", "29" => "BA",
        "31" => "MG", "32" => "ES", "33" => "RJ", "35" => "SP", "41" => "PR", "42" => "SC", "43" => "RS",
        "50" => "MS", "51" => "MT", "52" => "GO", "53" => "DF");

    /** pasta onde os arquivos são colocados (FTP) */
    public static function pasta() {
        return ROOT_SYS . "importacoes/importacoes/importadas/";
    }

    /**
     * Competências encontradas na pasta, com os arquivos de cada uma.
     * @return array competencia(AAAAMM) => array("competencia","vinculos","dados","completa")
     */
    public static function listarCompetencias() {
        $res = array();
        foreach ((array) glob(self::pasta() . "*") as $f) {
            if (!is_file($f)) {
                continue;
            }
            $nome = basename($f);
            if (preg_match('/^' . self::PREFIXO_VINCULOS . '(\d{4})[-_]?(\d{2})\.(csv|txt)$/i', $nome, $m)) {
                $tipo = "vinculos";
            } elseif (preg_match('/^' . self::PREFIXO_DADOS . '(\d{4})[-_]?(\d{2})\.(csv|txt)$/i', $nome, $m)) {
                $tipo = "dados";
            } else {
                continue;
            }
            $comp = $m[1] . $m[2];
            if (!isset($res[$comp])) {
                $res[$comp] = array("competencia" => $comp, "vinculos" => null, "dados" => null, "completa" => false);
            }
            $res[$comp][$tipo] = array("nome" => $nome, "tamanho" => filesize($f), "data" => filemtime($f));
        }
        foreach ($res as $c => $r) {
            $res[$c]["completa"] = (!is_null($r["vinculos"]) && !is_null($r["dados"]));
        }
        krsort($res);
        return $res;
    }

    private static function utf8($v) {
        $v = (string) $v;
        return mb_check_encoding($v, 'UTF-8') ? $v : mb_convert_encoding($v, 'UTF-8', 'ISO-8859-1');
    }

    /**
     * Abre o CSV, detecta separador e BOM e mapeia as colunas.
     * @return array|string array(fp, sep, colunas, pos) ou mensagem de erro
     */
    private static function abrirCsv($caminho, $mapa) {
        $fp = @fopen($caminho, 'r');
        if ($fp === false) {
            return "Não foi possível abrir o arquivo " . basename($caminho) . ".";
        }
        $primeira = preg_replace('/^\xEF\xBB\xBF/', '', (string) fgets($fp));
        rewind($fp);
        $sep = (substr_count($primeira, ';') >= substr_count($primeira, ',')) ? ';' : ',';
        $cab = fgetcsv($fp, 0, $sep);
        if (!is_array($cab)) {
            fclose($fp);
            return "O arquivo " . basename($caminho) . " está vazio ou sem cabeçalho.";
        }
        $cab[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $cab[0]);
        $colunas = array();
        $idx = array();
        foreach ($cab as $i => $c) {
            $c = strtoupper(trim(self::utf8($c), " \t\n\r\0\x0B\"'"));
            $colunas[] = $c;
            $idx[$c] = $i;
        }
        $pos = array();
        foreach ($mapa as $campo => $nomes) {
            $pos[$campo] = null;
            foreach ($nomes as $n) {
                if (isset($idx[$n])) {
                    $pos[$campo] = $idx[$n];
                    break;
                }
            }
        }
        return array($fp, $sep, $colunas, $pos);
    }

    private static function falha($msg, $colunas = array()) {
        return array("status" => false, "msg" => $msg, "colunas" => $colunas);
    }

    /**
     * Processa uma competência (AAAAMM).
     * @param callable|null $progresso function($texto)
     */
    public function processar($competencia, $progresso = null) {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');
        ignore_user_abort(true);
        $ini = microtime(true);
        $log = function ($t) use ($progresso) {
            if ($progresso) {
                call_user_func($progresso, $t);
            }
        };
        $comps = self::listarCompetencias();
        if (!isset($comps[$competencia]) || !$comps[$competencia]["completa"]) {
            return self::falha("Os dois arquivos da competência " . $competencia . " (" . self::PREFIXO_VINCULOS . " e " . self::PREFIXO_DADOS . ") precisam estar na pasta de importação.");
        }
        $arqV = self::pasta() . $comps[$competencia]["vinculos"]["nome"];
        $arqD = self::pasta() . $comps[$competencia]["dados"]["nome"];

        // ---------- Passo 1: vínculos ----------
        $log("Passo 1: lendo os vínculos (" . basename($arqV) . ")");
        $a = self::abrirCsv($arqV, self::$mapaVinculos);
        if (is_string($a)) {
            return self::falha($a);
        }
        list($fp, $sep, $colunas, $m) = $a;
        $log("Colunas dos vínculos (" . count($colunas) . "): " . implode(', ', $colunas));
        $falta = array();
        foreach (array("id" => "CO_PROFISSIONAL_SUS", "crm" => "NU_REGISTRO") as $k => $n) {
            if (is_null($m[$k])) {
                $falta[] = $n;
            }
        }
        if (is_null($m["conselho"]) && is_null($m["cbo"])) {
            $falta[] = "CO_CONSELHO_CLASSE ou CO_CBO";
        }
        if (is_null($m["uf"]) && is_null($m["ibge"]) && is_null($m["ufestab"])) {
            $falta[] = "SG_UF_CRM (ou o código do município / UF do estabelecimento)";
        }
        if (count($falta) > 0) {
            fclose($fp);
            return self::falha("O arquivo de vínculos não tem a(s) coluna(s): " . implode('; ', $falta) . ".", $colunas);
        }
        $maior = max(array_filter($m, function ($v) {
                    return !is_null($v);
                }));
        $medicosPorId = array();
        $lidasV = 0;
        $ufDerivada = 0;
        while (($l = fgetcsv($fp, 0, $sep)) !== false) {
            $lidasV++;
            if ($lidasV % self::PROGRESSO_A_CADA == 0) {
                $log(number_format($lidasV, 0, ',', '.') . " vínculos lidos — " . number_format(count($medicosPorId), 0, ',', '.') . " médicos");
            }
            if (count($l) <= $maior) {
                continue;
            }
            $ehMedico = (!is_null($m["conselho"]) && ltrim(trim($l[$m["conselho"]]), '0') === '71')
                    || (!is_null($m["cbo"]) && strncmp(trim($l[$m["cbo"]]), '225', 3) === 0);
            if (!$ehMedico) {
                continue;
            }
            $id = trim($l[$m["id"]]);
            if ($id === '' || isset($medicosPorId[$id])) {
                continue;
            }
            $crm = Medico::normalizarCrm($l[$m["crm"]]);
            if ($crm === '' || strlen($crm) > 10) {
                continue;
            }
            $uf = is_null($m["uf"]) ? '' : Medico::normalizarUf($l[$m["uf"]]);
            if ($uf === '' && !is_null($m["ibge"])) {
                $uf = self::$ufIbge[substr(trim($l[$m["ibge"]]), 0, 2)] ?? '';
                $ufDerivada += ($uf !== '') ? 1 : 0;
            }
            if ($uf === '' && !is_null($m["ufestab"])) {
                $uf = Medico::normalizarUf($l[$m["ufestab"]]);
                $ufDerivada += ($uf !== '') ? 1 : 0;
            }
            $medicosPorId[$id] = $crm . '|' . $uf;
        }
        fclose($fp);
        $log("Vínculos: " . number_format($lidasV, 0, ',', '.') . " linhas, " . number_format(count($medicosPorId), 0, ',', '.') . " médicos identificados");

        // ---------- Passo 2: dados dos profissionais ----------
        $log("Passo 2: lendo os dados dos profissionais (" . basename($arqD) . ")");
        $a = self::abrirCsv($arqD, self::$mapaDados);
        if (is_string($a)) {
            return self::falha($a);
        }
        list($fp, $sep, $colunasD, $d) = $a;
        $log("Colunas dos dados (" . count($colunasD) . "): " . implode(', ', $colunasD));
        if (is_null($d["id"]) || is_null($d["nome"])) {
            fclose($fp);
            return self::falha("O arquivo de dados não tem as colunas CO_PROFISSIONAL_SUS e NO_PROFISSIONAL.", $colunasD);
        }
        $maiorD = max($d["id"], $d["nome"]);

        $mysql = new GDbMysql();
        $mysql->execute("SET @sfp_importacao = 1;", null, false);
        $mysql->close();

        $lidasD = 0;
        $medicos = 0;
        $inseridos = 0;
        $semNome = 0;
        $vistos = array();
        $lote = array();
        while (($l = fgetcsv($fp, 0, $sep)) !== false) {
            $lidasD++;
            if ($lidasD % self::PROGRESSO_A_CADA == 0) {
                $log(number_format($lidasD, 0, ',', '.') . " profissionais lidos — " . number_format($medicos, 0, ',', '.') . " médicos encontrados");
            }
            if (count($l) <= $maiorD) {
                continue;
            }
            $id = trim($l[$d["id"]]);
            if (!isset($medicosPorId[$id])) {
                continue;
            }
            $nome = mb_strtoupper(trim(preg_replace('/\s+/', ' ', self::utf8($l[$d["nome"]]))), 'UTF-8');
            $nome = mb_substr($nome, 0, 100, 'UTF-8');
            if ($nome === '') {
                $semNome++;
                continue;
            }
            $chave = $medicosPorId[$id];
            if (isset($vistos[$chave])) {
                continue;
            }
            $vistos[$chave] = true;
            $medicos++;
            $p = explode('|', $chave);
            $lote[] = array($nome, $p[0], $p[1]);
            if (count($lote) >= self::BATCH) {
                $inseridos += $this->gravarLote($mysql, $lote);
                $lote = array();
            }
        }
        if (count($lote) > 0) {
            $inseridos += $this->gravarLote($mysql, $lote);
        }
        fclose($fp);
        $mysql2 = new GDbMysql();
        $mysql2->execute("SET @sfp_importacao = 0;", null, false);
        $mysql2->close();

        return array("status" => true, "msg" => "Importação concluída.",
            "lidasVinculos" => $lidasV, "medicosIdentificados" => count($medicosPorId), "lidasDados" => $lidasD,
            "medicos" => $medicos, "inseridos" => $inseridos, "existentes" => $medicos - $inseridos,
            "semNome" => $semNome, "ufDerivada" => $ufDerivada, "tempo" => round(microtime(true) - $ini, 1));
    }

    /** grava um lote; quem já existe (CRM + UF) é ignorado. Retorna quantos foram inseridos */
    private function gravarLote($mysql, $lote) {
        $valores = array();
        $param = array("");
        foreach ($lote as $r) {
            $valores[] = "(?,?,?,'A')";
            $param[0] .= "sss";
            $param[] = $r[0];
            $param[] = $r[1];
            $param[] = $r[2];
        }
        $mysql->execute("INSERT IGNORE INTO medico (med_var_nome, med_var_crm, med_cha_uf, med_cha_status) VALUES " . implode(',', $valores), $param, false);
        $qtd = max(0, (int) $mysql->affectedRows());
        $mysql->close();
        return $qtd;
    }

}
