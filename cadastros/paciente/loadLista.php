<?php

require_once("../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("paciente"));

$filter = new GFilter();
// pacientes reais (por empresa) não aparecem no cadastro administrativo
$filter->addClause("AND pac.emp_int_codigo IS NULL");

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addClause("AND ( pac_var_cpf = '$search'");
    $filter->addFilter('OR', 'pac_var_cpf', 'like', 's', '%' . $search . '%');
    $filter->addFilter('OR', 'pac_var_nome', 'like', 's', '%' . $search . '%');
    $filter->addClause(')');
}

$arrColunas = array("pac_var_cpf", "pac_var_nome", "pac_var_sexo", "pac_int_idade", "pac_cha_status");

$col = "pac_var_nome";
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
$pacienteDao = new PacienteDao();
$arrDados = $pacienteDao->select($filter->getWhere() . " ORDER BY " . $col . " " . $ord . " LIMIT " . $start . ", " . $length, $filter->getParam());
$qtd = $pacienteDao->selectCount($filter->getWhere(), $filter->getParam());
if (count($arrDados) > 0) {
    $i = 0;
    /* @var $paciente Paciente */
    foreach ($arrDados as $paciente) {
        $arr[$i][] = $paciente->getPac_var_cpf();
        $arr[$i][] = $paciente->getPac_var_nome();
        $arr[$i][] = $paciente->getPac_cha_sexo_format();
        $arr[$i][] = $paciente->getPac_int_idade();
        $arr[$i][] = '<span class="label label-sm label-' . labelStatus($paciente->getPac_cha_status()) . '  label-white middle">' . $paciente->getPac_cha_status_format() . '</span>';
        $arr[$i][] = '<div class="action-buttons"><a class="green tooltip-info __pointer" onclick="__selecionar(\'' . $paciente->getPac_int_codigo() . '\', \'' . $paciente->getPac_var_cpf() . '\', \'' . $paciente->getPac_var_nome() . '\')" data-toggle="tooltip" data-placement="top" title="Selecionar"><i class="ace-icon fa fa-check bigger-130"></i></a></div>';
        $i++;
    }
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
