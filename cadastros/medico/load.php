<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medico"));

$filter = new GFilter();

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'med_cha_status', '=', 's', $filtro_status);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("med_var_nome", "med_var_crm", "med_cha_uf"), $search);
}

$arrColunas = array("med_int_codigo", "med_var_nome", "med_var_crm", "med_cha_uf", "med_cha_status");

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
    $medicoDao = new MedicoDao();
    $qtd = $medicoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $medicoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $medico Medico */
            foreach ($arrDados as $medico) {
                $arr[$i][] = formataDadoVazio($medico->getMed_int_codigo());
                $arr[$i][] = formataDadoVazio($medico->getMed_var_nome());
                $arr[$i][] = formataDadoVazio($medico->getMed_var_crm());
                $arr[$i][] = formataDadoVazio($medico->getMed_cha_uf());
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($medico->getMed_cha_status()) . '  label-white middle">' . $medico->getMed_cha_status_format() . '</span>';

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $medico->getMed_int_codigo() . "')";
                if (GSecurity::verificarPermissao("MEDICO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $medico->getMed_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("MEDICO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $medico->getMed_int_codigo() . "')";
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
