<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("simulacao", "caso", "usuario", "empresa", "estado"));

$caso = new Caso();
$caso->setCas_int_codigo($_POST["cas_int_codigo"]);
$usuario = new Usuario();
$usuario->setUsu_int_codigo($_POST["usu_int_codigo"]);
$empresa = new Empresa();
$empresa->setEmp_int_codigo((isset($_POST["emp_int_codigo"]) && (int) $_POST["emp_int_codigo"] > 0) ? (int) $_POST["emp_int_codigo"] : null);
$estado = new Estado();
$estado->setEst_cha_sigla($_POST["est_cha_sigla"]);

$simulacao = new Simulacao();
$simulacao->setSim_int_codigo($_POST["sim_int_codigo"]);
$simulacao->setCaso($caso);
$simulacao->setUsuario($usuario);
$simulacao->setEmpresa($empresa);
$simulacao->setEstado($estado);
$simulacao->setSim_dti_criacao(GF::formatarData($_POST["sim_dti_criacao"]));
$simulacao->setSim_dat_venda(GF::formatarData($_POST["sim_dat_venda"]));
$simulacao->setSim_dat_prescricao(GF::formatarData($_POST["sim_dat_prescricao"]));

$simulacaoDao = new SimulacaoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("SIMULACAO_INS")) {
            echo json_encode($simulacaoDao->insert($simulacao));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("SIMULACAO_UPD")) {
            echo json_encode($simulacaoDao->update($simulacao));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("SIMULACAO_DEL")) {
            echo json_encode($simulacaoDao->delete($simulacao));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
