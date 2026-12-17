<?php

require_once("../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medico"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addClause("AND ( 1 = 0");
    $filter->addFilter('OR', 'med_var_crm', 'like', 's', '%' . Medico::normalizarCrm(explode('-', $search)[0]) . '%');
    $filter->addFilter('OR', 'med_cha_uf', '=', 's', strtoupper(trim($search)));
    $filter->addFilter('OR', 'med_var_nome', 'like', 's', '%' . $search . '%');
    $filter->addClause(')');
}

$arrColunas = array("med_var_crm", "med_cha_uf", "med_var_nome", "med_cha_status");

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
$medicoDao = new MedicoDao();
$arrDados = $medicoDao->select($filter->getWhere() . " ORDER BY " . $col . " " . $ord . " LIMIT " . $start . ", " . $length, $filter->getParam());
$qtd = $medicoDao->selectCount($filter->getWhere(), $filter->getParam());
if (count($arrDados) > 0) {
    $i = 0;
    /* @var $medico Medico */
    foreach ($arrDados as $medico) {
        $arr[$i][] = $medico->getMed_var_crm();
        $arr[$i][] = $medico->getMed_cha_uf();
        $arr[$i][] = $medico->getMed_var_nome();
        $arr[$i][] = '<span class="label label-sm label-' . labelStatus($medico->getMed_cha_status()) . '  label-white middle">' . $medico->getMed_cha_status_format() . '</span>';
        $arr[$i][] = '<div class="action-buttons"><a class="green tooltip-info __pointer" onclick="__selecionar(\'' . $medico->getMed_int_codigo() . '\', \'' . $medico->getCrmCompleto() . '\', \'' . $medico->getMed_var_nome() . '\')" data-toggle="tooltip" data-placement="top" title="Selecionar"><i class="ace-icon fa fa-check bigger-130"></i></a></div>';
        $i++;
    }
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
