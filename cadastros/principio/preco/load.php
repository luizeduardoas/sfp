<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("preco"));

$filter = new GFilter();

$filtro_principio = $_POST["filtro_principio"];
if ($filtro_principio != '-1')
    $filter->addFilter('AND', 'pri_int_codigo', '=', 'i', $filtro_principio);

$filtro_estado = $_POST["filtro_estado"];
if ($filtro_estado != '-1')
    $filter->addFilter('AND', 'est_cha_sigla', '=', 's', $filtro_estado);


$arrColunas = array("pri_int_codigo", "est_cha_sigla", "pre_dec_valor_referencia", "pre_dec_taxa");

$col = "est_cha_sigla";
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
//$filter->setGroupBy("pri_int_codigo,cas_int_codigo");

try {
    $arr = array();
    $precoDao = new PrecoDao();
    $qtd = $precoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $precoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $preco Preco */
            foreach ($arrDados as $preco) {
                if (GSecurity::verificarPermissao("ESTADO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $preco->getEstado()->getEst_cha_sigla() . '">' . $preco->getEstado()->getDescricao(true) . '</a>';
                else
                    $arr[$i][] = $preco->getEstado()->getDescricao(true);
                $arr[$i][] = formataDadoVazio($preco->getPre_dec_valor_referencia_format());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $preco->getPrincipio()->getPri_int_codigo() . "', '" . $preco->getPre_int_codigo() . "')";
                if (GSecurity::verificarPermissao("PRECO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $preco->getPrincipio()->getPri_int_codigo() . "', '" . $preco->getPre_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("PRECO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $preco->getPrincipio()->getPri_int_codigo() . "', '" . $preco->getPre_int_codigo() . "')";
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
