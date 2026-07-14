<?php

require_once("../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("medicamento", "medicamentoSimulacao"));

$sim_int_codigo = $_POST["sim_int_codigo"];
$filter = new GFilter();
$filter->addFilter('AND', 'ms.sim_int_codigo', '=', 'i', $sim_int_codigo);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("m.med_var_ean", "m.med_var_nome", "m.med_var_apresentacao"), $search);
}

$arrColunas = array("med_int_codigo", "pri_int_codigo", "med_var_ean", "med_var_nome", "med_var_apresentacao", "med_int_quantidade_apresentacao");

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
    $medicamentoSimulacaoDao = new MedicamentoSimulacaoDao();
    $qtd = $medicamentoSimulacaoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $medicamentoSimulacaoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $medicamentoSimulacao MedicamentoSimulacao */
            foreach ($arrDados as $ms) {
                $medicamento = $ms->getMedicamento();
                $arr[$i][] = formataDadoVazio($medicamento->getMed_int_codigo());
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_ean());
                if (GSecurity::verificarPermissao("PRINCIPIO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Princípio" href="' . URL_SYS . 'cadastros/principio/view/' . $medicamento->getPrincipio()->getPri_int_codigo() . '">' . $medicamento->getPrincipio()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $medicamento->getPrincipio()->getDescricao();
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_nome());
                $arr[$i][] = formataDadoVazio($medicamento->getMed_var_apresentacao());
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($medicamento->getMed_cha_participa()) . ' label-white middle"> ' . $medicamento->getMed_cha_participa_format() . '</span>';
                $arr[$i][] = formataDadoVazio($medicamento->getMed_int_quantidade_apresentacao());
                $arr[$i][] = formataDadoVazio($ms->getMs_int_quantidade());
                $arr[$i][] = formataDadoVazio($ms->getMs_int_posologia());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_valor_referencia_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_valor_venda_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_valor_maximo_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_taxa_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_cha_status_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_valor_ms_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_dec_valor_cliente_format());
                $arr[$i][] = formataDadoVazio($ms->getMs_var_autorizacao());
                $arr[$i][] = formataDadoVazio($ms->getRetorno()->getDescricao());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $ms->getSimulacao()->getSim_int_codigo() . "," . $ms->getMedicamento()->getMed_int_codigo() . "')";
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
