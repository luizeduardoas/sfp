<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("intercambialidade"));


$intercambialidade = new Intercambialidade();
$intercambialidade->setInt_int_codigo($_POST["int_int_codigo"]);
$intercambialidade->setInt_var_descricao($_POST["int_var_descricao"]);

$intercambialidadeDao = new IntercambialidadeDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("INTERCAMBIALIDADE_INS")) {
            echo json_encode($intercambialidadeDao->insert($intercambialidade));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("INTERCAMBIALIDADE_UPD")) {
            echo json_encode($intercambialidadeDao->update($intercambialidade));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("INTERCAMBIALIDADE_DEL")) {
            echo json_encode($intercambialidadeDao->delete($intercambialidade));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
