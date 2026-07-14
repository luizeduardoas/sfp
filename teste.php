<?php

require_once("inc/global.php");
echo '<pre>';
var_dump(date("d/m/Y H:i:s"));
var_dump(extension_loaded('openssl') ? 'SSL loaded' : 'SSL not loaded');
echo '</pre>';

//echo '<pre>';
//var_dump(salvarEvento('S', '$titulo', '$dados'));
//echo '</pre>';


$email = new GEmail();
$email->setMensagem("teste");
$email->setAssunto("teste");
$email->setDestinatario("luiz<luiz.eduardo.as@gmail.com>");
$returnEmail = $email->enviar();
if ($returnEmail["status"]) {
    $return["msg"] = "Email enviado com sucesso.";
} else {
    $return["status"] = false;
    $return["msg"] = $returnEmail["msg"];
}
echo '<pre>';
var_dump($return);
echo '</pre>';
?>