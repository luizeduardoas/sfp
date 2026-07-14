<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("aluno"));

$filter = new GFilter();

$filtro_estado = $_POST["filtro_estado"];
if ($filtro_estado != '-1')
    $filter->addFilter('AND', 'est_cha_sigla', '=', 's', $filtro_estado);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("alu_var_nome"), $search);
}

$arrColunas = array("alu_int_codigo", "usu_int_codigo", "use_int_codigo", "alu_var_nome", "est_cha_sigla");

$col = "alu_var_nome";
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
//$filter->setGroupBy("alu_int_codigo");

try {
    $arr = array();
    $alunoDao = new AlunoDao();
    $qtd = $alunoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $alunoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $aluno Aluno */
            foreach ($arrDados as $aluno) {
                $arr[$i][] = formataDadoVazio($aluno->getAlu_int_codigo());
                if (GSecurity::verificarPermissao("USUARIO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Usuário" href="' . URL_SYS . 'cadastros/usuario/view/' . $aluno->getUsuario()->getUsu_int_codigo() . '">' . $aluno->getUsuario()->getDescricao(true) . '</a>';
                else
                    $arr[$i][] = $aluno->getUsuario()->getDescricao(true);
                $arr[$i][] = formataDadoVazio($aluno->getUse_int_codigo());
                $arr[$i][] = formataDadoVazio($aluno->getAlu_var_nome());
                if (GSecurity::verificarPermissao("ESTADO", false))
                    $arr[$i][] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $aluno->getEstado()->getEst_cha_sigla() . '">' . $aluno->getEstado()->getDescricao(true) . '</a>';
                else
                    $arr[$i][] = $aluno->getEstado()->getDescricao(true);

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $aluno->getAlu_int_codigo() . "')";
                if (GSecurity::verificarPermissao("ALUNO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $aluno->getAlu_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("ALUNO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $aluno->getAlu_int_codigo() . "')";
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
