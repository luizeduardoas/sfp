<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

$arrMedicamentos = $_SESSION["medicamentos"] ?? array();
if (isset($arrMedicamentos[($_POST["pos"] - 1)])) {
    unset($arrMedicamentos[($_POST["pos"] - 1)]);

    $arrNovo = array();
    foreach ($arrMedicamentos as $medicamento) {
        $arrNovo[] = $medicamento;
    }

    $_SESSION["medicamentos"] = $arrNovo;
    $return["status"] = true;
    $return["msg"] = "Medicamento excluído com sucesso.";
} else {
    $return["status"] = false;
    $return["msg"] = "Não foi encontrado esse medicamento para excluir.";
}

echo json_encode($return);
?>