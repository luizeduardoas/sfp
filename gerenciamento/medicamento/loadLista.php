<?php

require_once("../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medicamento"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addClause("AND ( med_var_ean = '$search'");
    $filter->addFilter('OR', 'med_var_ean', 'like', 's', '%' . $search . '%');
    $filter->addFilter('OR', 'med_var_nome', 'like', 's', '%' . $search . '%');
    $filter->addClause(')');
}

$arrColunas = array("med_var_ean", "med_var_nome", "med_cha_status");

$col = "med_var_nome";
if (isset($_POST["order"][0]["column"])) {
    $col = $arrColunas[$_POST["order"][0]["column"]];
}
$ord = "ASC";
if (isset($_POST["order"][0]["dir"])) {
    $ord = $_POST["order"][0]["dir"];
}
$start = (isset($_POST["start"]) ? $_POST["start"] : 0);
$length = (isset($_POST["length"]) ? $_POST["length"] : 99999999);

$arr = array();
$medicamentoDao = new MedicamentoDao();
$arrDados = $medicamentoDao->select($filter->getWhere() . " ORDER BY " . $col . " " . $ord . " LIMIT " . $start . ", " . $length, $filter->getParam());
$qtd = $medicamentoDao->selectCount($filter->getWhere(), $filter->getParam());
if (count($arrDados) > 0) {
    $i = 0;
    /* @var $medicamento Medicamento */
    foreach ($arrDados as $medicamento) {
        $arr[$i][] = $medicamento->getMed_var_ean();
        $arr[$i][] = $medicamento->getMed_var_nome();
        $arr[$i][] = $medicamento->getPrincipio()->getPri_var_descricao();
        $arr[$i][] = '<div class="action-buttons"><a class="green tooltip-info __pointer" onclick="__selecionar(\'' . $medicamento->getMed_int_codigo() . '\', \'' . $medicamento->getMed_var_ean() . '\', \'' . $medicamento->getMed_var_nome() . '\')" data-toggle="tooltip" data-placement="top" title="Selecionar"><i class="ace-icon fa fa-check bigger-130"></i></a></div>';
        $i++;
    }
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
