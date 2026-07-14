<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GF::import(array("comentario", "retorno"));

$retorno = new Retorno();
$retorno->setRet_cha_codigo($_POST["ret_cha_codigo"]);

$comentario = new Comentario();
$comentario->setCom_int_codigo($_POST["com_int_codigo"]);
$comentario->setRetorno($retorno);
$comentario->setCom_var_descricao($_POST["com_var_descricao"]);
$comentario->setCom_var_video($_POST["com_var_video"]);

$comentarioDao = new ComentarioDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("COMENTARIO_INS")) {
            echo json_encode($comentarioDao->insert($comentario));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("COMENTARIO_UPD")) {
            echo json_encode($comentarioDao->update($comentario));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("COMENTARIO_DEL")) {
            echo json_encode($comentarioDao->delete($comentario));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
