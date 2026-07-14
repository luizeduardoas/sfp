<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("caso", "paciente", "medico"));

$paciente = new Paciente();
$paciente->setPac_int_codigo($_POST["pac_int_codigo"]);
$medico = new Medico();
$medico->setMed_int_codigo($_POST["med_int_codigo"]);

$caso = new Caso();
$caso->setCas_int_codigo($_POST["cas_int_codigo"]);
$caso->setPaciente($paciente);
$caso->setMedico($medico);
$caso->setCas_var_titulo($_POST["cas_var_titulo"]);
$caso->setCas_dat_prescricao(GF::formatarData($_POST["cas_dat_prescricao"]));
$caso->setCas_cha_status($_POST["cas_cha_status"]);

$casoDao = new CasoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("CASO_INS")) {
            echo json_encode($casoDao->insert($caso));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("CASO_UPD")) {
            echo json_encode($casoDao->update($caso));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("CASO_DEL")) {
            echo json_encode($casoDao->delete($caso));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
