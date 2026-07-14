<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("relatorio"));

$filter = new GFilter();


$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("rel_var_titulo", "rel_txt_query", "rel_var_permissao", "rel_txt_projecoes"), $search);
}

$arrColunas = array("rel_int_codigo", "rel_var_titulo", "rel_txt_query", "rel_var_permissao", "rel_txt_projecoes");

$col = "rel_var_titulo";
if (isset($_POST["order"][0]["column"])) {
    $col = $arrColunas[$_POST["order"][0]["column"]];
}
$ord = "DESC";
if (isset($_POST["order"][0]["dir"])) {
    $ord = $_POST["order"][0]["dir"];
}
$start = (isset($_POST["start"]) ? $_POST["start"] : 0);
$length = (isset($_POST["length"]) ? $_POST["length"] : 99999999);
$filter->setLimit($start, $length);
$filter->setOrder(array($col => $ord));
//$filter->setGroupBy("rel_int_codigo");

try {
    $arr = array();
    $relatorioDao = new RelatorioDao();
    $qtd = $relatorioDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $relatorioDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $relatorio Relatorio */
            foreach ($arrDados as $relatorio) {
                $arr[$i][] = $relatorio->getRel_int_codigo();
                $arr[$i][] = $relatorio->getRel_var_titulo();
                $arr[$i][] = $relatorio->getRel_txt_query();
                $arr[$i][] = $relatorio->getRel_var_permissao();
                $arr[$i][] = $relatorio->getRel_txt_projecoes();
                $arr[$i][] = $relatorio->getRel_cha_status_format();

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $relatorio->getRel_int_codigo() . "')";
                if (GSecurity::verificarPermissao("FILTRO", false)) {
                    $arrayBotoes["filtros"] = "__filtros('" . $relatorio->getRel_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("RELATORIO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $relatorio->getRel_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("RELATORIO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $relatorio->getRel_int_codigo() . "')";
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
