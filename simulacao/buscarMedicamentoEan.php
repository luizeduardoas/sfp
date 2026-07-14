<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("medicamento"));

$return = array();
$ean = isset($_POST["med_var_ean"]) ? trim($_POST["med_var_ean"]) : '';

if ($ean == '') {
    $return["status"] = false;
    $return["msg"] = "Informe o código de barras.";
    echo json_encode($return);
    exit;
}

$medicamento = new Medicamento();
$medicamento->setMed_var_ean($ean);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectByEan($medicamento);

if (!is_null($medicamento->getMed_int_codigo())) {
    $return["status"] = true;
    $return["msg"] = "";
    $return["med_int_codigo"] = $medicamento->getMed_int_codigo();
} else {
    $return["status"] = false;
    $return["msg"] = "Nenhum medicamento encontrado com esse código de barras.";
}

echo json_encode($return);
?>
