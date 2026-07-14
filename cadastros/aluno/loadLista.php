<?php

require_once("../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("aluno"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addClause("AND alu_var_nome = '$search' ");
}

$arrColunas = array("alu_int_codigo", "alu_var_nome", "est_cha_sigla");

$col = "alu_var_nome";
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
$alunoDao = new AlunoDao();
$arrDados = $alunoDao->select($filter->getWhere() . " ORDER BY " . $col . " " . $ord . " LIMIT " . $start . ", " . $length, $filter->getParam());
$qtd = $alunoDao->selectCount($filter->getWhere(), $filter->getParam());
if (count($arrDados) > 0) {
    $i = 0;
    /* @var $aluno Aluno */
    foreach ($arrDados as $aluno) {
        $arr[$i][] = $aluno->getAlu_int_codigo();
        $arr[$i][] = $aluno->getAlu_var_nome();
        $arr[$i][] = $aluno->getEstado()->getEst_var_descricao();
        $arr[$i][] = '<div class="action-buttons"><a class="green tooltip-info __pointer" onclick="__selecionar(\'' . $aluno->getAlu_int_codigo() . '\', \'' . $aluno->getAlu_int_codigo() . '\', \'' . $aluno->getAlu_var_nome() . '\')" data-toggle="tooltip" data-placement="top" title="Selecionar"><i class="ace-icon fa fa-check bigger-130"></i></a></div>';
        $i++;
    }
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
