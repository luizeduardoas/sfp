<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GF::import(array("medicamentoCaso", "medicamento", "caso"));

$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_POST["med_int_codigo"]);
$caso = new Caso();
$caso->setCas_int_codigo($_POST["cas_int_codigo"]);

$medicamentoCaso = new MedicamentoCaso();
$medicamentoCaso->setMedicamento($medicamento);
$medicamentoCaso->setCaso($caso);
$medicamentoCaso->setMc_int_quantidade($_POST["mc_int_quantidade"] ?? null);
$medicamentoCaso->setMc_var_posologia($_POST["mc_var_posologia"] ?? null);
$medicamentoCaso->setMc_dec_preco($_POST["mc_dec_preco"] ?? null);

$medicamentoCasoDao = new MedicamentoCasoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTOCASO_INS")) {
            echo json_encode($medicamentoCasoDao->insert($medicamentoCaso));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTOCASO_UPD")) {
            echo json_encode($medicamentoCasoDao->update($medicamentoCaso));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTOCASO_DEL")) {
            echo json_encode($medicamentoCasoDao->delete($medicamentoCaso));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
