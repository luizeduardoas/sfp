<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("simulacao"));

$filter = new GFilter();

$filtro_caso = $_POST["filtro_caso"];
if ($filtro_caso != '-1')
    $filter->addFilter('AND', 'cas_int_codigo', '=', 'i', $filtro_caso);

$filtro_aluno = $_POST["filtro_aluno"];
if ($filtro_aluno != '-1')
    $filter->addFilter('AND', 'alu_int_codigo', '=', 'i', $filtro_aluno);

$filtro_estado = $_POST["filtro_estado"];
if ($filtro_estado != '-1')
    $filter->addFilter('AND', 'est_cha_sigla', '=', 's', $filtro_estado);

$arrColunas = array("sim_int_codigo", "cas_int_codigo", "alu_int_codigo", "est_cha_sigla", "sim_dti_criacao", "sim_dat_venda", "sim_dat_prescricao");

$col = "sim_dti_criacao";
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
//$filter->setGroupBy("sim_int_codigo");

try {
    $arr = array();
    $simulacaoDao = new SimulacaoDao();
    $qtd = $simulacaoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $simulacaoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $simulacao Simulacao */
            foreach ($arrDados as $simulacao) {
                $arr[$i][] = formataDadoVazio($simulacao->getSim_int_codigo());
                if (GSecurity::verificarPermissao("CASO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Caso" href="' . URL_SYS . 'gerenciamento/caso/view/' . $simulacao->getCaso()->getCas_int_codigo() . '">' . GF::truncate($simulacao->getCaso()->getDescricao(true), 105, '...') . '</a>';
                else
                    $arr[$i][] = GF::truncate($simulacao->getCaso()->getDescricao(true), 105, '...');
                if (GSecurity::verificarPermissao("ALUNO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Aluno" href="' . URL_SYS . 'cadastros/aluno/view/' . $simulacao->getAluno()->getAlu_int_codigo() . '">' . $simulacao->getAluno()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $simulacao->getAluno()->getDescricao();
                if (GSecurity::verificarPermissao("ESTADO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $simulacao->getEstado()->getEst_cha_sigla() . '">' . $simulacao->getEstado()->getDescricao() . '</a>';
                else
                    $arr[$i][] = $simulacao->getEstado()->getDescricao();
                $arr[$i][] = formataDadoVazio($simulacao->getSim_dti_criacao_format());
                $arr[$i][] = formataDadoVazio($simulacao->getSim_dat_venda_format());
                $arr[$i][] = formataDadoVazio($simulacao->getSim_dat_prescricao_format());

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $simulacao->getSim_int_codigo() . "')";
                if (GSecurity::verificarPermissao("SIMULACAO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $simulacao->getSim_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("SIMULACAO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $simulacao->getSim_int_codigo() . "')";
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
