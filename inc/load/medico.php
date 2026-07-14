<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

require_once("../global.php");
GF::import(array("medico"));

$medico = new Medico();
$medico->setMed_var_crm($_POST["med_var_crm"]);
$medicoDao = new MedicoDao();
$medico = $medicoDao->selectByCrm($medico);
if ($medico->getMed_cha_status() == 'A') {
    echo json_encode(array("status" => true, "med_var_nome" => $medico->getMed_var_nome()));
} else {
    echo json_encode(array("status" => false, "msg" => "Não foi encontrado médico com esse CRM"));
}
?>