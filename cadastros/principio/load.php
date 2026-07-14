<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("principio"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("pri_var_descricao", "pri_var_identificador"), $search);
}

$arrColunas = array("pri_int_codigo", "pri_var_identificador", "pri_var_descricao", "pri_cha_sexo", "pri_int_idade_minima", "pri_int_idade_maxima", "pri_int_validade", "pri_int_quantidade_minima", "pri_int_quantidade_maxima");

$col = "pri_var_identificador";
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
//$filter->setGroupBy("pri_int_codigo");

try {
    $arr = array();
    $principioDao = new PrincipioDao();
    $qtd = $principioDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $principioDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $principio Principio */
            foreach ($arrDados as $principio) {
                $arr[$i][] = formataDadoVazio($principio->getPri_int_codigo());
                $arr[$i][] = formataDadoVazio($principio->getPri_var_identificador());
                $arr[$i][] = formataDadoVazio($principio->getPri_var_descricao());
                $arr[$i][] = formataDadoVazio($principio->getPri_cha_sexo_format());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_idade_minima());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_idade_maxima());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_validade());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_quantidade_minima());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_quantidade_maxima());
                $arr[$i][] = formataDadoVazio($principio->getPri_int_tempo_bloqueio());
                $arr[$i][] = formataDadoVazio($principio->getPri_dec_taxa_format());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $principio->getPri_int_codigo() . "')";
                if (GSecurity::verificarPermissao("RESTRICAOPRINCIPIO", false)) {
                    $arrayBotoes["restricao"] = "__restricao('" . $principio->getPri_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("PRECO", false)) {
                    $arrayBotoes["precos"] = "__precos('" . $principio->getPri_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("PRINCIPIO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $principio->getPri_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("PRINCIPIO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $principio->getPri_int_codigo() . "')";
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
