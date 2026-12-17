<?php

/** Ações (AJAX) da gestão de operadores pelo Responsável. Sempre JSON. */
// Garante resposta JSON mesmo com aviso/erro do PHP: descarta saída solta e devolve a mensagem do erro fatal
ob_start();
register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e["type"], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR))) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array("status" => false, "msg" => "Erro no servidor: " . $e["message"] . " (" . basename($e["file"]) . ":" . $e["line"] . ")"), JSON_UNESCAPED_UNICODE);
    }
});
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GF::import(array("usuario", "perfil", "usuarioVinculo"));
header('Content-Type: application/json; charset=utf-8');

function respOp($status, $msg = '', $extra = array()) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(array("status" => $status, "msg" => $msg), $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!GSecurity::verificarPermissaoAjax("OPERADOR")) {
    exit;
}
if ((int) getPerfilSessao() != PERFIL_RESPONSAVEL || is_null(getEmpresaSessao())) {
    respOp(false, "Somente o Responsável de uma empresa pode gerenciar operadores.");
}
$emp = (int) getEmpresaSessao();
$vinculoDao = new UsuarioVinculoDao();
$usuarioDao = new UsuarioDao();

switch ($_POST["acao"] ?? '') {

    case "incluir":
        if (!GSecurity::verificarPermissaoAjax("OPERADOR_INS")) {
            exit;
        }
        $cpf = trim($_POST["cpf"] ?? '');
        $nome = trim($_POST["nome"] ?? '');
        $email = trim($_POST["email"] ?? '');
        if (!validaCPF($cpf)) {
            respOp(false, "CPF inválido.");
        }
        $cpf = formatarCpf(preg_replace('/\D/', '', $cpf));

        $existente = new Usuario();
        $existente->setUsu_var_identificador($cpf);
        $existente = $usuarioDao->selectByIdentificador($existente);
        if (!is_null($existente->getUsu_int_codigo())) {
            // usuário já existe: só vincula se for um Operador (não expõe nem altera outros perfis)
            if ((int) $existente->getPerfil()->getPef_int_codigo() != PERFIL_OPERADOR) {
                respOp(false, "Este CPF pertence a um usuário com outro perfil e não pode ser vinculado como operador.");
            }
            foreach ($vinculoDao->selectByUsuario($existente->getUsu_int_codigo()) as $v) {
                if ((int) $v["pef_int_codigo"] == PERFIL_OPERADOR && (int) $v["emp_int_codigo"] == $emp) {
                    respOp(false, "Este usuário já é operador da sua empresa.");
                }
            }
            $r = $vinculoDao->incluir($existente->getUsu_int_codigo(), PERFIL_OPERADOR, $emp);
            respOp($r["status"], $r["status"] ? "Usuário existente vinculado como operador da sua empresa." : $r["msg"]);
        }

        if (mb_strlen($nome, 'UTF-8') < 3) {
            respOp(false, "Informe o nome do operador.");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            respOp(false, "Informe um e-mail válido.");
        }
        $perfil = new Perfil();
        $perfil->setPef_int_codigo(PERFIL_OPERADOR);
        $usuario = new Usuario();
        $usuario->setPerfil($perfil);
        $usuario->setUsu_var_nome($nome);
        $usuario->setUsu_var_identificador($cpf);
        $usuario->setUsu_var_email($email);
        $usuario->setUsu_var_senha(bin2hex(random_bytes(8)));
        $usuario->setUsu_cha_status('A');
        $usuario->setUsu_var_motivo(null);
        $usuario->setUsu_var_token(null);
        $usuario->setUsu_var_foto('unknown.png');
        $usuario->setUsu_cha_validado('S');
        $r = $usuarioDao->insert($usuario);
        if (!$r["status"]) {
            respOp(false, $r["msg"]);
        }
        $v = $vinculoDao->incluir($r["insertId"], PERFIL_OPERADOR, $emp);
        if (!$v["status"]) {
            respOp(false, "O usuário foi criado, mas o vínculo com a empresa falhou: " . $v["msg"] . " Peça ao administrador para concluir.");
        }
        // e-mail com o link para o operador criar a própria senha
        $envio = $usuarioDao->esqueciSenha($usuario);
        respOp(true, $envio["status"] ? "Operador cadastrado. Enviamos um e-mail para " . $email . " com o link para criar a senha." : "Operador cadastrado, mas o e-mail com o link de senha não pôde ser enviado. Use \"Reenviar senha\" na lista.");

    case "status":
        if (!GSecurity::verificarPermissaoAjax("OPERADOR_UPD")) {
            exit;
        }
        $usv = (int) ($_POST["usv"] ?? 0);
        $novo = (($_POST["status"] ?? '') == 'I') ? 'I' : 'A';
        if (!painelOperadorDaEmpresa($usv, $emp)) {
            respOp(false, "Operador não encontrado na sua empresa.");
        }
        $r = $vinculoDao->alterarStatus($usv, $novo);
        respOp($r["status"], $r["status"] ? ($novo == 'A' ? "Operador ativado." : "Operador inativado.") : $r["msg"]);

    case "reenviar":
        if (!GSecurity::verificarPermissaoAjax("OPERADOR_UPD")) {
            exit;
        }
        $usv = (int) ($_POST["usv"] ?? 0);
        $uid = painelOperadorDaEmpresa($usv, $emp);
        if (!$uid) {
            respOp(false, "Operador não encontrado na sua empresa.");
        }
        $u = new Usuario();
        $u->setUsu_int_codigo($uid);
        $u = $usuarioDao->selectById($u);
        $envio = $usuarioDao->esqueciSenha($u);
        respOp($envio["status"], $envio["status"] ? "E-mail com o link de senha enviado para " . $u->getUsu_var_email() . "." : $envio["msg"]);

    default:
        respOp(false, "Ação inválida.");
}

/** retorna o usu_int_codigo se o vínculo for de Operador da empresa; senão 0 */
function painelOperadorDaEmpresa($usv, $emp) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT usu_int_codigo FROM usuario_vinculo WHERE usv_int_codigo = ? AND emp_int_codigo = ? AND pef_int_codigo = ?", array("iii", $usv, $emp, PERFIL_OPERADOR));
    $uid = 0;
    if ($mysql->fetch()) {
        $uid = (int) $mysql->res[0];
    }
    $mysql->close();
    return $uid;
}
