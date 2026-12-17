<?php

/** Ações (AJAX) da tela "Minha empresa" do Responsável. Sempre JSON. */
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
GF::import(array("empresa"));

function respEmp($status, $msg = '', $extra = array()) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(array("status" => $status, "msg" => $msg), $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!GSecurity::verificarPermissaoAjax("PAINEL")) {
    exit;
}
if ((int) getPerfilSessao() != PERFIL_RESPONSAVEL || is_null(getEmpresaSessao())) {
    respEmp(false, "Somente o Responsável da empresa pode alterar os dados da empresa.");
}
$empresaDao = new EmpresaDao();
$empresa = carregarEmpresaSessao();   // sempre a empresa do contexto: o código não vem da tela
if (is_null($empresa)) {
    respEmp(false, "Empresa não encontrada.");
}
$marcaAnterior = $empresa->getEmp_var_marca();

switch ($_POST["acao"] ?? '') {
    case "dados":
        // o Responsável altera somente o nome fantasia; razão social, CNPJ e estado ficam como estão
        $nome = trim($_POST["nome"] ?? '');
        if (mb_strlen($nome, 'UTF-8') < 3) {
            respEmp(false, "Informe o nome fantasia da empresa.");
        }
        $empresa->setEmp_var_nome($nome);
        $r = $empresaDao->update($empresa);
        if ($r["status"]) {
            $_SESSION["emp_var_nome"] = $nome;
        }
        respEmp($r["status"], $r["msg"]);

    case "marca":
        $novo = false;
        if (!empty($_POST["remover"])) {
            $empresa->setEmp_var_marca(null);
        } elseif (isset($_FILES["marca"]) && $_FILES["marca"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $salvo = salvarMarcaEmpresa($_FILES["marca"]);
            if (!$salvo["status"]) {
                respEmp(false, $salvo["msg"]);
            }
            $empresa->setEmp_var_marca($salvo["arquivo"]);
            $novo = true;
        } else {
            respEmp(false, "Escolha uma imagem para a marca.");
        }
        $r = $empresaDao->update($empresa);
        if ($r["status"]) {
            excluirMarcaEmpresa($marcaAnterior);
            $_SESSION["emp_var_marca"] = $empresa->getEmp_var_marca();
        } elseif ($novo) {
            excluirMarcaEmpresa($empresa->getEmp_var_marca());
        }
        respEmp($r["status"], $r["status"] ? "Marca atualizada." : $r["msg"]);

    default:
        respEmp(false, "Ação inválida.");
}
