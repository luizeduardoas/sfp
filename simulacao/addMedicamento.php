<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("medicamento"));

$arrMedicamentos = $_SESSION["medicamentos"] ?? array();

$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_POST["med_int_codigo"]);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectById($medicamento);
if (!is_null($medicamento->getMed_var_ean())) {
    $med_var_ean = $medicamento->getMed_var_ean();
    $med_var_nome = $medicamento->getMed_var_nome();
    $med_var_apresentacao = $medicamento->getMed_var_apresentacao();
    $med_int_quantidade_apresentacao = $medicamento->getMed_int_quantidade_apresentacao();

    if ($_POST["mc_int_quantidade"] > 0) {
        if ($_POST["mc_var_posologia"] > 0) {
            if ($_POST["mc_dec_preco"] > 0) {

                $total = $_POST["mc_int_quantidade"] * $_POST["mc_dec_preco"];
                $arrMedicamentos[] = array(
                    "med_int_codigo" => $_POST["med_int_codigo"],
                    "med_var_ean" => $med_var_ean,
                    "med_var_nome" => $med_var_nome,
                    "med_var_apresentacao" => $med_var_apresentacao,
                    "med_int_quantidade_apresentacao" => $med_int_quantidade_apresentacao,
                    "mc_int_quantidade" => $_POST["mc_int_quantidade"],
                    "mc_var_posologia" => $_POST["mc_var_posologia"],
                    "mc_dec_preco" => $_POST["mc_dec_preco"],
                    "ms" => $_POST["mc_dec_preco"],
                    "total" => $total
                );

                $_SESSION["medicamentos"] = $arrMedicamentos;

                $return["status"] = true;
                $return["msg"] = "Medicamento adicionado com sucesso.";
            } else {
                $return["status"] = false;
                $return["msg"] = "O Preço do medicamento deve ser informado.";
            }
        } else {
            $return["status"] = false;
            $return["msg"] = "A posologia do medicamento deve ser informada.";
        }
    } else {
        $return["status"] = false;
        $return["msg"] = "A quantidade do medicamento deve ser informada.";
    }
} else {
    $return["status"] = false;
    $return["msg"] = "Medicamento não encontrado para adicionar.";
}
echo json_encode($return);
?>