<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GF::import(array("filtro", "relatorio"));

$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_POST["rel_int_codigo"]);

$filtro = new Filtro();
$filtro->setFil_int_codigo($_POST["fil_int_codigo"]);
$filtro->setRelatorio($relatorio);
$filtro->setFil_var_identificador($_POST["fil_var_identificador"]);
$filtro->setFil_var_titulo($_POST["fil_var_titulo"]);
$filtro->setFil_cha_tipo($_POST["fil_cha_tipo"]);
$filtro->setFil_int_tamanho($_POST["fil_int_tamanho"]);
$filtro->setFil_int_ordem($_POST["fil_int_ordem"]);
$filtro->setFil_txt_valores($_POST["fil_txt_valores"]);
$filtro->setFil_var_default($_POST["fil_var_default"]);

$filtroDao = new FiltroDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("FILTRO_INS")) {
            echo json_encode($filtroDao->insert($filtro));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("FILTRO_UPD")) {
            echo json_encode($filtroDao->update($filtro));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("FILTRO_DEL")) {
            echo json_encode($filtroDao->delete($filtro));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
