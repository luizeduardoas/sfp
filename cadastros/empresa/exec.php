<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GF::import(array("empresa"));


$empresa = new Empresa();
$empresa->setEmp_int_codigo(($_POST["emp_int_codigo"] ?? ''));
$empresa->setEmp_var_nome(($_POST["emp_var_nome"] ?? ''));
$empresa->setEmp_var_razao_social(($_POST["emp_var_razao_social"] ?? ''));
$empresa->setEmp_var_marca(seVazioRetorneNulo(basename($_POST["atual"] ?? '')));
$empresa->setEmp_var_cnpj(formataCnpj($_POST["emp_var_cnpj"] ?? ''));
$empresa->setEst_cha_sigla(($_POST["est_cha_sigla"] ?? ''));
$empresa->setEmp_cha_status(($_POST["emp_cha_status"] ?? ''));

$empresaDao = new EmpresaDao();

// CNPJ é obrigatório e precisa ser válido para inserir ou alterar
if (in_array(($_POST["acao"] ?? ''), array("ins", "upd")) && !validaCNPJ($empresa->getEmp_var_cnpj())) {
    echo '{"status": false, "msg":"CNPJ inválido."}';
    exit;
}

/**
 * Se veio uma imagem nova de marca, salva e coloca o nome do arquivo na empresa.
 * @param Empresa $empresa
 * @return array status, msg, novo (true quando uma imagem nova foi salva)
 */
function processarMarca($empresa) {
    $retorno = array("status" => true, "msg" => "", "novo" => false);
    if (isset($_FILES["emp_var_marca_arq"]) && $_FILES["emp_var_marca_arq"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $salvo = salvarMarcaEmpresa($_FILES["emp_var_marca_arq"]);
        if (!$salvo["status"]) {
            return array("status" => false, "msg" => $salvo["msg"], "novo" => false);
        }
        $empresa->setEmp_var_marca($salvo["arquivo"]);
        $retorno["novo"] = true;
    }
    return $retorno;
}

switch (($_POST["acao"] ?? '')) {
    case "ins":
        if (GSecurity::verificarPermissaoAjax("EMPRESA_INS")) {
            $upload = processarMarca($empresa);
            if ($upload["status"]) {
                $retorno = $empresaDao->insert($empresa);
                if (!$retorno["status"] && $upload["novo"]) {
                    excluirMarcaEmpresa($empresa->getEmp_var_marca());
                }
                echo json_encode($retorno);
            } else {
                echo json_encode($upload);
            }
        }
        break;
    case "upd":
        if (GSecurity::verificarPermissaoAjax("EMPRESA_UPD")) {
            $empresaAtual = new Empresa();
            $empresaAtual->setEmp_int_codigo($empresa->getEmp_int_codigo());
            $anterior = $empresaDao->selectById($empresaAtual)->getEmp_var_marca();
            $upload = processarMarca($empresa);
            if ($upload["status"]) {
                $retorno = $empresaDao->update($empresa);
                if ($retorno["status"] && $upload["novo"]) {
                    excluirMarcaEmpresa($anterior);
                } elseif (!$retorno["status"] && $upload["novo"]) {
                    excluirMarcaEmpresa($empresa->getEmp_var_marca());
                }
                echo json_encode($retorno);
            } else {
                echo json_encode($upload);
            }
        }
        break;
    case "del":
        if (GSecurity::verificarPermissaoAjax("EMPRESA_DEL")) {
            $empresaAtual = new Empresa();
            $empresaAtual->setEmp_int_codigo($empresa->getEmp_int_codigo());
            $anterior = $empresaDao->selectById($empresaAtual)->getEmp_var_marca();
            $retorno = $empresaDao->delete($empresa);
            if ($retorno["status"]) {
                excluirMarcaEmpresa($anterior);
            }
            echo json_encode($retorno);
        }
        break;
    default:
        echo '{"status": false, "msg":"Ação inválida"}';
        break;
}
?>
