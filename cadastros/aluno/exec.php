<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("aluno", "usuario", "estado", "perfil"));

$perfil = new Perfil();
$perfil->setPef_int_codigo($_POST["pef_int_codigo"]);

$usuario = new Usuario();
$usuario->setUsu_int_codigo(seVazioRetorneNulo($_POST["usu_int_codigo"]));
$usuario->setPerfil($perfil);
$usuario->setUsu_var_nome($_POST["usu_var_nome"]);
if (seNuloOuVazio($_POST["txt_cod_usu_int_codigo"])) {
    $usuario->setUsu_var_identificador(seVazioRetorneNulo($_POST["usu_var_identificador"]));
} else {
    $usuario->setUsu_var_identificador(seVazioRetorneNulo($_POST["txt_cod_usu_int_codigo"]));
}
$usuario->setUsu_var_email(seVazioRetorneNulo($_POST["alu_var_email"]));
$usuario->setUsu_var_senha(seVazioRetorneNulo($_POST["usu_var_senha"]));
$usuario->setUsu_cha_status($_POST["usu_cha_status"]);
$usuario->setUsu_var_motivo(($_POST["usu_int_status"] == 'A') ? null : $_POST["usu_var_motivo"]);
$usuario->setUsu_var_token(seVazioRetorneNulo($_POST["usu_var_token"]));
$usuario->setUsu_var_foto(seVazioRetorneNulo($_POST["usu_var_foto"]));
$usuario->setUsu_cha_validado($_POST["usu_cha_validado"]);

$estado = new Estado();
$estado->setEst_cha_sigla($_POST["est_cha_sigla"]);

$aluno = new Aluno();
$aluno->setAlu_int_codigo($_POST["alu_int_codigo"]);
$aluno->setUsuario($usuario);
$aluno->setUse_int_codigo(seVazioOuMenosUmRetorneNulo($_POST["use_int_codigo"]));
$aluno->setAlu_var_nome($_POST["alu_var_nome"]);
$aluno->setEstado($estado);

$alunoDao = new AlunoDao();

switch ($_POST["acao"]) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("ALUNO_INS")) {
            echo json_encode($alunoDao->insertUsuario($aluno));
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("ALUNO_UPD")) {
            echo json_encode($alunoDao->update($aluno));
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("ALUNO_DEL")) {
            echo json_encode($alunoDao->delete($aluno));
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
