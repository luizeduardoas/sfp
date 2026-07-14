<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("medicamento", "principio", "intercambialidade"));

$principio = new Principio();
$principio->setPri_int_codigo($_POST["pri_int_codigo"]);
$intercambialidade = new Intercambialidade();
$intercambialidade->setInt_int_codigo($_POST["int_int_codigo"]);

$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_POST["med_int_codigo"]);
$medicamento->setPrincipio($principio);
$medicamento->setIntercambialidade($intercambialidade);
$medicamento->setMed_var_ean($_POST["med_var_ean"]);
$medicamento->setMed_var_nome($_POST["med_var_nome"]);
$medicamento->setMed_var_apresentacao($_POST["med_var_apresentacao"]);
$medicamento->setMed_cha_participa($_POST["med_cha_participa"]);
$medicamento->setMed_int_quantidade_apresentacao($_POST["med_int_quantidade_apresentacao"]);

$medicamentoDao = new MedicamentoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTO_INS")) {
            echo json_encode($medicamentoDao->insert($medicamento));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTO_UPD")) {
            echo json_encode($medicamentoDao->update($medicamento));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("MEDICAMENTO_DEL")) {
            echo json_encode($medicamentoDao->delete($medicamento));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
