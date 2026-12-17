<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("medico"));


$medico = new Medico();
$medico->setMed_int_codigo($_POST["med_int_codigo"]);
$medico->setMed_var_nome($_POST["med_var_nome"]);
$medico->setMed_var_crm(Medico::normalizarCrm($_POST["med_var_crm"]));
$medico->setMed_cha_uf(Medico::normalizarUf($_POST["med_cha_uf"] ?? ''));
$medico->setMed_cha_status($_POST["med_cha_status"]);

$medicoDao = new MedicoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("MEDICO_INS")) {
            echo json_encode($medicoDao->insert($medico));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("MEDICO_UPD")) {
            echo json_encode($medicoDao->update($medico));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("MEDICO_DEL")) {
            echo json_encode($medicoDao->delete($medico));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
