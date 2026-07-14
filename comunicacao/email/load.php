<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

require_once(ROOT_GENESIS . "inc/filter.class.php");
GF::import(array("emailForm"));

$filter = new GFilter();

$filtro_status = $_POST["filtro_status"];
if ($filtro_status != '-1')
    $filter->addFilter('AND', 'ema_cha_status', '=', 's', $filtro_status);


$search = $_POST["search"]["value"];
if (!empty($search)) {
    $filter->addLike("AND", array("ema_txt_mensagem", "ema_var_remetente", "ema_var_assunto", "ema_var_nome", "ema_var_contatos"), $search);
}

$arrColunas = array("ema_int_codigo", "ema_dti_envio", "ema_var_nome", "ema_var_remetente", "ema_var_assunto", "ema_var_contatos", "ema_txt_mensagem", "ema_cha_status");

$col = "ema_dti_envio";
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
//$filter->setGroupBy("ema_int_codigo");

try {
    $arr = array();
    $emailDao = new EmailFormDao();
    $qtd = $emailDao->selectCount($filter->getWhere(true), $filter->getParam());
    if ($qtd > 0) {
        $arrDados = $emailDao->select($filter->getWhere(false), $filter->getParam());
        if (count($arrDados) > 0) {
            $i = 0;
            /* @var $email EmailForm */
            foreach ($arrDados as $email) {
                $arr[$i][] = $email->getEma_int_codigo();
                $arr[$i][] = $email->getEma_dti_envio_format();
                $arr[$i][] = $email->getEma_var_nome();
                $arr[$i][] = $email->getEma_var_remetente();
                $arr[$i][] = $email->getEma_var_assunto();
                $arr[$i][] = $email->getEma_var_contatos();
      //        $arr[$i][] = GF::truncate($email->getEma_txt_mensagem(), 100, '...');
                $arr[$i][] = $email->getEma_cha_status_format();

                $arrayBotoes = array();
                $arrayBotoes["view"] = "__visualizar('" . $email->getEma_int_codigo() . "')";
                if ($email->getEma_cha_status() == 'L')
                    $arrayBotoes["naolida"] = "__naoLida('" . $email->getEma_int_codigo() . "')";
                else
                    $arrayBotoes["lida"] = "__lida('" . $email->getEma_int_codigo() . "')";

                if (GSecurity::verificarPermissao("EMAIL_DEL", false)) {
                    $arrayBotoes["delete"] = "__excluir('" . $email->getEma_int_codigo() . "')";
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
