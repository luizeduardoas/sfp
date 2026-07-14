<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("retorno"));


$retorno = new Retorno();
$retorno->setRet_cha_codigo(strtoupper($_POST["ret_cha_codigo"]));
$retorno->setRet_var_descricao($_POST["ret_var_descricao"]);
$retorno->setRet_var_video($_POST["ret_var_video"]);

$retornoDao = new RetornoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("RETORNO_INS")) {
            echo json_encode($retornoDao->insert($retorno));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("RETORNO_UPD")) {
            echo json_encode($retornoDao->update($retorno));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("RETORNO_DEL")) {
            echo json_encode($retornoDao->delete($retorno));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
