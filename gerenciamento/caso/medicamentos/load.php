<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medicamentoCaso"));

$filter = new GFilter();

$filtro_medicamento = $_POST["filtro_medicamento"];
if ($filtro_medicamento != '-1')
    $filter->addFilter('AND', 'med_int_codigo', '=', 'i', $filtro_medicamento);

$filtro_caso = $_POST["filtro_caso"];
if ($filtro_caso != '-1')
    $filter->addFilter('AND', 'cas_int_codigo', '=', 'i', $filtro_caso);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("mc_var_posologia"), $search);
}

$arrColunas = array("med_int_codigo", "cas_int_codigo", "mc_int_quantidade", "mc_var_posologia", "mc_dec_preco");

$col = "mc_var_posologia";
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
//$filter->setGroupBy("med_int_codigo,cas_int_codigo");

try {
    $arr = array();
    $medicamentoCasoDao = new MedicamentoCasoDao();
    $qtd = $medicamentoCasoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $medicamentoCasoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $medicamentoCaso MedicamentoCaso */
            foreach ($arrDados as $medicamentoCaso) {
                if (GSecurity::verificarPermissao("MEDICAMENTO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Medicamento" href="' . URL_SYS . 'gerenciamento/medicamento/view/' . $medicamentoCaso->getMedicamento()->getMed_int_codigo() . '">' . $medicamentoCaso->getMedicamento()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $medicamentoCaso->getMedicamento()->getDescricao();
                $arr[$i][] = formataDadoVazio($medicamentoCaso->getMc_int_quantidade());
                $arr[$i][] = formataDadoVazio($medicamentoCaso->getMc_var_posologia());
                $arr[$i][] = formataDadoVazio($medicamentoCaso->getMc_dec_preco_format());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $medicamentoCaso->getCaso()->getCas_int_codigo() . "', '" . $medicamentoCaso->getMedicamento()->getMed_int_codigo() . "')";
                if (GSecurity::verificarPermissao("MEDICAMENTOCASO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $medicamentoCaso->getCaso()->getCas_int_codigo() . "', '" . $medicamentoCaso->getMedicamento()->getMed_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("MEDICAMENTOCASO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $medicamentoCaso->getCaso()->getCas_int_codigo() . "', '" . $medicamentoCaso->getMedicamento()->getMed_int_codigo() . "')";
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
