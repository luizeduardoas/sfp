<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

require_once(ROOT_SYS_CLASS . "motorSimulacao.php");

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
    // <editor-fold defaultstate="collapsed" desc="Validar Usuário">
    $usuarioSessao = getUsuarioSessao();
    if (is_null($usuarioSessao)) {
        $return["status"] = false;
        $return["msg"] = "Usuário não foi identificado para solicitar Pré-Autorização.";
        $return["sim_int_codigo"] = null;
        return $return;
    }
    $empresaSessao = carregarEmpresaSessao();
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
    $medico->setMed_var_crm($post["med_var_crm"]);
    $medico->setMed_cha_uf($post["med_cha_uf"]);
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
    $arrMedicamentosSessao = $_SESSION["medicamentos"] ?? null;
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
    $usu_int_codigo = $usuarioSessao->getUsu_int_codigo();
    $emp_int_codigo = is_null($empresaSessao) ? null : $empresaSessao->getEmp_int_codigo();

    $mysql = new GDbMysql();
    $mysql->autoCommit(false);
    try {
        $param = array("iiisssii", $cas_int_codigo, $usu_int_codigo, $emp_int_codigo, $est_cha_sigla, $sim_dat_venda, $sim_dat_prescricao, $med_int_codigo, $pac_int_codigo);
        $mysql->execute("INSERT INTO simulacao ( cas_int_codigo, usu_int_codigo, emp_int_codigo, est_cha_sigla, sim_dti_criacao, sim_dat_venda, sim_dat_prescricao, med_int_codigo, pac_int_codigo ) VALUES (?,?,?,?,NOW(),?,?,?,?);", $param, false);
        $sim_int_codigo = $mysql->insertId();

        // Passos 1 a 3 (valida cada item e aplica a quantidade mínima/máxima por princípio): ver class/motorSimulacao.php
        $itens = MotorSimulacao::avaliar($estado, $sim_dat_prescricao, $post["pac_var_cpf"], $post["med_var_crm"], $post["med_cha_uf"], $arrMedicamentosSessao);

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


echo json_encode(solicitarPreAutorizacao($_POST));
?>