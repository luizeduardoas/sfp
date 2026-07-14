<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("estado"));


$estado = new Estado();
$estado->setEst_cha_sigla($_POST["est_cha_sigla"]);
$estado->setEst_var_descricao($_POST["est_var_descricao"]);
$estado->setEst_cha_status($_POST["est_cha_status"]);

$estadoDao = new EstadoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("ESTADO_INS")) {
            echo json_encode($estadoDao->insert($estado));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("ESTADO_UPD")) {
            echo json_encode($estadoDao->update($estado));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("ESTADO_DEL")) {
            echo json_encode($estadoDao->delete($estado));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
