<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

require_once("../global.php");
GF::import(array("paciente"));

$paciente = new Paciente();
$paciente->setPac_var_cpf($_POST["pac_var_cpf"]);
$pacienteDao = new PacienteDao();
$paciente = $pacienteDao->selectByCpf($paciente);
if ($paciente->getPac_cha_status() == 'A') {
    echo json_encode(array("status" => true, "pac_var_nome" => $paciente->getPac_var_nome(), "pac_cha_sexo" => $paciente->getPac_cha_sexo_format(), "pac_int_idade" => $paciente->getPac_int_idade()));
} else {
    echo json_encode(array("status" => false, "msg" => "Não foi encontrado paciente com esse CPF"));
}
?>