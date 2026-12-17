<?php

require_once("../../inc/global.php");
GF::import(array("usuario", "perfil", "usuarioVinculo"));

$perfil = new Perfil();
$perfil->setPef_int_codigo(($_POST["pef_int_codigo"] ?? ''));

$usuario = new Usuario();
$usuario->setUsu_int_codigo(($_POST["usu_int_codigo"] ?? ''));
$usuario->setPerfil($perfil);
$usuario->setUsu_var_nome(($_POST["usu_var_nome"] ?? ''));
$usuario->setUsu_var_identificador(($_POST["usu_var_identificador"] ?? ''));
$usuario->setUsu_var_email(($_POST["usu_var_email"] ?? ''));
$usuario->setUsu_var_senha(seVazioRetorneNulo(($_POST["usu_var_senha"] ?? '')));
$usuario->setUsu_cha_status(($_POST["usu_cha_status"] ?? ''));
$usuario->setUsu_var_motivo((($_POST["usu_cha_status"] ?? '') == 'A') ? null : ($_POST["usu_var_motivo"] ?? ''));
$usuario->setUsu_var_token(seVazioRetorneNulo(($_POST["usu_var_token"] ?? '')));
$usuario->setUsu_var_foto(seVazioRetorneNulo(($_POST["usu_var_foto"] ?? '')));
$usuario->setUsu_cha_validado(($_POST["usu_cha_validado"] ?? ''));

$usuarioDao = new UsuarioDao();
$vinculoDao = new UsuarioVinculoDao();

switch ($_POST["acao"] ?? '') {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("USUARIO_INS")) {
            $result["status"] = true;
            if (!is_null($_FILES["usu_var_foto"]) && $_FILES["usu_var_foto"] != 'undefined') {
                $result[] = fazerUpload($_FILES["usu_var_foto"], "usuario/", true, false);
                $result["status"] = $result[0]['status'] == 'success';
                $result["msg"] = $result[0]['message'];
                $usuario->setUsu_var_foto(formataArquivoURL('usuario', $result[0]["url"]));
            } else {
                $usuario->setUsu_var_foto(formataArquivoURL('usuario', $_POST["atual"]));
            }
            if ($result["status"]) {
                $retorno = $usuarioDao->insert($usuario);
                if ($retorno["status"]) {
                    // perfil principal global: cria o vínculo global; perfil por empresa: os vínculos são feitos na tela de Vínculos
                    $vinc = $vinculoDao->validar(array(), $usuario->getPerfil()->getPef_int_codigo());
                    if ($vinc["status"]) {
                        $sinc = $vinculoDao->sincronizar($retorno["insertId"], $vinc["lista"]);
                        if (!$sinc["status"]) {
                            $retorno["status"] = false;
                            $retorno["msg"] = "O usuário foi cadastrado, mas o vínculo não foi gravado: " . $sinc["msg"] . " Abra o usuário e use o botão Vínculos.";
                        }
                    }
                }
                echo json_encode($retorno);
            } else {
                echo json_encode($result);
            }
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("USUARIO_UPD")) {
            $result["status"] = true;
            if (!is_null($_FILES["usu_var_foto"]) && $_FILES["usu_var_foto"] != 'undefined') {
                $result[] = fazerUpload($_FILES["usu_var_foto"], "usuario/", true, false);
                $result["status"] = $result[0]['status'] == 'success';
                $result["msg"] = $result[0]['message'];
                $usuario->setUsu_var_foto(formataArquivoURL('usuario', $result[0]["url"]));
            } else {
                $usuario->setUsu_var_foto(formataArquivoURL('usuario', $_POST["atual"]));
            }
            if ($result["status"]) {
                echo json_encode($usuarioDao->update($usuario));
            } else {
                echo json_encode($result);
            }
        }
        break;
    case "vinculos":
        if (GSecurity::verificarPermissaoAjax("USUARIO_UPD")) {
            $atual = $usuarioDao->selectById($usuario);
            if (is_null($atual->getUsu_var_nome())) {
                echo json_encode(array("status" => false, "msg" => "Usuário não encontrado."));
            } else {
                $lista = json_decode($_POST["vinculos"] ?? '', true);
                $vinc = $vinculoDao->validar(is_array($lista) ? $lista : array(), $atual->getPerfil()->getPef_int_codigo());
                echo json_encode($vinc["status"] ? $vinculoDao->sincronizar($atual->getUsu_int_codigo(), $vinc["lista"]) : $vinc);
            }
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("USUARIO_DEL")) {
            if ($vinculoDao->countComEmpresa($usuario->getUsu_int_codigo()) > 0) {
                echo json_encode(array("status" => false, "msg" => "Esse usuário possui vínculos com empresas e não pode ser excluído. Remova os vínculos na tela de Vínculos do usuário (ou apenas inative o usuário)."));
            } else {
                // vínculos globais (sem empresa) saem junto com o usuário
                $limpeza = $vinculoDao->excluirGlobais($usuario->getUsu_int_codigo());
                echo json_encode($limpeza["status"] ? $usuarioDao->delete($usuario) : $limpeza);
            }
        }
        break;
    case "sel":
        $usuario = $usuarioDao->selectById($usuario);
        echo json_encode($usuario->getArray());
        break;
    case "log":
        if (GSecurity::verificarPermissaoAjax("USUARIO_REP")) {
            echo json_encode($usuarioDao->logarComo($usuario));
        }
        break;
    case "enviar":
        $usuario = $usuarioDao->selectById($usuario);
        echo json_encode($usuarioDao->esqueciSenha($usuario));
        //echo json_encode($usuarioDao->gerarNovaSenha($usuario));
        break;
    case "validarIdentificador":
        echo json_encode($usuarioDao->validarIdentificador($usuario));
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>