<?php

require_once("../../../inc/global.php");

$mysql = new GDbMysql();
$sql = "SELECT p.pri_int_codigo, p.pri_var_descricao, p.pri_var_identificador,(SELECT COUNT(*) FROM restricao_principio rp WHERE p.pri_int_codigo = rp.pri_int_codigo_restrito AND rp.pri_int_codigo = ?) as restricoes ";
$sql .= " FROM principio p ";
$sql .= " ORDER BY p.pri_var_identificador, p.pri_var_descricao ";
$mysql->execute($sql, array("i", $_POST["pri_int_codigo"]));
if ($mysql->numRows() > 0) {
    while ($mysql->fetch()) {
        echo '<option ' . (($mysql->res["restricoes"] > 0) ? 'selected="selected"' : '') . ' value="' . $mysql->res["pri_int_codigo"] . '">(' . $mysql->res["pri_var_identificador"] . ') ' . $mysql->res["pri_var_descricao"] . '</option>';
    }
}
