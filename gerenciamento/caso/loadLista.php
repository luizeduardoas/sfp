<?php

require_once("../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("caso"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addClause("AND cas_var_titulo = '$search' ");
}

$arrColunas = array("cas_int_codigo", "pac_int_codigo", "med_int_codigo", "cas_var_titulo", "cas_cha_status", "cas_dat_prescricao");

$col = "cas_dat_prescricao";
if (isset($_POST["order"][0]["column"])) {
    $col = $arrColunas[$_POST["order"][0]["column"]];
}
$ord = "DESC";
if (isset($_POST["order"][0]["dir"])) {
    $ord = $_POST["order"][0]["dir"];
}
$start = (isset($_POST["start"]) ? $_POST["start"] : 0);
$length = (isset($_POST["length"]) ? $_POST["length"] : 99999999);

$arr = array();
$casoDao = new CasoDao();
$arrDados = $casoDao->select($filter->getWhere() . " ORDER BY " . $col . " " . $ord . " LIMIT " . $start . ", " . $length, $filter->getParam());
$qtd = $casoDao->selectCount($filter->getWhere(), $filter->getParam());
if (count($arrDados) > 0) {
    $i = 0;
    /* @var $caso Caso */
    foreach ($arrDados as $caso) {
        $arr[$i][] = formataCodigoCaso($caso->getCas_int_codigo());
        $arr[$i][] = $caso->getCas_var_titulo();
        $arr[$i][] = '<span class="label label-sm label-' . labelStatus($caso->getCas_cha_status()) . ' label-white middle"> ' . $caso->getCas_cha_status_format() . '</span>';
        $arr[$i][] = $caso->getCas_dat_prescricao_format();
        $arr[$i][] = '<div class="action-buttons"><a class="green tooltip-info __pointer" onclick="__selecionar(\'' . $caso->getCas_int_codigo() . '\', \'' . $caso->getCas_int_codigo() . '\', \'' . $caso->getCas_var_titulo() . '\')" data-toggle="tooltip" data-placement="top" title="Selecionar"><i class="ace-icon fa fa-check bigger-130"></i></a></div>';
        $i++;
    }
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
