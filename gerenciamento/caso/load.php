<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("caso"));

$filter = new GFilter();

$filtro_paciente = $_POST["filtro_paciente"];
if ($filtro_paciente != '-1')
    $filter->addFilter('AND', 'pac_int_codigo', '=', 'i', $filtro_paciente);

$filtro_medico = $_POST["filtro_medico"];
if ($filtro_medico != '-1')
    $filter->addFilter('AND', 'med_int_codigo', '=', 'i', $filtro_medico);

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'cas_cha_status', '=', 's', $filtro_status);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("cas_var_titulo"), $search);
}

$arrColunas = array("cas_int_codigo", "pac_int_codigo", "med_int_codigo", "cas_var_titulo", "cas_cha_status");

$col = "cas_var_titulo";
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
//$filter->setGroupBy("cas_int_codigo");

try {
    $arr = array();
    $casoDao = new CasoDao();
    $qtd = $casoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $casoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $caso Caso */
            foreach ($arrDados as $caso) {
                $arr[$i][] = formataCodigoCaso($caso->getCas_int_codigo());
                if (GSecurity::verificarPermissao("PACIENTE", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Paciente" href="' . URL_SYS . 'cadastros/paciente/view/' . $caso->getPaciente()->getPac_int_codigo() . '">' . $caso->getPaciente()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $caso->getPaciente()->getDescricao();
                if (GSecurity::verificarPermissao("MEDICO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Médico" href="' . URL_SYS . 'cadastros/medico/view/' . $caso->getMedico()->getMed_int_codigo() . '">' . $caso->getMedico()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $caso->getMedico()->getDescricao();
                $arr[$i][] = formataDadoVazio($caso->getCas_var_titulo());
                $arr[$i][] = $caso->getCas_dat_prescricao_format();
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($caso->getCas_cha_status()) . '  label-white middle">' . $caso->getCas_cha_status_format() . '</span>';

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $caso->getCas_int_codigo() . "')";
                if (GSecurity::verificarPermissao("CASO", false)) {
                    $arrayBotoes["medicamentos"] = "__medicamentos('" . $caso->getCas_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("CASO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $caso->getCas_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("CASO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $caso->getCas_int_codigo() . "')";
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
