<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

global $__param;
if (isset($__param[1])) {
    parse_str($__param[1], $arrParam);
}

$excel = true;
include_once(__DIR__ . "/../../querys/quantitativos_usuarios.php");

if (count($arrDados)) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Type: application/force-download");
    header("Content-Disposition: attachment; filename=qtd_usuarios.xls");
    header("Pragma: no-cache");
    echo arrayToTable($arrTitulos, $arrDados);
} else {
    echo '<h1>Nenhum dado encontrado para exportação</h1>';
}
?>