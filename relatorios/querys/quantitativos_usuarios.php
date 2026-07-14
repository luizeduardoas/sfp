<?php

require_once(ROOT_GENESIS . "inc/filter.class.php");

$filter = new GFilter();

$campos = "SELECT pef.pef_var_descricao, COUNT(usu.usu_int_codigo) as qtd ";
$query = "FROM usuario usu ";
$query .= "INNER JOIN perfil pef ON (usu.pef_int_codigo = pef.pef_int_codigo) ";
$query .= "GROUP BY pef.pef_var_descricao ";
$order = "ORDER BY pef.pef_var_descricao";

$total = 0;

$arr = array();
$mysql = new GDbMysql();
$mysql->execute($campos . $query . $filter->getWhere() . $order, $filter->getParam());
if ($mysql->numRows() > 0) {
    $i = 0;
    while ($mysql->fetch()) {
        $arr[$i][] = $mysql->res["pef_var_descricao"];
        $arr[$i][] = $mysql->res["qtd"];
        $total += $mysql->res["qtd"];
        $i++;
    }
}
$arr[$i][] = "Total";
$arr[$i][] = $total;

$arrTitulos = array("Perfil", "Quantidade");
$arrDados = $arr;
$arrFormats = array("text-align: left", "text-align: center");
?>