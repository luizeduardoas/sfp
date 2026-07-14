<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("comentario"));

$filter = new GFilter();

$filtro_retorno = $_POST["filtro_retorno"];
if ($filtro_retorno != '-1')
    $filter->addFilter('AND', 'ret_cha_codigo', '=', 's', $filtro_retorno);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("com_var_descricao", "com_var_video"), $search);
}

$arrColunas = array("com_int_codigo", "ret_cha_codigo", "com_var_descricao", "com_var_video");

$col = "com_var_descricao";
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
//$filter->setGroupBy("com_int_codigo");

try {
    $arr = array();
    $comentarioDao = new ComentarioDao();
    $qtd = $comentarioDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $comentarioDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $comentario Comentario */
            foreach ($arrDados as $comentario) {
                $arr[$i][] = formataDadoVazio($comentario->getCom_int_codigo());
                $arr[$i][] = formataDadoVazio($comentario->getCom_var_descricao());
                $arr[$i][] = formataIframe($comentario->getCom_var_video());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $comentario->getCom_int_codigo() . "')";
                if (GSecurity::verificarPermissao("COMENTARIO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $comentario->getCom_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("COMENTARIO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $comentario->getCom_int_codigo() . "')";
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
