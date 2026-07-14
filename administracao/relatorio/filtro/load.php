<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("filtro"));

$filter = new GFilter();

$filtro_relatorio = $_POST["filtro_relatorio"];
if ($filtro_relatorio != '-1')
    $filter->addFilter('AND', 'rel_int_codigo', '=', 'i', $filtro_relatorio);

$filtro_tipo = $_POST["filtro_tipo"];
if ($filtro_tipo != '-1')
    $filter->addFilter('AND', 'fil_cha_tipo', '=', 's', $filtro_tipo);


$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("fil_var_titulo", "fil_var_identificador", "fil_txt_valores", "fil_var_default"), $search);
}

$arrColunas = array("fil_int_codigo", "fil_var_identificador", "fil_var_titulo", "fil_cha_tipo", "fil_int_ordem", "fil_int_tamanho", "fil_txt_valores", "fil_var_default");

$col = "fil_var_identificador";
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
//$filter->setGroupBy("fil_int_codigo");

try {
    $arr = array();
    $filtroDao = new FiltroDao();
    $qtd = $filtroDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $filtroDao->select($filter->getWhere(false), $filter->getParam());
        $filtroDao = new FiltroDao();
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $filtro Filtro */
            foreach ($arrDados as $filtro) {
                $arr[$i][] = $filtro->getFil_int_codigo();
                if (GSecurity::verificarPermissao("RELATORIO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar relatório" href="' . URL_SYS . 'administracao/relatorio/view/' . $filtro->getRelatorio()->getRel_int_codigo() . '">' . $filtro->getRelatorio()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $filtro->getRelatorio()->getDescricao();
                $arr[$i][] = $filtro->getFil_var_identificador();
                $arr[$i][] = $filtro->getFil_var_titulo();
                $arr[$i][] = $filtro->getFil_cha_tipo_format();
                $arr[$i][] = $filtro->getFil_int_tamanho();
                $arr[$i][] = $filtro->getFil_int_ordem();
                $arr[$i][] = $filtro->getFil_txt_valores();
                $arr[$i][] = $filtro->getFil_var_default();

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $filtro->getFil_int_codigo() . "')";
                if (GSecurity::verificarPermissao("FILTRO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $filtro->getFil_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("FILTRO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $filtro->getFil_int_codigo() . "')";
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
