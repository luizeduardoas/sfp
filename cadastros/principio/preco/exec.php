<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GF::import(array("principio", "estado", "preco"));

$principio = new Principio();
$principio->setPri_int_codigo($_POST["pri_int_codigo"]);
$estado = new Estado();
$estado->setEst_cha_sigla($_POST["est_cha_sigla"]);

$preco = new Preco();
$preco->setPre_int_codigo($_POST["pre_int_codigo"]);
$preco->setPrincipio($principio);
$preco->setEstado($estado);
$preco->setPre_dec_valor_referencia($_POST["pre_dec_valor_referencia"]);
$preco->setPre_dec_taxa($_POST["pre_dec_taxa"] ?? null);

$precoDao = new PrecoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("PRECO_INS")) {
            echo json_encode($precoDao->insert($preco));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("PRECO_UPD")) {
            echo json_encode($precoDao->update($preco));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("PRECO_DEL")) {
            echo json_encode($precoDao->delete($preco));
        }
        break;
    case "lote":
        if (GSecurity::verificarPermissaoAjax("PRECO_LOTE")) {
            $arrEstados = array();
            foreach ($_POST as $post => $val) {
                if (substr($post, 2, 1) == '_') {
                    $sigla = substr($post, 0, 2);
                    $campo = substr($post, 3);
                    $arrEstados[$sigla][$campo] = $val;
                }
            }
            echo json_encode($precoDao->lote($_POST["pri_int_codigo"], $arrEstados));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
