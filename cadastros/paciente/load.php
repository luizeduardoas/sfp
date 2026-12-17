<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("paciente"));

$filter = new GFilter();
// pacientes reais (por empresa) não aparecem no cadastro administrativo
$filter->addClause("AND pac.emp_int_codigo IS NULL");

$filtro_sexo = $_POST["filtro_sexo"];
if ($filtro_sexo != '-1')
    $filter->addFilter('AND', 'pac_cha_sexo', '=', 's', $filtro_sexo);

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'pac_cha_status', '=', 's', $filtro_status);

$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("pac_var_nome", "pac_var_cpf"), $search);
}

$arrColunas = array("pac_int_codigo", "pac_var_nome", "pac_var_cpf", "pac_cha_sexo", "pac_int_idade", "pac_cha_status");

$col = "pac_var_nome";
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
//$filter->setGroupBy("pac_int_codigo");

try {
    $arr = array();
    $pacienteDao = new PacienteDao();
    $qtd = $pacienteDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $pacienteDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $paciente Paciente */
            foreach ($arrDados as $paciente) {
                $arr[$i][] = formataDadoVazio($paciente->getPac_int_codigo());
                $arr[$i][] = formataDadoVazio($paciente->getPac_var_nome());
                $arr[$i][] = formataDadoVazio($paciente->getPac_var_cpf());
                $arr[$i][] = formataDadoVazio($paciente->getPac_cha_sexo_format());
                $arr[$i][] = formataDadoVazio($paciente->getPac_int_idade());
                $arr[$i][] = '<span class="label label-sm label-' . labelStatus($paciente->getPac_cha_status()) . '  label-white middle">' . $paciente->getPac_cha_status_format() . '</span>';

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $paciente->getPac_int_codigo() . "')";
                if (GSecurity::verificarPermissao("PACIENTE_UPD", false)) {
                    $arrayBotoes["update"] = "__alterar('" . $paciente->getPac_int_codigo() . "')";
                }
                if (GSecurity::verificarPermissao("PACIENTE_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $paciente->getPac_int_codigo() . "')";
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
