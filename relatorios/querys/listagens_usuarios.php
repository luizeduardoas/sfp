<?php

require_once(ROOT_GENESIS . "inc/filter.class.php");

$filter = new GFilter();
if ($filtro_perfil != '-1') {
    $filter->addFilter('AND', 'usu.pef_int_codigo', '=', 'i', $filtro_perfil);
}

global $__arrayBloqueado;
$usu_dti_criacao = gerarDate_format("usu_dti_criacao");
$usu_cha_status = gerarCase("usu_cha_status", $__arrayBloqueado);
$campos = "SELECT usu.usu_int_codigo, pef.pef_int_codigo, pef.pef_var_descricao, usu.usu_var_identificador, usu.usu_var_nome, usu.usu_var_email, $usu_cha_status, $usu_dti_criacao ";
$count = "SELECT COUNT(DISTINCT(usu.usu_int_codigo)) ";
$query = "FROM usuario usu ";
$query .= "INNER JOIN perfil pef ON (usu.pef_int_codigo = pef.pef_int_codigo) ";
$order = "ORDER BY pef.pef_var_descricao, usu.usu_var_nome";

$arr = array();
$mysql = new GDbMysql();
$qtd = $mysql->executeValue($count . $query . $filter->getWhere(), $filter->getParam());
if ($qtd > 0) {
    $mysql->execute($campos . $query . $filter->getWhere() . $order, $filter->getParam());
    if ($mysql->numRows() > 0) {
        $i = 0;
        while ($mysql->fetch()) {
            $arr[$i][] = $mysql->res["pef_var_descricao"];
            $arr[$i][] = $mysql->res["usu_var_identificador"];
            $arr[$i][] = $mysql->res["usu_var_nome"];
            $arr[$i][] = $mysql->res["usu_var_email"];
            $arr[$i][] = $mysql->res["usu_cha_status"];
            $arr[$i][] = $mysql->res["usu_dti_criacao"];
            $i++;
        }
    }
}
$arrTitulos = array("Perfil", "Identificador", "Nome", "Email", "Status", "Criação");
$arrDados = $arr;
$arrFormats = array("text-align: left", "text-align: left", "text-align: left", "text-align: left", "text-align: center", "text-align: center");
?>