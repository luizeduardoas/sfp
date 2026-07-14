<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("retorno"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("ret_cha_codigo", "ret_var_descricao"), $search);
}

$arrColunas = array("ret_cha_codigo", "ret_var_descricao");

$col = "ret_cha_codigo";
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
//$filter->setGroupBy("ret_cha_codigo");

try {
    $arr = array();
    $retornoDao = new RetornoDao();
    $qtd = $retornoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $retornoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $retorno Retorno */
            foreach ($arrDados as $retorno) {
                $arr[$i][] = formataDadoVazio($retorno->getRet_cha_codigo());
                $arr[$i][] = formataDadoVazio($retorno->getRet_var_descricao());
                $arr[$i][] = formataIframe($retorno->getRet_var_video());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $retorno->getRet_cha_codigo() . "')";
                if (GSecurity::verificarPermissao("RETORNO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $retorno->getRet_cha_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("RETORNO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $retorno->getRet_cha_codigo() . "')";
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
