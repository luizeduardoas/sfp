<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medicamento"));

$filter = new GFilter();

$filtro_principio = $_POST["filtro_principio"];
if ($filtro_principio != '-1')
    $filter->addFilter('AND', 'pri_int_codigo', '=', 'i', $filtro_principio);

$filtro_intercambialidade = $_POST["filtro_intercambialidade"];
if ($filtro_intercambialidade != '-1')
    $filter->addFilter('AND', 'int_int_codigo', '=', 'i', $filtro_intercambialidade);

$filtro_sexo = $_POST["filtro_sexo"];
if ($filtro_sexo != '-1')
    $filter->addFilter('AND', 'med_cha_sexo', '=', 's', $filtro_sexo);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("med_var_ean", "med_var_nome", "med_var_apresentacao"), $search);
}

$arrColunas = array("med_int_codigo", "med_var_ean", "pri_int_codigo", "int_int_codigo", "med_var_nome", "med_var_apresentacao", "med_cha_participa", "med_int_quantidade_apresentacao");

$col = "med_var_nome";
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
//$filter->setGroupBy("med_int_codigo");

try {
    $arr = array();
    $medicamentoDao = new MedicamentoDao();
    $qtd = $medicamentoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $medicamentoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $medicamento Medicamento */
            foreach ($arrDados as $medicamento) {
                $arr[$i][] = formataDadoVazio($medicamento->getMed_int_codigo());
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_ean());
                if (GSecurity::verificarPermissao("PRINCIPIO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Princípio" href="' . URL_SYS . 'cadastros/principio/view/' . $medicamento->getPrincipio()->getPri_int_codigo() . '">' . $medicamento->getPrincipio()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $medicamento->getPrincipio()->getDescricao();
                if (GSecurity::verificarPermissao("INTERCAMBIALIDADE", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Intercambialidade" href="' . URL_SYS . 'cadastros/intercambialidade/view/' . $medicamento->getIntercambialidade()->getInt_int_codigo() . '">' . $medicamento->getIntercambialidade()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $medicamento->getIntercambialidade()->getDescricao();
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_nome());
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_apresentacao());
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($medicamento->getMed_cha_participa()) . ' label-white middle"> ' . $medicamento->getMed_cha_participa_format() . '</span>';
                $arr[$i][] = formataDadoVazio($medicamento->getMed_int_quantidade_apresentacao());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $medicamento->getMed_int_codigo() . "')";
                if (GSecurity::verificarPermissao("MEDICAMENTO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $medicamento->getMed_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("MEDICAMENTO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $medicamento->getMed_int_codigo() . "')";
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
