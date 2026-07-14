<?php

require_once("../../../inc/global.php");

$mysql = new GDbMysql();
$sql = "SELECT i.int_int_codigo,i.int_var_descricao,(SELECT COUNT(*) FROM restricao_intercambialidade ri WHERE i.int_int_codigo = ri.int_int_codigo_restrito AND ri.int_int_codigo = ?) as restricoes ";
$sql .= " FROM intercambialidade i ";
$mysql->execute($sql, array("i", $_POST["int_int_codigo"]));
if ($mysql->numRows() > 0) {
    while ($mysql->fetch()) {
        echo '<option ' . (($mysql->res["restricoes"] > 0) ? 'selected="selected"' : '') . ' value="' . $mysql->res["int_int_codigo"] . '">' . $mysql->res["int_var_descricao"] . '</option>';
    }
}
