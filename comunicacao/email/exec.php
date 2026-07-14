<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarAutenticacaoAjax(true);

GF::import(array("emailForm"));


$email = new EmailForm();
$email->setEma_int_codigo($_POST["ema_int_codigo"]);

$emailDao = new EmailFormDao();

switch ($_POST["acao"]) {
    case "naolida":
        $email->setEma_cha_status('N');
        echo json_encode($emailDao->marcar($email));
        break;
    case "lida":
        $email->setEma_cha_status('L');
        echo json_encode($emailDao->marcar($email));
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("EMAIL_DEL")) {
            echo json_encode($emailDao->delete($email));
            break;
        }
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
