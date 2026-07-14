<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("paciente"));


$paciente = new Paciente();
$paciente->setPac_int_codigo($_POST["pac_int_codigo"]);
$paciente->setPac_var_nome($_POST["pac_var_nome"]);
$paciente->setPac_var_cpf($_POST["pac_var_cpf"]);
$paciente->setPac_cha_sexo($_POST["pac_cha_sexo"]);
$paciente->setPac_int_idade($_POST["pac_int_idade"]);
$paciente->setPac_cha_status($_POST["pac_cha_status"]);

$pacienteDao = new PacienteDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("PACIENTE_INS")) {
            echo json_encode($pacienteDao->insert($paciente));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("PACIENTE_UPD")) {
            echo json_encode($pacienteDao->update($paciente));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("PACIENTE_DEL")) {
            echo json_encode($pacienteDao->delete($paciente));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
