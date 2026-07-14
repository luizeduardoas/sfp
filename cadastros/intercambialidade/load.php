<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("intercambialidade"));

$filter = new GFilter();

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("int_var_descricao"), $search);
}

$arrColunas = array("int_int_codigo", "int_var_descricao");

$col = "int_int_codigo";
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
//$filter->setGroupBy("int_int_codigo");

try {
    $arr = array();
    $intercambialidadeDao = new IntercambialidadeDao();
    $qtd = $intercambialidadeDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $intercambialidadeDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $intercambialidade Intercambialidade */
            foreach ($arrDados as $intercambialidade) {
                $arr[$i][] = formataDadoVazio($intercambialidade->getInt_int_codigo());
                $arr[$i][] = formataDadoVazio($intercambialidade->getInt_var_descricao());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $intercambialidade->getInt_int_codigo() . "')";
                if (GSecurity::verificarPermissao("RESTRICAOINTERCAMBIALIDADE", false)) {
                    $arrayBotoes["restricao"] = "__restricao('" . $intercambialidade->getInt_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("INTERCAMBIALIDADE_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $intercambialidade->getInt_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("INTERCAMBIALIDADE_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $intercambialidade->getInt_int_codigo() . "')";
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
