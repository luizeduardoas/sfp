<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

function solicitarPreAutorizacao($post) {

    GF::import(array("caso", "preco", "medicamento", "estado", "simulacao", "paciente", "medico"));

    $sim_dat_venda = date("Y-m-d");
    // <editor-fold defaultstate="collapsed" desc="Valida Data Prescrição">
    $arrPrescricao = explode("/", $post["sim_dat_prescricao"]);
    $sim_dat_prescricao = date($arrPrescricao[2] . '-' . $arrPrescricao[1] . '-' . $arrPrescricao[0]);
    if (!checkdate($arrPrescricao[1], $arrPrescricao[0], $arrPrescricao[2])) {
        $return["status"] = false;
        $return["msg"] = "A data de prescrição está inválida.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    // </editor-fold>
    // <editor-fold defaultstate="collapsed" desc="Validar Aluno">
    $aluno = new Aluno();
    $aluno = getAlunoSessao();
    if (is_null($aluno)) {
        $return["status"] = false;
        $return["msg"] = "Aluno não foi localizado para solicitar Pré-Autorização.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    // </editor-fold>
    // <editor-fold defaultstate="collapsed" desc="Validar Estado">
    $estado = new Estado();
    $estado->setEst_cha_sigla($post["est_cha_sigla"]);
    $estadoDao = new EstadoDao();
    $estado = $estadoDao->selectById($estado);
    if ($estado->getEst_cha_status() != 'A') {
        $return["status"] = false;
        $return["msg"] = "Estado não foi localizado para solicitar Pré-Autorização.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    // </editor-fold>
    $est_cha_sigla = $estado->getEst_cha_sigla();
    // <editor-fold defaultstate="collapsed" desc="Validar Caso">
    $caso = new Caso();
    $caso->setCas_int_codigo($post["cas_int_codigo"]);
    $casoDao = new CasoDao();
    $caso = $casoDao->selectById($caso);
    if ($caso->getCas_cha_status() != 'A') {
        $return["status"] = false;
        $return["msg"] = "Caso não foi localizado para solicitar Pré-Autorização.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    // </editor-fold>
    $cas_int_codigo = $caso->getCas_int_codigo();
    // <editor-fold defaultstate="collapsed" desc="Validar Paciente">
    $paciente = new Paciente();
    $paciente->setPac_var_cpf($post["pac_var_cpf"]);
    $pacienteDao = new PacienteDao();
    $paciente = $pacienteDao->selectByCpf($paciente);
//    if ($paciente->getPac_cha_status() != 'A') {
//        $return["status"] = false;
//        $return["msg"] = "Paciente não foi localizado para solicitar Pré-Autorização.";
//        $return["sim_int_codigo"] = null;
//        return $return;
//    }
    // </editor-fold>
    $pac_int_codigo = $paciente->getPac_int_codigo();
    // <editor-fold defaultstate="collapsed" desc="Validar Médico">
    $medico = new Medico();
    $medico->setMed_var_crm($post["med_var_crm"] . '-' . $post["med_cha_uf"]);
    $medicoDao = new MedicoDao();
    $medico = $medicoDao->selectByCrm($medico);
//    if ($medico->getMed_cha_status() != 'A') {
//        $return["status"] = false;
//        $return["msg"] = "Médico não foi localizado para solicitar Pré-Autorização.";
//        $return["sim_int_codigo"] = null;
//        return $return;
//    }
    // </editor-fold>
    $med_int_codigo = $medico->getMed_int_codigo();
    // <editor-fold defaultstate="collapsed" desc="Validar Medicamentos">
    $arrMedicamentosSessao = $_SESSION["medicamentos"];
    if (!empty($arrMedicamentosSessao)) {
        $i = 0;
        foreach ($arrMedicamentosSessao as $arr) {
            $i++;
            $medicamento = new Medicamento();
            $medicamento->setMed_var_ean($arr["med_var_ean"]);
            $medicamentoDao = new MedicamentoDao();
            $medicamento = $medicamentoDao->selectByEan($medicamento);
            if (is_null($medicamento->getMed_var_nome())) {
                $return["status"] = false;
                $return["msg"] = "Medicamento da linha <b>$i</b> não foi localizado para solicitar Pré-Autorização.";
                $return["sim_int_codigo"] = null;
                return $return;
            }
        }
    } else {
        $return["status"] = false;
        $return["msg"] = "Nenhum medicamento foi incluído para solicitar Pré-Autorização.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    // </editor-fold>
    $alu_int_codigo = $aluno->getAlu_int_codigo();

    $mysql = new GDbMysql();
    $mysql->autoCommit(false);
    try {
        $param = array("iisssii", $cas_int_codigo, $alu_int_codigo, $est_cha_sigla, $sim_dat_venda, $sim_dat_prescricao, $med_int_codigo, $pac_int_codigo);
        $mysql->execute("INSERT INTO simulacao ( cas_int_codigo, alu_int_codigo, est_cha_sigla, sim_dti_criacao, sim_dat_venda, sim_dat_prescricao, med_int_codigo, pac_int_codigo ) VALUES (?,?,?,NOW(),?,?,?,?);", $param, false);
        $sim_int_codigo = $mysql->insertId();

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
            $ms_dec_valor_maximo = calcularValorMaximo($menor_valor, $principio->getPri_dec_taxa());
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
                "cpf" => $post["pac_var_cpf"],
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
                "crm_uf" => $post["med_cha_uf"],
                "crm" => $post["med_var_crm"],
                "participa" => $medicamento->getMed_cha_participa()
            );

            $arrValidacao = validarPreAutorizacao($arrValidar);

            if ($arrValidacao["ms_cha_status"] == 'P') {
                $arrValidacao = validarRestricoesPreAutorizacao($arrMedicamentosSessao, $arr["med_var_ean"], $principio->getPri_int_codigo());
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

        // <editor-fold desc="Passo 4: grava os itens da simulação">
        foreach ($itens as $item) {
            $arrValidacao = $item["validacao"];
            $param = array("iiiisssssssss", $item["medicamento"]->getMed_int_codigo(), $sim_int_codigo, $item["arr"]["mc_int_quantidade"], $item["arr"]["mc_var_posologia"], $item["total_referencia"], $item["arr"]["mc_dec_preco"], $item["principio"]->getPri_dec_taxa(), $item["ms_dec_valor_maximo"], $arrValidacao["ms_cha_status"], $item["ms_dec_valor_ms"], $item["ms_dec_valor_cliente"], $arrValidacao["ms_var_autorizacao"], $arrValidacao["ret_cha_codigo"]);
            $mysql->execute("INSERT INTO medicamento_simulacao ( med_int_codigo, sim_int_codigo, ms_int_quantidade, ms_int_posologia, ms_dec_valor_referencia, ms_dec_valor_venda, ms_dec_taxa, ms_dec_valor_maximo, ms_cha_status, ms_dec_valor_ms, ms_dec_valor_cliente, ms_var_autorizacao, ret_cha_codigo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?);", $param, false);
        }
        // </editor-fold>

        $mysql->commit();
        $return["status"] = true;
        $return["msg"] = 'Solicitação de Pré-Autorização realizada com sucesso.';
        $return["sim_int_codigo"] = $sim_int_codigo;
    } catch (GDbException $e) {
        $mysql->rollback();
        $return["status"] = false;
        $return["msg"] = $e->getError();
        $return["sim_int_codigo"] = null;
    }
    return $return;
}

function validarPreAutorizacao($arrValidar) {
    $arrValidacao["ms_cha_status"] = 'P';
    $arrValidacao["ms_var_autorizacao"] = null;
    $arrValidacao["ret_cha_codigo"] = null;

    // restrição por Paciente
    $paciente = new Paciente();
    $paciente->setPac_var_cpf($arrValidar["cpf"]);
    $pacienteDao = new PacienteDao();
    $paciente = $pacienteDao->selectByCpf($paciente);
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
    $medico->setMed_var_crm($arrValidar["crm"] . '-' . $arrValidar["crm_uf"]);
    $medicoDao = new MedicoDao();
    $medico = $medicoDao->selectByCrm($medico);
    if ($medico->getMed_cha_status() != 'A') {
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

function validarRestricoesPreAutorizacao($arrMedicamentosSessao, $med_var_ean, $pri_int_codigo) {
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

function calcularValorMaximo($preco, $taxa) {
    $valor = ($preco * ($taxa / 100));
    return $valor;
}

echo json_encode(solicitarPreAutorizacao($_POST));
?>