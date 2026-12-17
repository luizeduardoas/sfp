<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("empresa"));

$filter = new GFilter();

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'emp_cha_status', '=', 's', $filtro_status);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("emp_var_nome", "emp_var_razao_social", "emp_var_cnpj", "est_cha_sigla"), $search);
}

$arrColunas = array("emp_int_codigo", "emp_var_nome", "emp_var_nome", "emp_var_cnpj", "est_cha_sigla", "emp_int_responsaveis", "emp_cha_status");

$col = "emp_var_nome";
if (isset($_POST["order"][0]["column"])) {
    $col = $arrColunas[$_POST["order"][0]["column"]];
}
$ord = "ASC";
if (isset($_POST["order"][0]["dir"])) {
    $ord = $_POST["order"][0]["dir"];
}
$start = (isset($_POST["start"]) ? $_POST["start"] : 0);
$length = (isset($_POST["length"]) ? $_POST["length"] : 99999999);
$filter->setLimit($start, $length);
$filter->setOrder(array($col => $ord));
//$filter->setGroupBy("emp_int_codigo");

try {
    $arr = array();
    $empresaDao = new EmpresaDao();
    $qtd = $empresaDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $empresaDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $empresa Empresa */
            foreach ($arrDados as $empresa) {
                $arr[$i][] = formataDadoVazio($empresa->getEmp_int_codigo());
                $arr[$i][] = formataDadoVazio($empresa->getEmp_var_nome());
                $arr[$i][] = '<img src="' . urlMarcaEmpresa($empresa->getEmp_var_marca()) . '" alt="Marca" style="max-height:28px;max-width:120px;">';
                $arr[$i][] = formataDadoVazio($empresa->getEmp_var_cnpj());
                $arr[$i][] = formataDadoVazio($empresa->getEst_cha_sigla());
                $arr[$i][] = ((int) $empresa->getEmp_int_responsaveis() > 0) ? '<span class="label label-sm label-success label-white middle">' . (int) $empresa->getEmp_int_responsaveis() . '</span>' : '<span class="label label-sm label-warning label-white middle" title="Empresa sem Responsável ativo">0</span>';
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($empresa->getEmp_cha_status()) . '  label-white middle">' . $empresa->getEmp_cha_status_format() . '</span>';

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $empresa->getEmp_int_codigo() . "')";
                if (GSecurity::verificarPermissao("EMPRESA_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $empresa->getEmp_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("EMPRESA_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $empresa->getEmp_int_codigo() . "')";
                }
                $arr[$i][] = carregarBotoesGrid($arrayBotoes);
                $i++;
            }
        }
    }
} catch (GDbException $e) {
    echo $e->getError();
}
echo '{"data":' . json_encode($arr) . ', "draw": ' . $_POST["draw"] . ', "recordsFiltered": ' . $qtd . ', "recordsTotal": ' . $qtd . '}';
?>
