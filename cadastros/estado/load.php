<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("estado"));

$filter = new GFilter();

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'est_cha_status', '=', 's', $filtro_status);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("est_var_descricao"), $search);    
}

$arrColunas = array("est_cha_sigla","est_var_descricao","est_cha_status");
    
$col = "est_cha_sigla";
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
//$filter->setGroupBy("est_cha_sigla");

try {
    $arr = array();
    $estadoDao = new EstadoDao();
    $qtd = $estadoDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $estadoDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $estado Estado */
            foreach ($arrDados as $estado) {  
				$arr[$i][] = formataDadoVazio($estado->getEst_cha_sigla());
				$arr[$i][] = formataDadoVazio($estado->getEst_var_descricao());
				$arr[$i][] = '<span class="label label-sm label-' . labelStatus($estado->getEst_cha_status()) . '  label-white middle">' . $estado->getEst_cha_status_format() . '</span>';

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $estado->getEst_cha_sigla() . "')";
                if (GSecurity::verificarPermissao("ESTADO_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $estado->getEst_cha_sigla() . "')";
                }
                if (GSecurity::verificarPermissao("ESTADO_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $estado->getEst_cha_sigla() . "')";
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
