<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

$filtro_perfil = $_POST["filtro_perfil"];

$excel = false;
include_once(__DIR__ . "/../../querys/quantitativos_usuarios.php");

echo gerarTabela($arrTitulos, $arrDados, $arrFormats);
?>