<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("relatorio"));


$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_POST["rel_int_codigo"]);
$relatorio->setRel_var_titulo($_POST["rel_var_titulo"]);
$relatorio->setRel_txt_query($_POST["rel_txt_query"]);
$relatorio->setRel_var_permissao(strtoupper($_POST["rel_var_permissao"]));
$relatorio->setRel_txt_projecoes($_POST["rel_txt_projecoes"]);
$relatorio->setRel_cha_status($_POST["rel_cha_status"]);

$relatorioDao = new RelatorioDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("RELATORIO_INS")) {
            echo json_encode($relatorioDao->insert($relatorio));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("RELATORIO_UPD")) {
            echo json_encode($relatorioDao->update($relatorio));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("RELATORIO_DEL")) {
            echo json_encode($relatorioDao->delete($relatorio));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
