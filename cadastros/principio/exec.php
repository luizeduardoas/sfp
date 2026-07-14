<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("principio"));


$principio = new Principio();
$principio->setPri_int_codigo($_POST["pri_int_codigo"]);
$principio->setPri_var_descricao($_POST["pri_var_descricao"]);
$principio->setPri_var_identificador($_POST["pri_var_identificador"]);
$principio->setPri_cha_sexo($_POST["pri_cha_sexo"]);
$principio->setPri_int_idade_minima($_POST["pri_int_idade_minima"]);
$principio->setPri_int_idade_maxima($_POST["pri_int_idade_maxima"]);
$principio->setPri_int_validade($_POST["pri_int_validade"]);
$principio->setPri_int_quantidade_minima($_POST["pri_int_quantidade_minima"]);
$principio->setPri_int_quantidade_maxima($_POST["pri_int_quantidade_maxima"]);
$principio->setPri_int_tempo_bloqueio($_POST["pri_int_tempo_bloqueio"]);
$principio->setPri_dec_taxa($_POST["pri_dec_taxa"]);

$principioDao = new PrincipioDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("PRINCIPIO_INS")) {
            echo json_encode($principioDao->insert($principio));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("PRINCIPIO_UPD")) {
            echo json_encode($principioDao->update($principio));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("PRINCIPIO_DEL")) {
            echo json_encode($principioDao->delete($principio));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
