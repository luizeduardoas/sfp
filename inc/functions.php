<?php

/**
 * Retorna um Objeto do tipo Usuario que está na sessão
 *
 * @return Usuario
 */
function getUsuarioSessao() {
    $usuario = new Usuario();
    if (isset($_SESSION['usuario'])) {
        $usuario = unserialize($_SESSION['usuario']);
    } else
        $usuario = null;
    return $usuario;
}

//function setUsuarioSessao($user) {
//    $usuario = new Usuario();
//    $usuario->setUsu_var_email($user['email']);
//    $usuarioDao = new UsuarioDao();
//    $usuario = $usuarioDao->selectByEmail($usuario);
//    if (!is_null($usuario->getUsu_var_nome())) {
//        unset($_SESSION["pef_int_codigo"]);
//        unset($_SESSION["usuario"]);
//        $_SESSION["usuario"] = serialize($usuario);
//        $usuarioDao->carregarPermissoes();
//    }
//}

/**
 * Altera o perfil do usuário da sessão
 * 
 * @param int $pef_int_codigo
 */
function setPerfilSessao($pef_int_codigo) {
    if (is_null($pef_int_codigo)) {
        unset($_SESSION["pef_int_codigo"]);
    } else {
        $usuario = getUsuarioSessao();
        if (!is_null($usuario)) {
            unset($_SESSION["pef_int_codigo"]);
            unset($_SESSION["usuario"]);
            $perfil = new Perfil();
            $perfil->setPef_int_codigo($pef_int_codigo);
            if (!is_null($pef_int_codigo)) {
                $perfilDao = new PerfilDao();
                $perfil = $perfilDao->selectById($perfil);
                $_SESSION["pef_int_codigo"] = $pef_int_codigo;
            }
            $usuario->setPerfil($perfil);
            $_SESSION["usuario"] = serialize($usuario);
            $usuarioDao = new UsuarioDao();
            $usuarioDao->carregarPermissoes();
        }
    }
}

/**
 * Retorna o código do perfil que está na sessão, se não existir, retorna null
 * 
 * @return int
 */
function getPerfilSessao() {
    return (isset($_SESSION['pef_int_codigo'])) ? $_SESSION['pef_int_codigo'] : null;
}

/**
 * Retorna um Objeto do tipo Aluno que está na sessão
 *
 * @return Aluno
 */
function getAlunoSessao() {
    GF::import(array("aluno"));
    $usuarioSessao = getUsuarioSessao();
    $aluno = new Aluno();
    $alunoDao = new AlunoDao();
    $arrAlunos = $alunoDao->selectByUsuario($usuarioSessao);
    if (count($arrAlunos)) {
        $aluno = $arrAlunos[0];
    } else {
        $aluno = null;
    }
    return $aluno;
}

/**
 * Exclui um arquivo $arq de uma pasta $path, contidas na pasta uploads no servidor
 *
 * @param String $path
 * @param String $arq
 */
function deleteUpload($path, $arq) {
    if ((!seNuloOuVazio($arq)) && ($arq != "unknown.jpg") && ($arq != "unknown.png")) {
        if (file_exists(ROOT_UPLOAD . $path . "/" . $arq)) {
            @unlink(ROOT_UPLOAD . $path . "/" . $arq);
        }
    }
}

/**
 * Exclui um arquivo $arq de uma pasta $path, contidas na pasta uploads no servidor
 * e no S3 da Amazon
 * 
 * @param String $path
 * @param String $arq
 */
function deleteUploadS3($path, $arq) {
    if (($arq != "unknown.jpg") && ($arq != "unknown.png")) {
        require_once(ROOT_SYS_INC . "aws/AwsS3.php");
        $s3 = new AwsS3();
        if ($s3->Existe($path . "/" . $arq)) {
            $s3->Apagar($path . "/" . $arq);
            @unlink(ROOT_UPLOAD . $path . "/" . $arq);
        }
    }
}

/**
 * Retorna o arquivo com a url pronta para exibir, validando se existe o arquivo, senão exibe unknown
 * 
 * @param string $path
 * @param string $arq
 * @param string $tamanho
 * @return string
 */
function setUpload($path, $arq, $tamanho = '') {
    $retorno = '';
    if ((!is_null($arq)) && ($arq != '') && (GF::seExiste(URL_UPLOAD . $path . "/" . $arq))) {
        switch (strtoupper($tamanho)) {
            case "P":
                $retorno = pathinfo($arq, PATHINFO_FILENAME) . '_p.' . pathinfo($arq, PATHINFO_EXTENSION);
                break;
            case "M":
                $retorno = pathinfo($arq, PATHINFO_FILENAME) . '_m.' . pathinfo($arq, PATHINFO_EXTENSION);
                break;
            default:
                $retorno = $arq;
                break;
        }
    } else {
        switch (strtoupper($tamanho)) {
            case "P":
                $retorno = "unknown_p.png";
                break;
            case "M":
                $retorno = "unknown_m.png";
                break;
            default:
                $retorno = "unknown.png";
                break;
        }
    }

    return URL_UPLOAD . $path . "/" . $retorno;
}

/**
 * Formata a url de um arquivo retirando toda url e deixando somente o nome do aruqivo
 * 
 * @param string $path
 * @param string $arq
 * @return string
 */
function formataArquivoURL($path, $arq) {
    return str_replace(URL_UPLOAD . $path . "/", "", $arq);
}

function formataArquivoURLS3($path, $arq) {
    if (strpos($arq, "?")) {
        $arr = explode("?", $arq);
    } else {
        $arr[0] = $arq;
    }
    return str_replace(URL_IMAGENS . $path . "/", "", $arr[0]);
}

function formatarImagemS3($tipo, $arquivo) {
    require_once(ROOT_SYS_INC . "aws/AwsS3.php");
    $s3 = new AwsS3();
    $ret_get = $s3->Buscar($tipo . '/' . formataArquivoURLS3($tipo, $arquivo), 'LastModified');
    return $arquivo . '?' . formatarLastModified($ret_get["LastModified"]);
}

/**
 * Exclui o arquivo do servidor
 * 
 * @param String $arq
 */
function deleteImg($arq) {
    if (file_exists($arq))
        unlink($arq);
}

/**
 * Verifica se o remetente existe, senão preenche com o usuário do sistema
 *
 * @param Usuario $remetente
 * @return Usuario
 */
function verificaRemetente($remetente) {
    if (is_null($remetente->getUsu_int_codigo())) {
        $remetente = new Usuario();
        $remetente->setUsu_var_nome(SYS_NOME);
        $remetente->setUsu_var_email(SYS_EMAIL);
    }
    return $remetente;
}

/**
 * Verifica se o parametro é um possível identificador
 * 
 * @param string $str
 * @return boolean
 */
function verificaParametroIdentificador($str) {
    $return = false;
    if (is_numeric($str)) {
        $return = true;
    } else {
        $arr = explode(";", $str);
        if (count($arr)) {
            $return = true;
        }
    }
    return $return;
}

/**
 * Gerar Sql Case de acordo com um array
 *
 * @param String $campo
 * @param Array $array
 * @param Boolean $somenteFormat Default: true
 * @return String
 */
function gerarCase($campo, $array, $somenteFormat = true, $renomear = true) {
    $return = ($somenteFormat) ? "CASE " . $campo : $campo . ",CASE " . $campo;
    foreach ($array as $key => $value) {
        $return .= " WHEN '$key' THEN '$value'";
    }
    $return .= " WHEN '' THEN 'Não Informado'";
    $return .= " WHEN NULL THEN 'Não Informado'";
    $arr = explode(".", $campo);
    if ($renomear) {
        $rename = (count($arr) > 1) ? $arr[1] : $campo;
        $return .= ( $somenteFormat) ? " ELSE NULL END as " . $rename : " ELSE NULL END as " . $rename . "_format";
    } else {
        $return .= ( $somenteFormat) ? " ELSE NULL END " : " ELSE NULL END ";
    }

    return $return;
}

/**
 * Gerar Sql Date_format
 *
 * @param String $campo Ex: usu_dti_criacao
 * @param Boolean $somenteFormat Default: true
 * @param String $format Deafult: '%d/%m/%Y %H:%i'
 * @return string
 */
function gerarDate_format($campo, $somenteFormat = true, $format = '%d/%m/%Y %H:%i') {
    if ($somenteFormat)
        $return = "DATE_FORMAT(" . $campo . ", '" . $format . "') as " . $campo;
    else
        $return = $campo . ",DATE_FORMAT(" . $campo . ", '" . $format . "') as " . $campo . "_format";

    return $return;
}

/**
 * Gerar Sql de Concat para formatar do tipo Money
 *
 * @param String $campo EX: pro_dec_valor
 * @param Boolean $somenteFormat Default: true
 * @return string
 */
function gerarConcatMoney($campo, $somenteFormat = true) {
    if ($somenteFormat)
        $return = "CONCAT('R$ ',REPLACE(" . $campo . ",'.',',')) as " . $campo;
    else
        $return = $campo . ",CONCAT('R$ ',REPLACE(" . $campo . ",'.',',')) as " . $campo . "_format";

    return $return;
}

/**
 * Gerar Sql de Concat para formatar do tipo Percentual
 *
 * @param String $campo EX: pro_dec_valor
 * @param Boolean $somenteFormat Default: true
 * @return string
 */
function gerarConcatPercentual($campo, $somenteFormat = true) {
    if ($somenteFormat)
        $return = "CONCAT(REPLACE(REPLACE(" . $campo . ",'.',','),',00',''), '%') as " . $campo;
    else
        $return = $campo . ",CONCAT(REPLACE(REPLACE(" . $campo . ",'.',','),',00',''), '%') as " . $campo . "_format";

    return $return;
}

/**
 * Gerar Sql de Concat para formatar
 *
 * @param String $campo EX: pro_dec_valor
 * @param String $inicio
 * @param String $fim
 * @param Boolean $somenteFormat Default: true
 * @return string
 */
function gerarConcat($campo, $inicio = '', $fim = '', $somenteFormat = true) {
    if ($somenteFormat)
        $return = "CONCAT('" . $inicio . "'," . $campo . ",'" . $fim . "') as " . $campo;
    else
        $return = $campo . ",CONCAT('" . $inicio . "'," . $campo . ",'" . $fim . "') as " . $campo . "_format";

    return $return;
}

/**
 * Gerar Sql de Replace para formatar
 *
 * @param String $campo EX: pro_dec_valor
 * @param String $procura
 * @param String $substitui
 * @param Boolean $somenteFormat Default: true
 * @return string
 */
function gerarReplace($campo, $procura = '', $substitui = '', $somenteFormat = true) {
    if ($somenteFormat)
        $return = "REPLACE(" . $campo . ",'" . $procura . "','" . $substitui . "') as " . $campo;
    else
        $return = $campo . ",REPLACE(" . $campo . ",'" . $procura . "','" . $substitui . "') as " . $campo . "_format";

    return $return;
}

/**
 * Remove um diretório com todos os arquivos dentro
 *
 * @param String $dir
 */
function remover_pasta($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                if (filetype($dir . "/" . $object) == "dir")
                    remover_pasta($dir . "/" . $object);
                else
                    unlink($dir . "/" . $object);
            }
        }
        reset($objects);
        rmdir($dir);
    }
}

/**
 * Dar permissao no diretório para todos os usuários no FTP
 *
 * @param String $dir
 */
function permissao($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                if (filetype($dir . "/" . $object) == "dir")
                    permissao($dir . "/" . $object);
                else
                    chmod($dir . "/" . $object, 0777);
            }
        }
        reset($objects);
        chmod($dir, 0777);
    }
}

/**
 * Formata uma sring de CPF para o formato 000.000.000-00
 *
 * @param String $str
 * @return String
 */
function formatarCpf($str) {
    if (strlen($str) == 11) {
        $um = substr($str, 0, 3);
        $dois = substr($str, 3, 3);
        $tres = substr($str, 6, 3);
        $quatro = substr($str, 9, 2);
        return "$um.$dois.$tres-$quatro";
    } else {
        return null;
    }
}

/**
 * Formata uma string de CEP para o formato 00.000-00
 *
 * @param String $str
 * @return String
 */
function formatarCep($str, $erro = null) {
    if (strlen($str) == 8) {
        $um = substr($str, 0, 2);
        $dois = substr($str, 2, 3);
        $tres = substr($str, 5, 3);
        return "$um.$dois-$tres";
    } else {
        return $erro;
    }
}

/**
 * Retorna um código HTML com os botões equivalentes aos parametros passado:
 * I -> Inserir e Cancelar
 * P -> Inserir, Cancelar, Salvar e Novo e Salvar e Copiar
 * N -> Inserir, Cancelar e Inserir e Novo
 * A -> Alterar e Cancelar
 * E -> Editar e Cancelar
 * S -> Salvar
 * G -> Gerar
 * Q -> Pesquisar
 * C -> Confirmar
 * W -> Alterar e Ver Todos
 * T -> Ver Todos
 * Default -> Inserir e Cancelar
 * 
 * @param String $tipo Por padrão o tipo é "I"
 * @param String $class Por padrão a class é "buttom"
 * @return string
 */
function carregarBotoes($tipo = "I", $classPadrao = "", $rel = false, $styleDiv = '', $tamanho = 'sm') {
    $arrClass = array(
        "btn_next" => "success",
        "btn_confirmar" => "success",
        "btn_iniciar" => "success",
        "btn_gerar" => "success",
        "btn_logar" => "pink",
        "btn_foto" => "pink",
        "btn_reprovar" => "danger",
        "btn_cancel" => "danger",
        "btn_cancelar" => "danger",
        "btn_cancelar_liberacao" => "danger",
        "btn_insert" => "success",
        "btn_salvar" => "success",
        "btn_alterar" => "warning",
        "btn_alterar2" => "danger",
        "btn_todos" => "success",
        "btn_nao" => "danger",
        "btn_sim" => "success",
        "btn_finalizar" => "purple",
        "btn_moderar" => "success",
        "btn_voltar" => "info",
        "btn_excluir" => "danger",
        "btn_grupos" => "info",
        "btn_insert_novo" => "info",
        "btn_principal" => "success",
        "btn_inserir_novo" => "success",
        "btn_insert_copia" => "primary",
        "btn_enviar" => "purple",
        "btn_responder" => "warning",
        "btn_upload" => "success",
        "btn_liberar" => "success",
        "btn_imprimir" => "success",
        "btn_avaliar" => "warning",
        "btn_ver" => "purple",
        "btn_anular" => "purple",
        "btn_modulos" => "purple",
        "btn_recursos" => "purple",
        "btn_usuarios" => "purple",
        "btn_testar" => "purple",
        "btn_corrigir" => "warning",
        "btn_enviarsenha" => "purple",
        "btn_adicionar" => "primary",
        "btn_download" => "primary",
        "btn_corrigir_obj" => "warning",
        "btn_corrigir_sub" => "purple",
        "btn_prova" => "purple",
        "btn_historico" => "grey",
        "btn_area" => "warning",
        "btn_participante" => "grey",
        "btn_rodada" => "pink",
        "btn_aceitar" => "primary",
        "btn_rejeitar" => "warning",
        "btn_fechar" => "grey",
        "btn_avancar_fase" => "success",
        "btn_voltar_fase" => "danger",
        "btn_jogar" => "success",
        "btn_duplicar" => "purple",
        "btn_selecao" => "info",
        "btn_sugestao" => "primary",
        "btn_cartoes" => "purple",
        "btn_medicamentos" => "purple",
        "btn_precos" => "purple"
    );
    $arrIco = array(
        "btn_next" => "step-forward",
        "btn_confirmar" => "check",
        "btn_iniciar" => "play",
        "btn_gerar" => "cog",
        "btn_logar" => "magic",
        "btn_foto" => "camera-retro",
        "btn_reprovar" => "thumbs-down",
        "btn_cancel" => "times",
        "btn_cancelar" => "ban",
        "btn_cancelar_liberacao" => "lock",
        "btn_anular" => "ban",
        "btn_insert" => "floppy-o",
        "btn_salvar" => "floppy-o",
        "btn_alterar" => "floppy-o",
        "btn_alterar2" => "pencil-square-o",
        "btn_todos" => "eye",
        "btn_nao" => "times",
        "btn_sim" => "check",
        "btn_liberar" => "unlock",
        "btn_finalizar" => "flag",
        "btn_moderar" => "pencil-square-o",
        "btn_voltar" => "undo",
        "btn_excluir" => "trash-o",
        "btn_grupos" => "users",
        "btn_insert_novo" => "floppy-o",
        "btn_principal" => "check",
        "btn_inserir_novo" => "plus",
        "btn_insert_copia" => "floppy-o",
        "btn_enviar" => "paper-plane",
        "btn_responder" => "mail-reply",
        "btn_upload" => "floppy-o",
        "btn_imprimir" => "print",
        "btn_avaliar" => "pencil-square",
        "btn_ver" => "eye",
        "btn_modulos" => "bars",
        "btn_recursos" => "object-group",
        "btn_usuarios" => "users",
        "btn_testar" => "cogs",
        "btn_corrigir" => "pencil-square",
        "btn_enviarsenha" => "key",
        "btn_adicionar" => "plus",
        "btn_download" => "download",
        "btn_corrigir_obj" => "check-square-o",
        "btn_corrigir_sub" => "pencil-square-o",
        "btn_prova" => "file-text-o",
        "btn_historico" => "clock-o",
        "btn_area" => "object-group",
        "btn_participante" => "users",
        "btn_rodada" => "sitemap",
        "btn_aceitar" => "check",
        "btn_rejeitar" => "ban",
        "btn_fechar" => "times",
        "btn_avancar_fase" => "step-forward",
        "btn_voltar_fase" => "step-backward",
        "btn_jogar" => "sign-in",
        "btn_duplicar" => "files-o",
        "btn_selecao" => "hand-pointer-o",
        "btn_sugestao" => "tags",
        "btn_cartoes" => "id-badge",
        "btn_medicamentos" => "medkit",
        "btn_precos" => "usd"
    );
    if (is_array($tipo)) {
        $param = $tipo;
    } else {
        switch ($tipo) {
            case "I":
                $param = array("btn_insert" => "Salvar", "btn_cancel" => "Cancelar");
                break;
            case "P":
                $param = array("btn_insert" => "Salvar", "btn_cancel" => "Cancelar", "btn_insert_novo" => "Salvar e Novo", "btn_insert_copia" => "Salvar e Copiar");
                break;
            case "N":
                $param = array("btn_insert" => "Salvar", "btn_cancel" => "Cancelar", "btn_insert_novo" => "Salvar e Novo");
                break;
            case "E":
                $param = array("btn_salvar" => "Salvar", "btn_cancel" => "Cancelar");
                break;
            case "SV":
                $param = array("btn_salvar" => "Salvar", "btn_voltar" => "Voltar");
                break;
            case "A":
                $param = array("btn_salvar" => "Salvar", "btn_cancel" => "Cancelar", "btn_voltar" => "Voltar");
                break;
            case "S":
                $param = array("btn_salvar" => "Salvar");
                break;
            case "SF":
                $param = array("btn_salvar" => "Salvar", "btn_cancel" => "Fechar");
                break;
            case "G":
                $param = array("btn_gerar" => "Gerar");
                break;
            case "GC":
                $param = array("btn_gerar" => "Gerar", "btn_cancel" => "Cancelar");
                break;
            case "GV":
                $param = array("btn_gerar" => "Gerar", "btn_voltar" => "Voltar");
                break;
            case "IN":
                $param = array("btn_iniciar" => "Iniciar", "btn_voltar" => "Voltar");
                break;
            case "FI":
                $param = array("btn_finalizar" => "Finalizar", "btn_voltar" => "Voltar");
                break;
            case "F":
                $param = array("btn_finalizar" => "Finalizar");
                break;
            case "FE":
                $param = array("btn_fechar" => "Fechar");
                break;
            case "Q":
                $param = array("btn_pesquisar" => "Pesquisar");
                break;
            case "C":
                $param = array("btn_confirmar" => "Confirmar");
                break;
            case "CC":
                $param = array("btn_confirmar" => "Confirmar", "btn_cancel" => "Cancelar");
                break;
            case "CA":
                $param = array("btn_cancel" => "Cancelar");
                break;
            case "W":
                $param = array("btn_alterar" => "Alterar", "btn_todos" => "Ver Todos", "btn_voltar" => "Voltar");
                break;
            case "T":
                $param = array("btn_todos" => "Ver Todos");
                break;
            case "ATV":
                $param = array("btn_alterar" => "Alterar", "btn_todos" => "Ver Todos", "btn_voltar" => "Voltar");
                break;
            case "ATE":
                $param = array("btn_alterar" => "Alterar", "btn_todos" => "Ver Todos", "btn_excluir" => "Excluir");
                break;
            case "ATEV":
                $param = array("btn_alterar" => "Alterar", "btn_todos" => "Ver Todos", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "ATEVL":
                $param = array("btn_logar" => "Representar", "btn_alterar" => "Alterar", "btn_todos" => "Ver Todos", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "ATEVLS":
                $param = array("btn_logar" => "Representar", "btn_alterar" => "Alterar", "btn_enviarsenha" => "Enviar Senha", "btn_todos" => "Ver Todos", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "ATEVLSH":
                $param = array("btn_logar" => "Representar", "btn_alterar" => "Alterar", "btn_enviarsenha" => "Enviar Senha", "btn_historico" => "Histórico", "btn_todos" => "Ver Todos", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "AEV":
                $param = array("btn_alterar" => "Alterar", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "AV":
                $param = array("btn_alterar" => "Alterar", "btn_voltar" => "Voltar");
                break;
            case "AE":
                $param = array("btn_alterar" => "Alterar", "btn_excluir" => "Excluir");
                break;
            case "AEP":
                $param = array("btn_alterar" => "Alterar", "btn_excluir" => "Excluir", "btn_principal" => "Tornar Principal");
                break;
            case "TV":
                $param = array("btn_todos" => "Ver Todos", "btn_voltar" => "Voltar");
                break;
            case "TEV":
                $param = array("btn_todos" => "Ver Todos", "btn_excluir" => "Excluir", "btn_voltar" => "Voltar");
                break;
            case "EV":
                $param = array("btn_enviar" => "Enviar", "btn_voltar" => "Voltar");
                break;
            case "EC":
                $param = array("btn_enviar" => "Enviar", "btn_cancel" => "Cancelar");
                break;
            case "SN":
                $param = array("btn_sim" => "Sim", "btn_nao" => "Não");
                break;
            case "V":
                $param = array("btn_voltar" => "Voltar");
                break;
            case "X":
                $param = array("btn_next" => "Avançar", "btn_voltar" => "Voltar");
                break;
            case "RV":
                $param = array("btn_responder" => "Responder", "btn_voltar" => "Voltar");
                break;
            case "NOVO":
                $param = array("btn_novo" => "Novo");
                break;
            case "IN":
                $param = array("btn_inserir_novo" => "Inserir Novo");
                break;
            case "INV":
                $param = array("btn_inserir_novo" => "Inserir Novo", "btn_voltar" => "Voltar");
                break;
            case "IR":
                $param = array("btn_reprovar" => "Reprovar", "btn_insert" => "Salvar", "btn_cancel" => "Cancelar");
                break;
            case "RC":
                $param = array("btn_reprovar" => "Reprovar", "btn_cancel" => "Cancelar");
                break;
            case "U":
                $param = array("btn_upload" => "Enviar", "btn_cancel" => "Cancelar");
                break;
            case "R":
                $param = array("btn_imprimir" => "Imprimir", "btn_cancel" => "Cancelar");
                break;
            case "AD":
                $param = array("btn_adicionar" => "Adicionar");
                break;
            default:
                $param = array("btn_salvar" => "Salvar", "btn_cancel" => "Cancelar");
                break;
        }
    }
    $html = '';
    $html .= '<div class="form-actions center divBotoes" style="' . $styleDiv . '">';
    foreach ($param as $key => $value) {
        if (array_key_exists($key, $arrClass))
            $class = $arrClass[$key] . ' ' . $classPadrao;
        else
            $class = $classPadrao;
        if (array_key_exists($key, $arrIco))
            $ico = $arrIco[$key];
        $html .= '<button type="button" rel="' . $rel . '" id="' . $key . '" class="' . $key . ' btn btn-' . $tamanho . ' btn-' . $class . '"><i class="ace-icon fa fa-' . $ico . ' bigger-110"></i>' . $value . '</button> ';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Retorna um código HTML com scripts para os formulários
 * @param string $javascript
 * @return string
 */
function carregarScriptForm($javascript) {
    $script = '';
    $script .= '<script>';
    $script .= 'jQuery(document).ready(function () {';
    $script .= $javascript;
    $script .= '});';
    $script .= '</script>';
    return $script;
}

/**
 * Retorna um código HTML com scripts do botão voltar
 * @return string
 */
function carregarScriptFormVoltar() {
    $script = '';
    $script .= '<script>';
    $script .= 'jQuery(document).ready(function () {';
    $script .= '    jQuery("#btn_voltar").click(function(){ ';
    $script .= '        jQuery.gDisplay.loadStart("HTML");';
    $script .= '	window.history.back();';
    $script .= '    });';
    $script .= '});';
    $script .= '</script>';
    return $script;
}

/**
 * Verifica se a string passada está nulla ou vazia 
 * 
 * @param String $dado
 * @return bool
 */
function seNuloOuVazio($dado) {
    if (is_object($dado)) {
        return false;
    }
    return ((is_null($dado)) || (trim($dado) == ""));
}

/**
 * Valida se o valor passado é nulo ou vazio ou zero
 * 
 * @param string $dado
 * @return boolean
 */
function seNuloOuVazioOuZero($dado) {
    if ((is_null($dado)) || (trim($dado) == "") || (trim($dado) == "0"))
        return true;
    else
        return false;
}

/**
 * Valida se o valor passado é nulo ou vazio ou zero ou menos 1
 * 
 * @param string $dado
 * @return boolean
 */
function seNuloOuVazioOuZeroOuMenosUm($dado) {
    if ((is_null($dado)) || (trim($dado) == "") || (trim($dado) == "0") || (trim($dado) == "-1"))
        return true;
    else
        return false;
}

/**
 * Valida se o valor passado é nulo ou vazio ou menos 1
 * 
 * @param string $dado
 * @return boolean
 */
function seNuloOuVazioOuMenosUm($dado) {
    if ((is_null($dado)) || (trim($dado) == "") || (trim($dado) == "-1"))
        return true;
    else
        return false;
}

/**
 * Valida se a data passada é vazia
 * 
 * @param string $dado
 * @return boolean
 */
function seDataVazia($dado) {
    if ((is_null($dado)) || (trim($dado) == "") || ($dado == '0000-00-00') || ($dado == '0000-00-00 00:00:00') || ($dado == '0000-00-00 00:00') || ($dado == '00/00/0000') || ($dado == '00/00/0000 00:00:00') || ($dado == '00/00/0000 00:00'))
        return true;
    else
        return false;
}

/**
 * Verifica se a string passada está vazia e retorna null, 
 * senão verifica se existe objeto para executar, 
 * senão retorna a própria string
 * 
 * @param String $dado
 * @param Objeto $execute
 * @return string
 */
function seVazioRetorneNulo($dado, $execute = null) {
    $return = $dado;
    if (trim($dado) == "")
        $return = null;
    elseif ($execute != null) {
        $return = eval($execute . ';');
    }

    return $return;
}

/**
 * Verifica se a string passada está vazia ou é string NULL e retorna null, 
 * 
 * @param String $dado
 * @return string
 */
function seVazioOuTextoNULLRetorneNulo($dado) {
    $return = $dado;
    if (trim($dado) == "" || strtoupper(trim($dado)) == "NULL")
        $return = null;

    return $return;
}

/**
 * Verifica se a string passada está vazia ou é string NULL e retorna null, 
 * 
 * @param String $dado
 * @return string
 */
function seVazioOuTextoNULLRetorneVazio($dado) {
    $return = $dado;
    if (trim($dado) == "" || strtoupper(trim($dado)) == "NULL")
        $return = "";

    return $return;
}

/**
 * Verifica se a string passada está vazia e retorna zero, 
 * senão retorna a própria string
 * 
 * @param String $dado
 * @return string
 */
function seVazioRetorneZero($dado) {
    $return = $dado;
    if (strlen(trim($dado)) == 0)
        $return = 0;

    return $return;
}

/**
 * Verifica se a string passada está nulla ou vazia e retorna zero, 
 * senão retorna a própria string
 * 
 * @param String $dado
 * @return string
 */
function seNuloOuVazioRetorneZero($dado) {
    if ((is_null($dado)) || (trim($dado) == ""))
        $dado = 0;

    return $dado;
}

/**
 * Verifica se a string passada está vazia e retorna null, 
 * se a string for '-1' também retorna null, 
 * senão retorna a própria string
 * 
 * @param String $dado
 * @return string
 */
function seVazioOuMenosUmRetorneNulo($dado) {
    $return = $dado;
    if (strlen(trim($dado)) == 0)
        $return = null;
    if ($dado == "-1")
        $return = null;

    return $return;
}

/**
 * Verifica se a string passada esta vazia e retorna "-",
 * senão retorna a própria string
 * 
 * @param String $dado
 * @param String $preencher Default FALSE
 * @return string
 */
function formataDadoVazio($dado, $preencher = false, $center = false) {
    $return = ($preencher) ? $preencher : $dado;
    if (seNuloOuVazio($dado) || $dado === '01/01/1900' || $dado === '00/00/0000' || $dado === '00/00/0000 00:00' || $dado === '00:00' || $dado === '00:00:00')
        $return = $center ? "<center>-</center>" : "-";
    return $return;
}

/**
 * Verifica se a string passada esta vazia e a variável $preencher,
 * senão retorna a própria string
 * 
 * @param string $dado
 * @param string $preencher
 * @return string
 */
function formataNvl($dado, $preencher) {
    $return = $dado;
    if (seNuloOuVazio($dado))
        $return = $preencher;
    return $return;
}

/**
 * Verifica se a string passada esta vazia ou é menos um e a variável $preencher,
 * senão retorna a própria string
 * 
 * @param string $dado
 * @param string $preencher
 * @return string
 */
function formataNvlOuMenosUm($dado, $preencher) {
    $return = $dado;
    if (seNuloOuVazioOuMenosUm($dado))
        $return = $preencher;
    return $return;
}

/**
 * Verifica se a string passada esta vazia e a variável $seVazio,
 * senão retorna a string $senaoVazio
 * 
 * @param string $dado
 * @param string $seVazio
 * @param string $senaoVazio 
 * @return string
 */
function formataNvl2($dado, $seVazio, $senaoVazio) {
    if (seNuloOuVazio($dado))
        $return = $seVazio;
    else
        $return = $senaoVazio;
    return $return;
}

/**
 * Verifica se a chave passada contém no cookie,
 * senão retorna null ou o valor passado no parametro $seVazio
 * 
 * @param String $dado
 * @param String $seVazio Default FALSE
 * @return string
 */
function buscarCookie($key, $seVazio = false) {
    $return = ($seVazio) ? $seVazio : null;
    if (isset($_COOKIE[$key]))
        $return = $_COOKIE[$key];
    return $return;
}

/**
 * retorna somente a data de uma data com hora
 * 
 * @param string $data
 * @return string
 */
function somenteData($data) {
    $return = $data;
    if (trim($data) == "") {
        $return = "-";
    } else {
        $arr = explode(" ", $data);
        if (count($arr) >= 2) {
            $return = $arr[0];
        } else {
            $return = "-";
        }
    }
    return $return;
}

/**
 * retorna somente a hora de uma data com hora
 * 
 * @param string $data
 * @return string
 */
function somenteHora($data) {
    $return = $data;
    if (trim($data) == "") {
        $return = "-";
    } else {
        $arr = explode(" ", $data);
        if (count($arr) == 2) {
            $return = $arr[1];
        } else {
            $return = "-";
        }
    }
    return $return;
}

/**
 * retorna somente a data sem o ano e com hora
 * 
 * @param string $data
 * @return string
 */
function dataSemAno($data) {
    $return = $data;
    if (trim($data) == "") {
        $return = "-";
    } else {
        $arr = explode(" ", $data);
        if (count($arr) == 2) {
            $return = substr($arr[0], 0, 5) . ' às ' . $arr[1];
        } else {
            $return = "-";
        }
    }
    return $return;
}

/**
 * Retorna qual o tipo de browser o usuário está utilizando, se é Desktop ou Mobile
 * 
 * @return string
 */
function verificaTipoBrowser() {
    $iphone = strpos($_SERVER ['HTTP_USER_AGENT'], "iPhone");
    $ipad = strpos($_SERVER['HTTP_USER_AGENT'], "iPad");
    $android = strpos($_SERVER['HTTP_USER_AGENT'], "Android");
    $palmpre = strpos($_SERVER ['HTTP_USER_AGENT'], "webOS");
    $berry = strpos($_SERVER['HTTP_USER_AGENT'], "BlackBerry");
    $ipod = strpos($_SERVER['HTTP_USER_AGENT'], "iPod");
    $symbian = strpos($_SERVER['HTTP_USER_AGENT'], "Symbian");
    if ($iphone || $ipad || $android || $palmpre || $ipod || $berry || $symbian == true)
        return 'M';
    else
        return 'D';
}

/**
 * Gera html para cabeçalho
 * 
 * @param array 'tipo' => Tipo de cabeçalho {'box', 'full'}
 *              'titulo' => Título do formulário Default: ''
 *              'id' => Id da div principal Default: 'formulario'
 *              'col' => Tamanho da coluna principal Default: 4
 *              'style' => Estilos de css para a caixa do formulário Default: 'display:none;'
 *              'fa' => Ícone FA que irá aparecer no título Default: 'pencil-square-o'
 * @return string
 */
function gerarCabecalho($param) {
    $tipo = 'box';
    $titulo = '';
    $id = 'formulario';
    $col = 4;
    $classFull = 'col-xs-12';
    $style = '';
    $width = '100%';
    $fa = 'pencil-square-o';
    $tituloBotaoNovo = 'Inserir';
    $tituloBotaoExcel = 'Exportar Excel';
    $tituloBotaoOrdenar = 'Ordenar';
    $tituloBotaoPdf = 'Exportar PDF';
    $iconeBotaoNovo = 'plus';
    $iconeBotaoExcel = 'file-excel-o';
    $iconeBotaoOrdenar = 'sort';
    $iconeBotaoPdf = 'file-pdf-o';

    $tituloBotaoLoteManut = 'Manutenção em Lote';
    $tituloBotaoLoteIns = 'Inserir em Lote';
    $tituloBotaoLoteDel = 'Excluir em Lote';
    $tituloBotaoLoteConf = 'Confirmar em Lote';
    $tituloBotaoLoteTodos = 'Selecionar Todos';
    $iconeBotaoLoteManut = 'check-square-o';
    $iconeBotaoLoteIns = 'plus-square';
    $iconeBotaoLoteDel = 'minus-square';
    $iconeBotaoLoteConf = 'check-square-o';
    $iconeBotaoLoteTodos = 'check-square-o';

    $botaoNovoPermissao = '';
    $botaoExcelPermissao = '';
    $botaoPdfPermissao = '';
    $botaoLoteManutPermissao = '';
    $botaoLoteInsPermissao = '';
    $botaoLoteDelPermissao = '';
    $botaoLoteConfPermissao = '';
    $botaoLoteTodosPermissao = '';

    $export = true;
    $botaoNovo = true;
    $botaoExcel = false;
    $botaoOrdenar = false;
    $botaoPdf = false;
    $botaoLoteManut = false;
    $botaoLoteIns = false;
    $botaoLoteDel = false;
    $botaoLoteConf = false;
    $botaoLoteTodos = false;
    $botaoAtualizar = false;
    $filtro = false;
    $visao = false;
    extract($param);
//$secundaria = ((12 - $col) / 2);
    $html = '';
    if ($tipo == 'box') {
        $html .= '<div class="col-xs-12" id="' . $id . '" style="' . $style . '">';
        $html .= '<div class="row">';
        switch ($col) {
            case 12:
                $html .= '<div class="col-lg-12 col-md-12 col-12 col-sm-12">';
                break;
            case 10:
                $html .= '<div class="col-lg-1 col-md-0 col-sm-0 col-xs-0"></div>';
                $html .= '<div class="col-lg-10 col-md-12 col-sm-12 col-12">';
                break;
            case 8:
                $html .= '<div class="col-lg-2 col-md-1 col-sm-0 col-xs-0"></div>';
                $html .= '<div class="col-lg-8 col-md-10 col-sm-12 col-12">';
                break;
            case 6:
                $html .= '<div class="col-lg-3 col-md-2 col-sm-1 col-xs-0"></div>';
                $html .= '<div class="col-lg-6 col-md-8 col-sm-10 col-12">';
                break;
            case 4:
                $html .= '<div class="col-lg-4 col-md-3 col-sm-2 col-xs-1"></div>';
                $html .= '<div class="col-lg-4 col-md-6 col-sm-8 col-xs-10">';
                break;
            case 2:
                $html .= '<div class="col-lg-5 col-md-4 col-sm-3 col-xs-2"></div>';
                $html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-8">';
                break;
        }
        $html .= '<div class="widget-box">';
        if (!is_null($titulo)) {
            $html .= '<div class="widget-header widget-header-flat">';
            $html .= '<h4 class="widget-title"><i class="ace-icon fa fa-' . $fa . '"></i>' . $titulo . '</h4>';
            $html .= '</div>';
        }
        $html .= '<div class="widget-body">';
        $html .= '<div class="widget-main no-padding">';
    } elseif ($tipo == 'full') {
        $html .= '<div class="' . $classFull . '" id="' . $id . '" style="' . $style . '">';
//if ($botaoNovo || $filtro || $export) {
        if ($filtro || $export) {
            $html .= '<div class="clearfix headList">';
            $html .= '<div class="formFiltros">';
//            if ($botaoNovo) {
//                $html .= '<button id="btn_novo" class="btn btn-sm btn-success"><i class="ace-icon fa fa-' . $iconeBotaoNovo . ' align-top bigger-125"></i>' . $tituloBotaoNovo . '</button>';
//            }
            if ($filtro) {
                $html .= $filtro;
            }
            $html .= '</div>';
            $html .= '<div class="formVisao">';
            if ($visao) {
                $html .= $visao;
            }
            $html .= '</div>';
            if ($export) {
                $html .= '<div class="pull-right tableTools-container"></div>';
            }
            $html .= '</div>';
        }
        $btnNovo = '';
        if (($botaoNovo) && ($botaoNovoPermissao == '' || GSecurity::verificarPermissao($botaoNovoPermissao, false))) {
            $btnNovo = '<button id="btn_novo" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoNovo . '" title="' . $tituloBotaoNovo . '"><i class="ace-icon fa fa-' . $iconeBotaoNovo . ' align-top bigger-125"></i> ' . $tituloBotaoNovo . '</button> ';
        }
        $btnExcel = '';
        if (($botaoExcel) && ($botaoExcelPermissao == '' || GSecurity::verificarPermissao($botaoExcelPermissao, false))) {
            $btnExcel = '<button id="btn_excel" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoExcel . '" title="' . $tituloBotaoExcel . '"><i class="ace-icon fa fa-' . $iconeBotaoExcel . ' align-top bigger-125"></i> ' . $tituloBotaoExcel . '</button> ';
        }
        $btnOrdenar = '';
        if ($botaoOrdenar) {
            $btnOrdenar = '<button id="btn_ordenar" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoOrdenar . '" title="' . $tituloBotaoOrdenar . '"><i class="ace-icon fa fa-' . $iconeBotaoOrdenar . ' align-top bigger-125"></i> ' . $tituloBotaoOrdenar . '</button> ';
        }
        $btnPdf = '';
        if (($botaoPdf) && ($botaoPdfPermissao == '' || GSecurity::verificarPermissao($botaoPdfPermissao, false))) {
            $btnPdf = '<button id="btn_pdf" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoPdf . '" title="' . $tituloBotaoPdf . '"><i class="ace-icon fa fa-' . $iconeBotaoPdf . ' align-top bigger-125"></i> ' . $tituloBotaoPdf . '</button> ';
        }
        $btnLote = '';
        if (($botaoLoteManut) && ($botaoLoteManutPermissao == '' || GSecurity::verificarPermissao($botaoLoteManutPermissao, false))) {
            $btnLote .= '<button id="btn_lote_manut" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoLoteManut . '" title="' . $tituloBotaoLoteManut . '"><i class="ace-icon fa fa-' . $iconeBotaoLoteManut . ' align-top bigger-125"></i> ' . $tituloBotaoLoteManut . '</button> ';
        }
        if (($botaoLoteIns) && ($botaoLoteInsPermissao == '' || GSecurity::verificarPermissao($botaoLoteInsPermissao, false))) {
            $btnLote .= '<button id="btn_lote_ins" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoLoteIns . '" title="' . $tituloBotaoLoteIns . '"><i class="ace-icon fa fa-' . $iconeBotaoLoteIns . ' align-top bigger-125"></i> ' . $tituloBotaoLoteIns . '</button> ';
        }
        if (($botaoLoteDel) && ($botaoLoteDelPermissao == '' || GSecurity::verificarPermissao($botaoLoteDelPermissao, false))) {
            $btnLote .= '<button id="btn_lote_del" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoLoteDel . '" title="' . $tituloBotaoLoteDel . '"><i class="ace-icon fa fa-' . $iconeBotaoLoteDel . ' align-top bigger-125"></i> ' . $tituloBotaoLoteDel . '</button> ';
        }
        if (($botaoLoteConf) && ($botaoLoteConfPermissao == '' || GSecurity::verificarPermissao($botaoLoteConfPermissao, false))) {
            $btnLote .= '<button id="btn_lote_conf" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoLoteConf . '" title="' . $tituloBotaoLoteConf . '"><i class="ace-icon fa fa-' . $iconeBotaoLoteConf . ' align-top bigger-125"></i> ' . $tituloBotaoLoteConf . '</button> ';
        }
        if (($botaoLoteTodos) && ($botaoLoteTodosPermissao == '' || GSecurity::verificarPermissao($botaoLoteTodosPermissao, false))) {
            $btnLote .= '<button id="btn_sel_todos" class="btn btn-sm botaoCabecalhoLeft btn-yellow" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoLoteTodos . '" title="' . $tituloBotaoLoteTodos . '"><i class="ace-icon fa fa-' . $iconeBotaoLoteTodos . ' align-top bigger-125"></i> ' . $tituloBotaoLoteTodos . '</button> ';
        }
        $btnAtualizar = '';
        if ($botaoAtualizar) {
            $btnAtualizar = '<button id="btn_atualizar" class="btn btn-sm btn-purple botaoCabecalho" data-toggle="tooltip" data-placement="top" alt="Atualizar" title="Atualizar"><i class="ace-icon fa fa-refresh align-top bigger-125"></i> Atualizar</button> ';
        }
        $html .= '<div class="table-header">' . $btnNovo . $btnExcel . $btnPdf . $btnOrdenar . $btnLote . '<span class="tituloCaixaItens">' . $titulo . '</span>' . $btnAtualizar . '</div>';
    } elseif ($tipo == 'frame') {
        $html .= '<div class="row">';
        $html .= '<div class="col-xs-12" id="' . $id . '" style="' . $style . '">';
        if ($botaoNovo || $botaoExcel || $filtro || $export) {
            $html .= '<div class="clearfix headList">';
            $html .= '<div class="formFiltros">';
            if ($botaoNovo) {
                $html .= '<button id="btn_novo" class="btn btn-sm btn-success" data-toggle="tooltip" data-placement="bottom" alt="' . $tituloBotaoNovo . '" title="' . $tituloBotaoNovo . '"><i class="ace-icon fa fa-' . $iconeBotaoNovo . ' align-top bigger-125"></i>' . $tituloBotaoNovo . '</button>';
            }
            if ($botaoExcel) {
                $html .= '<button id="btn_excel" class="btn btn-sm btn-success" data-toggle="tooltip" data-placement="top" alt="' . $tituloBotaoExcel . '" title="' . $tituloBotaoExcel . '"><i class="ace-icon fa fa-' . $iconeBotaoExcel . ' align-top bigger-125"></i>' . $tituloBotaoExcel . '</button>';
            }
            if ($filtro) {
                $html .= $filtro;
            }
            $html .= '</div>';
            if ($export) {
                $html .= '<div class="pull-right tableTools-container"></div>';
            }
            $html .= '</div>';
        }
        $html .= '<div class="table-header">' . $titulo . '</div>';
    } elseif ($tipo == 'fixo') {
        $html .= '<div class="col-12" id="' . $id . '" style="' . $style . '">';
        $html .= '<div class="row">';
        $html .= '<div style="width: ' . $width . '; margin:auto;">';
        $html .= '<div class="widget-box">';
        if (!is_null($titulo)) {
            $html .= '<div class="widget-header widget-header-flat">';
            $html .= '<h4 class="widget-title"><i class="ace-icon fa fa-' . $fa . '"></i>' . $titulo . '</h4>';
            $html .= '</div>';
        }
        $html .= '<div class="widget-body">';
        $html .= '<div class="widget-main no-padding">';
    }

    return $html;
}

/**
 * Gera html para rodape
 *
 * @param array 'col' => Tamanho da coluna principal
 * @return string
 */
function gerarRodape($param) {
    $tipo = 'box';
    $col = 4;
    $btn_voltar = true;
    $link_voltar = 'history.go(-1)';
    extract($param);

//$secundaria = ((12 - $col) / 2);
    $html = '';
    if ($tipo == 'box') {
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        switch ($col) {
            case 10:
                $html .= '<div class="col-lg-1 col-md-0 col-sm-0 col-xs-0"></div>';
                break;
            case 8:
                $html .= '<div class="col-lg-2 col-md-1 col-sm-0 col-xs-0"></div>';
                break;
            case 6:
                $html .= '<div class="col-lg-3 col-md-2 col-sm-1 col-xs-0"></div>';
                break;
            case 4:
                $html .= '<div class="col-lg-4 col-md-3 col-sm-2 col-xs-1"></div>';
                break;
            case 2:
                $html .= '<div class="col-lg-5 col-md-4 col-sm-3 col-xs-2"></div>';
                break;
        }
        $html .= '</div>';
        $html .= '</div><!-- col-12 -->';
    } elseif ($tipo == 'full') {
        $html .= '</div>';
        $html .= '</div><!-- col-12 -->';
        if ($btn_voltar) {
            $html .= '<div class="col-12 text-center mt-4">';
            $html .= '<button id="btn_voltar" class="btn btn-sm btn-grey" data-toggle="tooltip" data-placement="top" alt="Voltar" title="Voltar" onclick="' . $link_voltar . '"><i class="ace-icon fa fa-undo align-top bigger-125"></i> Voltar</button> ';
            $html .= '</div>';
        }
    } elseif ($tipo == 'frame') {
        $html .= '</div>';
        $html .= '</div><!-- col-12 -->';
        $html .= '</div>'; //row
    } elseif ($tipo == 'fixo') {
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div><!-- col-12 -->';
    }
    return $html;
}

/**
 * Gera um html para exibição dos campos em página de visualização
 * 
 * @param type $array
 * @return string
 */
function gerarCamposVisualizacao($array) {
    $html = '';
    $html .= '<div class="profile-user-info profile-user-info-striped" style="width:100%">';
    foreach ($array as $titulo => $valor) {
        $html .= '<div class="profile-info-row">';
        $html .= '<div class="profile-info-name">' . $titulo . '</div>';
        $html .= '<div class="profile-info-value">' . $valor . '</div>';
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Converte um texto UTF-8 para ISO-8859-1
 * 
 * @param string $texto
 * @return string
 */
function cvt($texto) {
    return iconv("UTF-8", "ISO-8859-1", $texto);
}

/**
 * Buscar parametro de acordo com uma chave
 * 
 * @param string $chave Chave do parâmetro buscado
 * @param string $seVazio default null - retorna o valor informado quando não existir o parametro
 * @return string
 */
function buscarParametro($chave, $seVazio = null) {
    $retorno = false;
    $mysql = new GDbMysql();
    $mysql->execute("SELECT par_txt_valor FROM parametro WHERE par_var_chave = ?;", array("s", $chave));
    if ($mysql->fetch()) {
        $retorno = $mysql->res["par_txt_valor"];
    }
    return seNuloOuVazio($retorno) ? $seVazio : $retorno;
}

/**
 * Alterar parametro de acordo com uma chave
 * 
 * @param string $chave Chave do parâmetro buscado
 * @param string $valor Valor a ser alterado
 */
function alterarParametro($chave, $valor) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT par_txt_valor FROM parametro WHERE par_var_chave = ?;", array("s", $chave));
    if ($mysql->fetch()) {
        $mysql->execute("UPDATE parametro SET par_txt_valor = ?, par_dti_atualizacao = NOW(), usu_int_codigo = ? WHERE par_var_chave = ?;", array("sis", $valor, getUsuarioSessao()->getUsu_int_codigo(), $chave), false);
    }
}

/**
 * Buscar o perfil de um código de usuario
 * 
 * @param int $usu_int_codigo Código do Usuário
 * @return int
 */
function buscarPerfil($usu_int_codigo) {
    $retorno = false;
    $mysql = new GDbMysql();
    $mysql->execute("SELECT pef_int_codigo FROM usuario WHERE usu_int_codigo = ?;", array("i", $usu_int_codigo));
    if ($mysql->fetch()) {
        $retorno = $mysql->res["pef_int_codigo"];
    }
    return $retorno;
}

/**
 * Buscar o nome de um código de usuario
 * 
 * @param int $usu_int_codigo Código do Usuário
 * @return int
 */
function buscarNomeUsuario($usu_int_codigo) {
    $retorno = false;
    $mysql = new GDbMysql();
    $mysql->execute("SELECT usu_var_nome FROM usuario WHERE usu_int_codigo = ?;", array("i", $usu_int_codigo));
    if ($mysql->fetch()) {
        $retorno = $mysql->res["usu_var_nome"];
    }
    return $retorno;
}

/**
 * Retorna se a permissão passada está liberada para o perfil informado
 * 
 * @param string $permissao EX: 'HOME'
 * @param int $perfil Ex: 1
 * @return bool
 */
function verificaPermissaoPerfil($permissao, $perfil) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT pem_var_codigo FROM perfil_permissao WHERE pem_var_codigo = ? AND pef_int_codigo = ?;", array("si", $permissao, $perfil));
    return ($mysql->fetch()) ? true : false;
}

/**
 * Salvar evento com os dados
 * 
 * @param string $tipo E: Erro; S: Sucesso; A: Atenção
 * @param string $titulo Título do evento ocorrido
 * @param string $dados Dados do evento
 */
function salvarEvento($tipo, $titulo, $dados) {
    $eve_int_usuario = (isset($_SESSION['usuario'])) ? getUsuarioSessao()->getUsu_int_codigo() : null;
    $eve_var_identificador = (isset($_SESSION['usuario'])) ? getUsuarioSessao()->getUsu_var_identificador() : null;
    if (strlen($titulo) > 250) {
        $dados = $titulo . ' || ' . $dados;
        if (substr($titulo, 0, 20) == '<div class="__erro">') {
            $posIni = strpos($titulo, '<br>Mensagem: <b><span style="color:red">');
            $posFim = strpos($titulo, '</span>');
            if ($posIni === false) {
                $titulo = $titulo;
            } else {
                $titulo = substr($titulo, ($posIni + 4), $posFim);
            }
        }
    }
    if (MYSQL_WRITE == "ON") {
        try {
            $mysqlEve = new GDbMysql();
            $mysqlEve->execute("INSERT INTO evento (eve_dti_criacao, eve_var_titulo, eve_cha_tipo, eve_txt_dados, eve_int_usuario, eve_var_identificador) VALUES (NOW(),?,?,?,?,?);", array("sssis", $titulo, $tipo, $dados, $eve_int_usuario, $eve_var_identificador), false);
            return $mysqlEve->insertId();
        } catch (GDbException $e) {
            echo '<pre>';
            var_dump($e->getTraceAsString());
            echo '</pre>';
        }
    } else
        return 0;
}

/**
 * Formata os segundos em dia, hora, minuto e segundo
 * 
 * @param int $seconds
 * @return string
 */
function secondsToTime($seconds) {
    $dtF = new \DateTime('@0');
    $dtT = new \DateTime("@$seconds");
    return $dtF->diff($dtT)->format('%a dia(s), %H:%I:%S');
}

/**
 * Gerar tabela com dados
 * 
 * @param string $id id da tabela
 * @param string $url url de carregamento dos dados 
 * @param string $filtros html com campos de filtros da tabela
 * @param array $colunas array das colunas da tabela
 * @param array $acoes Botões de açcões da tabela
 * @param int $countRows quantidade de registros por página
 * @param bool $checklist exibir checkbox para seleção de itens
 * @param bool $paginacao exibir paginação
 * @param bool $exportacao exibir botoes para exportações
 * @param bool $pesquisa exibir o campo de pesquisa
 * @return string
 */
function getTableData($id, $url, $filtros, $colunas = array(), $acoes = false, $countRows = 25, $checklist = false, $paginacao = true, $exportacao = true, $pesquisa = true) {
    $html = '';
    if (count($colunas) > 0) {
        $html .= '<table id="' . $id . '" class="table table-striped table-bordered table-hover table-responsive">';
        $html .= '<thead>';
        $html .= '<tr>';
        foreach ($colunas as $coluna) {
            $html .= '<th>' . $coluna["titulo"] . '</th>';
            $widths[] = isset($coluna["largura"]) ? $coluna["largura"] : false;
            $orders[] = isset($coluna["ordem"]) ? $coluna["ordem"] : true;
            $visibles[] = isset($coluna["visivel"]) ? $coluna["visivel"] : true;
            $class[] = isset($coluna["classe"]) ? $coluna["classe"] : 'left';
        }
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '</table>';
        $html .= getScriptsTable($id, $url, 'false', $filtros, $acoes, $visibles, $class, $orders, $widths, $countRows, $checklist, $paginacao, $exportacao, $pesquisa);
    }
    return $html;
}

/**
 * Gerar tabela com dados
 * 
 * @param string $id id da tabela
 * @param string $url url de carregamento dos dados 
 * @param string $filtros html com campos de filtros da tabela
 * @param array $colunas array das colunas da tabela
 * @param array $acoes Botões de açcões da tabela
 * @param int $countRows quantidade de registros por página
 * @param bool $checklist exibir checkbox para seleção de itens
 * @param bool $paginacao exibir paginação
 * @param bool $exportacao exibir botoes para exportações
 * @param bool $pesquisa exibir campo para pesquisa
 * @return string
 */
function getTableDataServerSide($id, $url, $filtros, $colunas = array(), $acoes = false, $countRows = 25, $checklist = false, $paginacao = true, $exportacao = true, $pesquisa = true) {
    $html = '';
    if (count($colunas) > 0) {
        $html .= '<table id="' . $id . '" class="table table-striped table-bordered table-hover table-responsive">';
        $html .= '<thead>';
        $html .= '<tr>';
        foreach ($colunas as $coluna) {
            $html .= '<th>' . $coluna["titulo"] . '</th>';
            $widths[] = isset($coluna["largura"]) ? $coluna["largura"] : false;
            $orders[] = isset($coluna["ordem"]) ? $coluna["ordem"] : true;
            $visibles[] = isset($coluna["visivel"]) ? $coluna["visivel"] : true;
            $class[] = isset($coluna["classe"]) ? $coluna["classe"] : 'left';
        }
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '</table>';
        $html .= getScriptsTable($id, $url, 'true', $filtros, $acoes, $visibles, $class, $orders, $widths, $countRows, $checklist, $paginacao, $exportacao, $pesquisa);
    }
    return $html;
}

/**
 * carrega um html com os botões de ações da tabela
 * 
 * @param array $param
 * @return string
 */
function carregarBotoesGrid($param) {
    $html = '';
    $li = '';
    $html .= '<div class="action-buttons">'; //hidden-sm hidden-xs
    foreach ($param as $key => $value) {
        switch ($key) {
            case "arquivo":
                $html .= '<a class="blue-dark tooltip-primary __pointer" href="' . $value . '" data-toggle="tooltip" data-placement="top" title="Visualizar Arquivo" target="_blanc"><i class="ace-icon fa fa-external-link-square bigger-130"></i></a>';
                $li .= '<li><a href="' . $value . '" class="tooltip-primary __pointer" data-toggle="tooltip" title="Visualizar Arquivo" target="_blanc"><span class="blue-dark"><i class="ace-icon fa fa-external-link-square bigger-120"></i></span></a></li>';
                break;
            case "view":
                $html .= '<a class="blue-dark tooltip-primary __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Visualizar"><i class="ace-icon fa fa-search-plus bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-primary __pointer" data-toggle="tooltip" title="Visualizar"><span class="blue-dark"><i class="ace-icon fa fa-search-plus bigger-120"></i></span></a></li>';
                break;
            case "update":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Alterar"><i class="ace-icon fa fa-pencil bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Alterar"><span class="green"><i class="ace-icon fa fa-pencil bigger-120"></i></span></a></li>';
                break;
            case "delete":
                $html .= '<a class="red tooltip-error __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Excluir"><i class="ace-icon fa fa-trash bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-error __pointer" data-toggle="tooltip" title="Excluir"><span class="red"><i class="ace-icon fa fa-trash bigger-120"></i></span></a></li>';
                break;
            case "naolida":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Marcar como Não Lida"><i class="ace-icon fa fa-envelope-open bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Marcar como Não Lida"><span class="pink"><i class="ace-icon fa fa-envelope-open bigger-120"></i></span></a></li>';
                break;
            case "responder":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Responder"><i class="ace-icon fa fa-edit bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Responder"><span class="orange"><i class="ace-icon fa fa-edit bigger-120"></i></span></a></li>';
                break;
            case "certificado":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Gerar Certificados"><i class="ace-icon fa fa-certificate bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Gerar Certificados"><span class="orange"><i class="ace-icon fa fa-certificate bigger-120"></i></span></a></li>';
                break;
            case "download":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Baixar"><i class="ace-icon fa fa-download bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Baixar"><span class="orange"><i class="ace-icon fa fa-download bigger-120"></i></span></a></li>';
                break;
            case "jogar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Acessar Projeto"><i class="ace-icon fa fa-sign-in bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Acessar Projeto"><span class="green"><i class="ace-icon fa fa-sign-in bigger-120"></i></span></a></li>';
                break;
            case "prorrogar":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Prorrogar Prazo"><i class="ace-icon fa fa-clock-o bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Prorrogar Prazo"><span class="orange"><i class="ace-icon fa fa-clock-o bigger-120"></i></span></a></li>';
                break;
            case "enviarsenha":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Enviar Nova Senha"><i class="ace-icon fa fa-key bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Enviar Nova Senha"><span class="pink"><i class="ace-icon fa fa-key bigger-120"></i></span></a></li>';
                break;
            case "enviaremail":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Enviar Email"><i class="ace-icon fa fa-paper-plane bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Enviar Email"><span class="pink"><i class="ace-icon fa fa-paper-plane bigger-120"></i></span></a></li>';
                break;
            case "logarcomo":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Representar Usuário"><i class="ace-icon fa fa-magic bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Representar Usuário"><span class="orange"><i class="ace-icon fa fa-magic bigger-120"></i></span></a></li>';
                break;
            case "anular":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Anular Questão"><i class="ace-icon fa fa-ban bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Anular Questão"><span class="orange"><i class="ace-icon fa fa-ban bigger-120"></i></span></a></li>';
                break;
            case "atualizar":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Atualizar Anulação Questão"><i class="ace-icon fa fa-refresh bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Atualizar Anulação Questão"><span class="orange"><i class="ace-icon fa fa-refresh bigger-120"></i></span></a></li>';
                break;
            case "cancel":
                $html .= '<a class="red tooltip-error __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Cancelar"><i class="ace-icon fa fa-ban bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-error __pointer" data-toggle="tooltip" title="Cancelar"><span class="red"><i class="ace-icon fa fa-ban bigger-120"></i></span></a></li>';
                break;
            case "historico":
                $html .= '<a class="grey tooltip-grey __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Ver Histórico de Acessos"><i class="ace-icon fa fa-history bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-grey __pointer" data-toggle="tooltip" title="Ver Histórico de Acessos"><span class="grey"><i class="ace-icon fa fa-history bigger-120"></i></span></a></li>';
                break;
            case "active":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Ativar"><i class="ace-icon fa fa-check bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Ativar"><span class="green"><i class="ace-icon fa fa-check bigger-120"></i></span></a></li>';
                break;
            case "aceitar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Aceitar"><i class="ace-icon fa fa-check bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Aceitar"><span class="green"><i class="ace-icon fa fa-check bigger-120"></i></span></a></li>';
                break;
            case "rejeitar":
                $html .= '<a class="red tooltip-error __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Rejeitar"><i class="ace-icon fa fa-ban bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-error __pointer" data-toggle="tooltip" title="Rejeitar"><span class="red"><i class="ace-icon fa fa-ban bigger-120"></i></span></a></li>';
                break;
            case "usuarios":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Usuários"><i class="ace-icon fa fa-users bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Usuários"><span class="orange"><i class="ace-icon fa fa-users bigger-120"></i></span></a></li>';
                break;
            case "filtros":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Filtros"><i class="ace-icon fa fa-filter bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Filtros"><span class="pink"><i class="ace-icon fa fa-filter bigger-120"></i></span></a></li>';
                break;
            case "cancelar":
                $html .= '<a class="red tooltip-error __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Cancelar"><i class="ace-icon fa fa-ban bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-error __pointer" data-toggle="tooltip" title="Cancelar"><span class="red"><i class="ace-icon fa fa-ban bigger-120"></i></span></a></li>';
                break;
            case "ativar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Ativar"><i class="ace-icon fa fa-thumbs-up bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Ativar"><span class="green"><i class="ace-icon fa fa-thumbs-up bigger-120"></i></span></a></li>';
                break;
            case "inativar":
                $html .= '<a class="red tooltip-error __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Inativar"><i class="ace-icon fa fa-thumbs-down bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-error __pointer" data-toggle="tooltip" title="Inativar"><span class="red"><i class="ace-icon fa fa-thumbs-down bigger-120"></i></span></a></li>';
                break;
            case "moderar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Moderar"><i class="ace-icon fa fa-check-square-o bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Moderar"><span class="green"><i class="ace-icon fa fa-check-square-o bigger-120"></i></span></a></li>';
                break;
            case "feedback":
                $html .= '<a class="blue tooltip-info __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Feedback"><i class="ace-icon fa fa-commenting bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-info __pointer" data-toggle="tooltip" title="Feedback"><span class="blue"><i class="ace-icon fa fa-commenting bigger-120"></i></span></a></li>';
                break;
            case "selecionar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Marcar como Não Lida"><i class="ace-icon fa fa-eye-slash bigger-130"></i></a>';
                break;
            case "baixar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Baixar Pagamento"><i class="ace-icon fa fa-check bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Baixar Pagamento"><span class="green"><i class="ace-icon fa fa-check bigger-120"></i></span></a></li>';
                break;
            case "iniciar":
                $html .= '<a class="green tooltip-success __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Iniciar"><i class="ace-icon fa fa-play bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-success __pointer" data-toggle="tooltip" title="Iniciar"><span class="green"><i class="ace-icon fa fa-play bigger-120"></i></span></a></li>';
                break;
            case "comentario":
                $html .= '<a class="blue tooltip-info __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Comentários"><i class="ace-icon fa fa-comment bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-info __pointer" data-toggle="tooltip" title="Comentários"><span class="blue"><i class="ace-icon fa fa-comment bigger-120"></i></span></a></li>';
                break;
            case "medicamentos":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Medicamentos"><i class="ace-icon fa fa-medkit bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Medicamentos"><span class="pink"><i class="ace-icon fa fa-medkit bigger-120"></i></span></a></li>';
                break;
            case "precos":
                $html .= '<a class="orange tooltip-warning __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Preços"><i class="ace-icon fa fa-usd bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-warning __pointer" data-toggle="tooltip" title="Preços"><span class="orange"><i class="ace-icon fa fa-usd bigger-120"></i></span></a></li>';
                break;
            case "restricao":
                $html .= '<a class="pink tooltip-pink __pointer" onclick="' . $value . '" data-toggle="tooltip" data-placement="top" title="Restrições"><i class="ace-icon fa fa-lock bigger-130"></i></a>';
                $li .= '<li><a onclick="' . $value . '" class="tooltip-pink __pointer" data-toggle="tooltip" title="Restrições"><span class="pink"><i class="ace-icon fa fa-lock bigger-120"></i></span></a></li>';
                break;
            default:
                break;
        }
    }
    $html .= '</div>';
    return $html;
}

/**
 * Gera o script de exibição de uma tabela com dados, filtro, paginação etc...
 * 
 * @param string $id
 * @param string $url
 * @param array $filters
 * @param array $param
 * @param array $visibles
 * @param array $class
 * @param array $orders
 * @param array $widths
 * @param int $countRows
 * @param bool $checklist
 * @param bool $paginacao
 * @param bool $exportacao
 * @return string
 */
function getScriptsTable($id, $url = "load.php", $serverSide = 'false', $filters = false, $param = false, $visibles = array(false, true, false), $class = array('center', 'left', 'center'), $orders = array(false, true, false), $widths = array(false, false, "80px"), $countRows = 25, $checklist = false, $paginacao = true, $exportacao = true, $pesquisa = true, $total_footer = false) {
    $orderColumns = '';
    foreach ($orders as $value) {
//        if ($value == 'data') {
//            $orderColumns .= '{"iDataSort": 1},';
//        } else {
        $orderColumns .= '{"bSortable": ' . ($value ? "true" : "false") . '},';
//        }
    }
    $orderColumns = substr($orderColumns, 0, -1);

    $visibleColumns = '';
    $i = 0;
    foreach ($visibles as $value) {
        $visibleColumns .= '{ "visible" : ' . ($value ? "true" : "false") . ', ' . (($widths[$i] === false) ? '' : '"width" : "' . $widths[$i] . '", ') . '"targets": [' . $i . '], ' . (($class[$i]) ? '"className" : "' . $class[$i] . ' valign-middle", ' : '') . '"targets": [' . $i . '] },';
        $i++;
    }
    $visibleColumns = substr($visibleColumns, 0, -1);

    $data = '';
    if ($filters) {
        $data .= ', "data": ';
        $data .= 'function (d) {';
        foreach ($filters as $filter) {
            $data .= 'd.' . $filter . '=$("#' . $filter . '").val();';
        }
        $data .= '}';
    }

    $paging = ($paginacao) ? '"paging": true,' : '"paging": false,';
    $countRows = ($countRows === false) ? 25 : $countRows;
    $bPaginate = (!$paginacao) ? 'bPaginate: false, "bInfo": false, ' : '';
    $infoFiltered = '';
    if ($paginacao) {
        $infoFiltered = '(Filtrando de _MAX_ registros total)';
    }

    $style = '';
    $script = '';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/jquery.dataTables.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/jquery.dataTables.bootstrap.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/dataTables.buttons.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/buttons.flash.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/buttons.html5.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/buttons.print.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/buttons.colVis.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/moment.min.js"></script>';
    $script .= '<script src="' . URL_SYS_TEMA . 'js/datetime-moment.js"></script>';
    if ($checklist)
        $script .= '<script src="' . URL_SYS_TEMA . 'js/dataTables.select.min.js"></script>';
    $script .= '<script type="text/javascript">';
    $script .= 'var ' . $id . ' = null; ';
    $script .= 'jQuery(function ($) {';
    $script .= '    ' . $id . ' = $("#' . $id . '").DataTable({' . $paging . ' responsive: true, "searching": ' . ($pesquisa ? 'true' : 'false') . ', "serverSide": ' . $serverSide . ', "processing": ' . $serverSide . ', "ajax": {
        "url": "' . $url . '", "type": \'POST\' ' . $data . '},  "columnDefs": [ ' . (($param) ? '{"targets": -1, "render": function (data,type,row){ return \'' . carregarBotoesGrid($param) . '\';} }, ' : '') . $visibleColumns . '], bAutoWidth: false, "aoColumns": [' . $orderColumns . '], "aaSorting": [], "pageLength": ' . $countRows . ', ' . $bPaginate . ' ';
    if ($checklist)
        $script .= ' select: {style: "multi"}, ';
    $script .= '    language: { processing: "<i class=\'ace-icon fa fa-spinner fa-spin orange bigger-200\'></i> Carregando...", search: "Procurar:", lengthMenu: "Exibir _MENU_ registros",info: "Mostrando de <b>_START_</b> &agrave; <b>_END_</b> de <b>_TOTAL_</b> registros",infoEmpty: "Mostrando 0 &agrave; 0 de 0 registros", infoFiltered: "' . $infoFiltered . '",  infoPostFix: "", loadingRecords: "<i class=\'ace-icon fa fa-spinner fa-spin orange bigger-200\'></i> Carregando...", zeroRecords: "<b style=\"color: #d42e2e;text-align: center; display: block;font-weight: initial;\">Nenhum registro foi encontrado</b>", emptyTable: "<b class=\"nenhumDado\">Nenhum registro foi encontrado</b>", paginate: { first: "Primeiro", previous: "Anterior", next: "Próximo",last: "Último"},aria: {sortAscending:": Ordenar de forma crescente",sortDescending: ": Ordenar de forma decrescente"}, select: {rows: "  <i><b>%d</b> linha(s) selecionada(s)</i>"}}});';
    if ($exportacao) {
        $script .= '    $.fn.dataTable.Buttons.defaults.dom.container.className = "dt-buttons btn-overlap btn-group btn-overlap";';
        $script .= '    new $.fn.dataTable.Buttons(' . $id . ', {';
        $script .= '            buttons: [{"extend": "colvis", "text": "<i class=\'fa fa-low-vision bigger-110 blue-dark\'></i> <span class=\'hidden\'>Exibir/Ocultar colunas</span>", "className": "btn btn-white btn-primary btn-bold",columns: \':not(:last)\'},'; //:not(:first)
        $script .= '                      {"extend": "copy", "text": "<i class=\'fa fa-copy bigger-110 pink\'></i> <span class=\'hidden\'>Copiar para área de transferência</span>","className": "btn btn-white btn-primary btn-bold"},';
        $script .= '                      {"extend": "csv", "text": "<i class=\'fa fa-database bigger-110 orange\'></i> <span class=\'hidden\'>Exportar para CSV</span>", "className": "btn btn-white btn-primary btn-bold"},';
//        $script .= '                      {"extend": "excel", "text": "<i class=\'fa fa-file-excel-o bigger-110 green\'></i> <span class=\'hidden\'>Exportar para Excel</span>","className": "btn btn-white btn-primary btn-bold"},';
//        $script .= '                      {"extend": "pdf", "text": "<i class=\'fa fa-file-pdf-o bigger-110 red\'></i> <span class=\'hidden\'>Exportar para PDF</span>", "className": "btn btn-white btn-primary btn-bold"},';
//        $script .= '                      {"extend": "print", "text": "<i class=\'fa fa-print bigger-110 grey\'></i> <span class=\'hidden\'>Imprimir</span>", "className": "btn btn-white btn-primary btn-bold", autoPrint: true}';
        $script .= '                      ]});';
        $script .= '    ' . $id . '.buttons().container().appendTo($(".tableTools-container"));';
//style the message box
        $script .= '    var defaultCopyAction = ' . $id . '.button(1).action();';
        $script .= '    ' . $id . '.button(1).action(function (e, dt, button, config) { defaultCopyAction(e, dt, button, config); $(".dt-button-info").addClass("gritter-item-wrapper gritter-info gritter-center white");});';
        $script .= '    var defaultColvisAction = ' . $id . '.button(0).action();';
        $script .= '    ' . $id . '.button(0).action(function (e, dt, button, config) { defaultColvisAction(e, dt, button, config); if ($(".dt-button-collection > .dropdown-menu").length == 0) { $(".dt-button-collection").wrapInner(\'<ul class="dropdown-menu dropdown-light dropdown-caret dropdown-caret" />\').find("a").attr("href", "#").wrap("<li />")}';
        $script .= '    $(".dt-button-collection").appendTo(".tableTools-container .dt-buttons")});';
        $script .= '    setTimeout(function () {$($(".tableTools-container")).find("a.dt-button").each(function () { var div = $(this).find(" > div").first(); if (div.length == 1) div.tooltip({container: "body", title: div.parent().text()}); else $(this).tooltip({container: "body", title: $(this).text()});});}, 500);';
        $script .= '    ' . $id . '.on("select", function (e, dt, type, index) { if (type === "row") { $(' . $id . '.row(index).node()).find("input:checkbox").prop("checked", true);}});';
        $script .= '    ' . $id . '.on("deselect", function (e, dt, type, index) { if (type === "row") { $(' . $id . '.row(index).node()).find("input:checkbox").prop("checked", false);}});';
    } else {
        // $style = '<style> .headList { display: none;} </style>';
    }
    if ($checklist) {
//    table checkboxes
        $script .= '    $("th input[type=checkbox], td input[type=checkbox]").prop("checked", false);';
//    select/deselect all rows according to table header checkbox
        $script .= '    $("#' . $id . ' > thead > tr > th input[type=checkbox], #' . $id . '_wrapper input[type=checkbox]").eq(0).on("click", function () { var th_checked = this.checked;';
        $script .= '      $("#' . $id . '").find("tbody > tr").each(function () { var row = this; if (th_checked) ' . $id . '.row(row).select(); else ' . $id . '.row(row).deselect();});';
        $script .= '    });';
//    select/deselect a row when the checkbox is checked/unchecked
        $script .= '    $("#' . $id . '").on("click", "td input[type=checkbox]", function () { var row = $(this).closest("tr").get(0); if (this.checked) ' . $id . '.row(row).deselect(); else ' . $id . '.row(row).select(); });';
        $script .= '    $(document).on("click", "#' . $id . ' .dropdown-toggle", function (e) { e.stopImmediatePropagation(); e.stopPropagation(); e.preventDefault(); });';
//    add tooltip for small view action buttons in dropdown menu
        $script .= '    $(\'[data-toggle="tooltip"]\').tooltip({placement: tooltip_placement});';
        $script .= '    $(".show-details-btn").on("click", function (e) { e.preventDefault(); $(this).closest("tr").next().toggleClass("open"); $(this).find(ace.vars[".icon"]).toggleClass("fa-angle-double-down").toggleClass("fa-angle-double-up");});';
    }
    $script .= '	' . $id . '.on("draw.dt", function(){ $(\'[data-toggle="tooltip"]\').tooltip() });';
    $script .= '	$("#' . $id . '").parent().addClass("table-responsive");';
    $script .= '	$("#' . $id . '").parent().addClass("table-responsive").css("overflow-x", "inherit");';
//    $script .= '	$("#' . $id . '").parent().parent().addClass("table-responsive").css("overflow-x", "auto");';
    $script .= '	$("#' . $id . '_wrapper").find(".dataTables_length").parent().removeClass("col-sm-6").addClass("col-xs-6");';
    $script .= '	$("#' . $id . '_wrapper").find(".dataTables_filter").parent().removeClass("col-sm-6").addClass("col-xs-6");';
    if ($total_footer) {
        $script .= '	$("#' . $id . '_wrapper").find(".row:nth-child(3)").find(".col-sm-5").remove();';
        $script .= '	$("#' . $id . '_wrapper").find(".row:nth-child(3)").find(".col-sm-7").removeClass("col-sm-7").addClass("col-12").attr("id", "' . $id . '_footer");';
    }

    $script .= '	' . $id . '.on("processing.dt", function (e, settings, processing) { ';
    $script .= '       if (processing) { ';
    $script .= '            jQuery.gDisplay.loadStart("#' . $id . '"); ';
    $script .= '       } else { ';
    $script .= '            jQuery.gDisplay.loadStop("#' . $id . '"); ';
    $script .= '       } ';
    $script .= '       $.fn.dataTable.moment( "DD/MM/YYYY HH:mm:ss" ); ';
    $script .= '       $("div.dataTables_filter input").unbind(); ';
    $script .= '       $("div.dataTables_filter input").keypress(function( event ) { ';
    $script .= '            if ( event.which == 13 ) { ';
    $script .= '                ' . $id . '.search($("div.dataTables_filter input").val()).draw(); ';
    $script .= '            } ';
    $script .= '        }); ';
    $script .= '   });';

    $script .= '});';
    $script .= '</script>';
    return $script . $style;
}

/**
 * Gera o label específico para cata tipo de status
 * 
 * @param string $status
 * @return string
 */
function labelStatus($status) {
    switch ($status) {
        case '0':
        case 'I':
        case 'E':
        case 'N':
            return 'danger';
            break;
        case '1':
        case 'A':
        case 'S':
        case 'D':
        case 'R':
        case 'P':
            return 'success';
            break;
        case '2':
        case 'U':
        case 'L':
            return 'warning';
            break;
        case '-':
        case 'M':
            return 'info';
            break;
        case '*':
            return 'inverse';
            break;
        default:
            return 'info';
            break;
    }
}

/**
 * Gera o label específico para cada status do evento
 * 
 * @param string $status
 * @return string
 */
function labelStatusEvento($status) {
    switch ($status) {
        case 'E':
            return 'danger';
            break;
        case 'S':
            return 'success';
            break;
        case 'A':
            return 'info';
            break;
        default:
            return 'info';
            break;
    }
}

/**
 * Gera o label específico para cada tipo de fase
 * 
 * @param string $status
 * @return string
 */
function labelTipoFase($status) {
    switch ($status) {
        case 'P':
            return 'pink';
            break;
        case 'R':
            return 'yellow';
            break;
        case 'C':
            return 'purple';
            break;
        default:
            return 'danger';
            break;
    }
}

/**
 * Gera o label específico para cada fase do projeto
 * 
 * @param string $fase
 * @return string
 */
function labelFaseProjeto($fase) {
    switch ($fase) {
        case 'P':
            return 'reverse';
            break;
        case 'R':
            return 'pink';
            break;
        case 'C':
            return 'yellow';
            break;
        case 'N':
            return 'danger';
            break;
        case 'F':
            return 'purple';
            break;
        default:
            return 'warning';
            break;
    }
}

/**
 * Gera o label específico para cada status da rodada do participante do plano
 * 
 * @param string $status
 * @return string
 */
function labelRodadaParticipantePlano($status) {
    switch ($fase) {
        case 'A':
            return 'yellow';
            break;
        case 'F':
            return 'success';
            break;
        default:
            return 'warning';
            break;
    }
}

/**
 * Gera o label específico para cada tipo de módulo
 * 
 * @param string $tipo
 * @return string
 */
function labelTipoModulo($tipo) {
    switch ($tipo) {
        case 'E':
            return 'yellow';
            break;
        case 'P':
            return 'pink';
            break;
        default:
            return 'reverse';
            break;
    }
}

/**
 * Gera o label específico para cada tipo de projeto
 * 
 * @param string $tipo
 * @return string
 */
function labelTipoProjeto($tipo) {
    switch ($tipo) {
        case 'E':
            return 'yellow';
            break;
        case 'P':
            return 'pink';
            break;
        default:
            return 'reverse';
            break;
    }
}

/**
 * Gera o label específico para cada status do convite
 * 
 * @param string $status
 * @return string
 */
function labelStatusConvite($status) {
    switch ($status) {
        case 'R':
            return 'danger';
            break;
        case 'A':
            return 'success';
            break;
        case 'C':
            return 'info';
            break;
        default:
            return 'reverse';
            break;
    }
}

/**
 * Gera o label específico para cada tipo de rodada
 * 
 * @param string $tipo
 * @return string
 */
function labelTipoRodada($tipo) {
    switch ($tipo) {
        case 'I':
            return 'purple';
            break;
        case 'E':
            return 'yellow';
            break;
        case 'F':
            return 'light';
            break;
        case 'D':
            return 'pink';
            break;
        default:
            return 'danger';
            break;
    }
}

/**
 * Carrega um html com informações de uma página de erro 500
 * 
 * @return string
 */
function carregarPagina500() {
    $html = '';
    $html .= '	<div class="col-12">';
    $html .= '      <div class="error-container">';
    $html .= '		<div class="well">';
    $html .= '              <h1 class="grey lighter smaller"><span class="blue-dark bigger-125"><i class="ace-icon fa fa-random"></i>500</span> Aconteceu algo de errado</h1>';
    $html .= '              <hr />';
    $html .= '              <h3 class="lighter smaller">Já estamos trabalhando <i class="ace-icon fa fa-wrench icon-animated-wrench bigger-125"></i> para resolver esse inconveniente</h3>';
    $html .= '              <div class="space"></div>';
    $html .= '              <div>';
    $html .= '                  <h4 class="lighter smaller">Enquanto isso, pesquise aqui o que deseja encontrar:</h4>';
    $html .= '			<div>';
    $html .= '                      <form class="form-search">';
    $html .= '                          <span class="input-icon align-middle"><i class="ace-icon fa fa-search"></i><input type="text" class="search-query" placeholder="pesquise aqui..." /></span>';
    $html .= '                          <button class="btn btn-sm" type="button">buscar</button>';
    $html .= '                      </form>';
    $html .= '                      <div class="space"></div>';
    $html .= '			</div>';
    $html .= '              </div>';
    $html .= '              <hr />';
    $html .= '              <div class="space"></div>';
    $html .= '              <div class="center">';
    $html .= '                  <a href="javascript:history.back()" class="btn btn-grey"><i class="ace-icon fa fa-arrow-left"></i>Voltar a página anterior</a>';
    $html .= '                  <a href="' . URL_SYS . 'home/" class="btn btn-primary"><i class="ace-icon fa fa-home"></i>Início</a>';
    $html .= '              </div>';
    $html .= '		</div>';
    $html .= '      </div>';
    $html .= '	</div><!-- /.col -->';
    return $html;
}

/**
 * Função que faz o upload arquivo para o servidor com a opção de 
 * cortar ou não a imagem. Também é possível limitar o tamanho do arquivo
 * 
 * @param $_FILE $file
 * @param string $folder
 * @param bool $imagem
 * @param bool $croppic
 * @param int $min_width
 * @param int $min_height
 * @return string
 */
function fazerUpload($file, $folder, $imagem = false, $croppic = false, $min_width = MIN_WIDTH, $min_height = MIN_HEIGHT) {
    $allowedExts = explode(";", EXTENSIONS);
    $resize = false; // nunca foi definida (aviso PHP 8); false mantem o comportamento atual
    try {
        if ($file["size"] < MAX_SIZE) {
            $temp = explode(".", $file["name"]);
            $extension = strtolower(end($temp));
            if (!is_writable(ROOT_UPLOAD . $folder)) {
                $response["status"] = 'error';
                $response["message"] = 'Sem permissão no diretório';
                return $response;
            }
            if ((!$imagem) || ($imagem && in_array($extension, $allowedExts))) {
                if ($file["error"] > 0) {
                    $response["status"] = 'error';
                    $response["message"] = 'ERROR Return Code: ' . $file["error"];
                } else {
                    $filename = $file["tmp_name"];
                    if ($croppic) {
                        $filenameNew = "tmp_" . uniqid() . "." . $extension;
                    } else {
                        $filenameNew = uniqid() . "." . $extension;
                    }
                    if ($imagem) {
                        list($width, $height) = getimagesize($filename);
                    } else {
                        $width = 99999;
                        $height = 99999;
                    }
                    if ($resize) {
                        $filenameCompress = uniqid() . "_c." . $extension;
                    }

                    if ((($resize) && ($width >= $min_width && $height >= $min_height)) || (!$resize)) {

                        $imageRoot = ROOT_UPLOAD . $folder;

                        move_uploaded_file($filename, $imageRoot . $filenameNew);

                        if ($resize) {
                            GF::carregarLib(array("imagem"));

                            $src = $imageRoot . $filenameNew;
                            $ext = pathinfo($src, PATHINFO_EXTENSION);
                            $nome = pathinfo($src, PATHINFO_FILENAME);

                            $img = new imaging();
                            $img->set_img($src);
                            $img->set_quality(80);
                            $img->set_size(1000, 1000, true);
                            $img->save_img($imageRoot . $nome . '_g.' . $ext, 0, 0, $width, $height);
                            $img->set_quality(80);
                            $img->set_size(600, 600, true);
                            $img->save_img($imageRoot . $nome . '_m.' . $ext, 0, 0, $width, $height);
                            $img->set_quality(80);
                            $img->set_size(300, 300, true);
                            $img->save_img($imageRoot . $nome . '_p.' . $ext, 0, 0, $width, $height);
                            $img->clear_cache();

                            compress($src, $imageRoot . $filenameCompress, 80);
                            deleteImg($imageRoot . $filenameNew);
                        }

                        $response["status"] = 'success';
                        $response["url"] = URL_UPLOAD . $folder . $filenameNew;
                        $response["width"] = $width;
                        $response["height"] = $height;
                    } else {
                        $response["status"] = 'error';
                        $response["message"] = 'Essa imagem não possui o tamanho mínimo necessário que é de Largura: ' . $min_width . 'px e Altura: ' . $min_height . 'px.';
                    }
                }
            } else {
                $response["status"] = 'error';
                $response["message"] = 'Favor escolher entre as opções ' . implode(", ", $allowedExts) . ' de imagem!';
            }
        } else {
            $response["status"] = 'error';
            $response["message"] = 'Arquivo excede o tamanho máximo de ' . formatarBytes(MAX_SIZE);
        }
    } catch (Exception $e) {
        $response["status"] = 'error';
        $response["message"] = 'Algo deu errado, provavelmente o arquivo é grande para upload. Verifique upload_max_filesize, post_max_size e memory_limit em você php.ini';
    }
    if ($response["status"] == 'success') {
        salvarEvento('S', 'Arquivo enviado para o servidor com sucesso.', $response["message"] ?? null);
    } else {
        salvarEvento('E', 'Erro ao enviar arquivo para o servidor', $response["message"]);
    }
    return $response;
}

/**
 * Função que faz o upload arquivo para o servidor S3 na Amazon com a opção de 
 * cortar ou não a imagem. Também é possível limitar o tamanho do arquivo
 * 
 * @param $_FILE $file
 * @param string $folder
 * @param bool $imagem
 * @param bool $croppic
 * @param int $min_width
 * @param int $min_height
 * @return string
 */
function fazerUploadS3($file, $folder, $imagem = false, $croppic = false, $min_width = MIN_WIDTH, $min_height = MIN_HEIGHT) {
    $allowedExts = explode(";", EXTENSIONS);
    try {
        if ($file["size"] < MAX_SIZE) {
            $temp = explode(".", $file["name"]);
            $extension = strtolower(end($temp));
            if (!is_writable(ROOT_UPLOAD . $folder)) {
                $response["status"] = 'error';
                $response["message"] = 'Sem permissão no diretório';
                return $response;
            }
            if ((!$imagem) || ($imagem && in_array($extension, $allowedExts))) {
                if ($file["error"] > 0) {
                    $response["status"] = 'error';
                    $response["message"] = 'ERROR Return Code: ' . $file["error"];
                } else {
                    $filename = $file["tmp_name"];
                    if ($croppic) {
                        $filenameNew = "tmp_" . uniqid() . "." . $extension;
                    } else {
                        $filenameNew = uniqid() . "." . $extension;
                    }
                    if ($imagem) {
                        list($width, $height) = getimagesize($filename);
                    } else {
                        $width = 99999;
                        $height = 99999;
                    }
                    if ($width >= $min_width && $height >= $min_height) {

                        move_uploaded_file($filename, ROOT_UPLOAD . $folder . $filenameNew);

                        // <editor-fold desc="Enviar para S3 e depois apagar do disco local">
                        require_once(ROOT_SYS_INC . "aws/AwsS3.php");

                        $s3 = new AwsS3();
                        $ret_env = $s3->Enviar($folder . $filenameNew, ROOT_UPLOAD . $folder . $filenameNew);
                        if ($ret_env["status"]) {
                            // TO-DO: Excluir a imagem do diretório local, pois já está na Amazon
                            //unlink(ROOT_UPLOAD . $folder . $filenameNew);

                            $response["status"] = 'success';
                            $response["url"] = $ret_env["url"];
                            $response["width"] = $width;
                            $response["height"] = $height;
                        } else {
                            $response["status"] = 'error';
                            $response["message"] = 'Desculpa, mas não foi possível enviar esse arquivo, tente novamente e se o problema persistir, favor avisar ao administrador do sistema.';
                            salvarEvento('E', 'Erro ao enviar arquivo para S3', $ret_env["msg"]);
                        }
                        // </editor-fold>
                    } else {
                        $response["status"] = 'error';
                        $response["message"] = 'Essa imagem não possui o tamanho mínimo necessário que é de Largura: ' . $min_width . 'px e Altura: ' . $min_height . 'px.';
                    }
                }
            } else {
                $response["status"] = 'error';
                $response["message"] = 'Favor escolher entre as opções ' . implode(", ", $allowedExts) . ' de imagem!';
            }
        } else {
            $response["status"] = 'error';
            $response["message"] = 'Arquivo excede o tamanho máximo de ' . formatarBytes(MAX_SIZE);
        }
    } catch (Exception $e) {
        $response["status"] = 'error';
        $response["message"] = 'Algo deu errado, provavelmente o arquivo é grande para upload. Verifique upload_max_filesize, post_max_size e memory_limit em você php.ini. ' . $e->getMessage();
    }
    return $response;
}

/**
 * Função que corta a imagem de acordo com um $_POST
 * 
 * @param $_POST $post
 * @param string $imageRoot
 * @param string $imageUrl
 * @return string
 */
function cortarImagem($post, $imageRoot = ROOT_UPLOAD, $imageUrl = URL_UPLOAD) {
    $imgUrl = $post['imgUrl'];
    $imgInitW = $post['imgInitW'];
    $imgInitH = $post['imgInitH'];
    $imgW = $post['imgW'];
    $imgH = $post['imgH'];
    $imgY1 = $post['imgY1'];
    $imgX1 = $post['imgX1'];
    $cropW = $post['cropW'];
    $cropH = $post['cropH'];

    $pathinfo = pathinfo($imgUrl);
    $arrArq = explode(".", $imgUrl);
    $extension = $arrArq[count($arrArq) - 1];
    $arquivo_old = $pathinfo['filename'];
    $filename = str_replace("tmp_", "", $arquivo_old);
    $output_filenameRoot = $imageRoot . $filename;
    $output_filenameUrl = $imageUrl . $filename;

    $what = getimagesize($imgUrl);
    switch (strtolower($what['mime'])) {
        case 'image/png':
            $source_image = imagecreatefrompng($imgUrl);
            break;
        case 'image/jpeg':
            $source_image = imagecreatefromjpeg($imgUrl);
            break;
        case 'image/gif':
            $source_image = imagecreatefromgif($imgUrl);
            break;
        default:
            $response["status"] = 'error';
            $response["message"] = 'Tipo de imagem inválida';
            return $response;
            break;
    }
    if (!is_writable(dirname($output_filenameRoot))) {
        $response["status"] = 'error';
        $response["message"] = 'Sem permissão no diretório';
        return $response;
    } else {
        $cropped = imagecreatetruecolor($imgW, $imgH);
        imagealphablending($cropped, false);
        imagesavealpha($cropped, true);
        imagealphablending($source_image, true);
        ImageCopyResampled($cropped, $source_image, 0, 0, 0, 0, $imgW, $imgH, $imgInitW, $imgInitH);

        $final_image = imagecreatetruecolor($cropW, $cropH);
        imagealphablending($final_image, false);
        imagesavealpha($final_image, true);
        imagealphablending($cropped, true);
        ImageCopyResampled($final_image, $cropped, 0, 0, $imgX1, $imgY1, $cropW, $cropH, $cropW, $cropH);

        imagepng($final_image, $output_filenameRoot . '.' . $extension);
//imagejpeg($final_image, $output_filenameRoot . $type, 100);
        @unlink($imageRoot . $arquivo_old . '.' . $extension);

        $response["status"] = 'success';
        $response["url"] = $output_filenameUrl . '.' . $extension;
    }
    return $response;
}

/**
 * converte um tempo em duração mais específica para usuário
 * 
 * @param type $time
 * @return string
 */
function converterDuracao($time) {
    $w = floor($time / 86400 / 7);
    $d = floor($time / 86400 % 7);
    $h = floor($time / 3600 % 24);
    $m = floor($time / 60 % 60);
    $s = floor($time % 60);

    $retorno = '';

    if ($w > 0) {
        if ($w > 1)
            $retorno .= $w . ' semanas, ';
        else
            $retorno .= $w . ' semana, ';
    }
    if ($d > 0) {
        if ($d > 1)
            $retorno .= $d . ' dias, ';
        else
            $retorno .= $d . ' dia, ';
    }
    if ($h > 0) {
        if ($h > 1)
            $retorno .= $h . ' horas, ';
        else
            $retorno .= $h . ' hora, ';
    }
    if ($m > 0) {
        if ($m > 1)
            $retorno .= $m . ' minutos, ';
        else
            $retorno .= $m . ' minuto, ';
    }

    if ($s > 1)
        $retorno .= ' e ' . $s . ' segundos';
    else
        $retorno .= ' e ' . $s . ' segundos';

    return $retorno;
}

/**
 * converte um tempo em duração abreviada para usuário
 * @param type $time
 * @return string
 */
function formatarTempo($time) {
    $w = floor($time / 86400 / 7);
    $d = floor($time / 86400 % 7);
    $h = floor($time / 3600 % 24);
    $m = floor($time / 60 % 60);
    $s = floor($time % 60);

    $retorno = '';

    if ($w > 0) {
        if ($w > 1)
            $retorno .= $w . ' semanas, ';
        else
            $retorno .= $w . ' semana, ';
    }
    if ($d > 0) {
        $retorno .= $d . 'd ';
    }
    if ($h > 0) {
        $retorno .= $h . 'h ';
    }
    if ($m > 0) {
        $retorno .= $m . 'm ';
    }

    return $retorno;
}

/**
 * Gera um HTML com informações de uma mensagem específica no rodapé de uma tabela
 * 
 * @param string $mensagem
 * @return string
 */
function carregarRodapeTabela($mensagem) {
    $retorno = '';
    $retorno .= '<div class="col-sm-12" style="margin: 10px; float: none;">';
    $retorno .= '<p>' . $mensagem . '</p>';
    $retorno .= '</div>';
    return $retorno;
}

/**
 * Gera um HTML com informações de uma mensagem específica
 * 
 * @param string $tipo
 * @param string $mensagem
 * @param int $col
 * @return string
 */
function carregarMensagem($tipo, $mensagem, $col = 10, $voltar = true, $marginBottom = '20px') {
    $retorno = '';
    switch ($tipo) {
        case 'E':
            $icone = 'fa-exclamation-circle';
            $class = 'alert-danger';
            $titulo = 'Atenção!';
            break;
        case 'A':
            $icone = 'fa-exclamation-triangle ';
            $class = 'alert-warning';
            $titulo = 'Aviso!';
            break;
        case 'S':
            $icone = 'fa-check';
            $class = 'alert-success';
            $titulo = 'Sucesso!';
            break;
        case 'I':
            $icone = 'fa-info-circle';
            $class = 'alert-info';
            $titulo = 'Informação!';
            break;
        default:
            $icone = 'fa-times';
            $class = 'alert-info';
            $titulo = 'Informação!';
            break;
    }

    $retorno .= '<div class="col-sm-' . $col . '" style="margin: auto; float: none;">';
    $retorno .= '<div class="alert alert-block ' . $class . '" style="margin-bottom:' . $marginBottom . '">';
    $retorno .= '<p><strong class="bigger-150"><i class="ace-icon fa ' . $icone . '"></i> ' . $titulo . '</strong></p>';
    $retorno .= '<p>' . $mensagem . '</p>';
    if ($voltar) {
        $retorno .= '<p><button onClick="history.go(-1);return true;" class="btn btn-info"><i class="ace-icon fa fa-arrow-left bigger-110"></i> Voltar</button></p>';
    }
    $retorno .= '</div>';
    $retorno .= '</div>';
    return $retorno;
}

/**
 * Gera um HTML com informações de um alert
 * 
 * @param string $tipo
 * @param string $mensagem
 * @param int $col
 * @return string
 */
function carregarAlerta($tipo, $mensagem, $col = 10) {
    $alert = '';
    switch ($tipo) {
        case 'E':
            $icone = 'fa-exclamation-circle';
            $class = 'alert-danger';
            $titulo = 'Atenção!';
            break;
        case 'A':
            $icone = 'fa-exclamation-triangle ';
            $class = 'alert-warning';
            $titulo = 'Aviso!';
            break;
        case 'S':
            $icone = 'fa-check';
            $class = 'alert-success';
            $titulo = 'Sucesso!';
            break;
        case 'I':
            $icone = 'fa-info-circle';
            $class = 'alert-info';
            $titulo = 'Informação!';
            break;
        default:
            $icone = 'fa-times';
            $class = 'alert-info';
            $titulo = 'Informação!';
            break;
    }

    $alert .= '<div class="col-sm-' . $col . ' alert ' . $class . ' center" style="margin:10px auto; float:none;">';
    $alert .= ' <button type="button" class="close" data-dismiss="alert"><i class="ace-icon fa fa-times"></i></button>';
    $alert .= ' <strong><i class="ace-icon fa ' . $icone . '"></i> ' . $titulo . ' </strong>' . $mensagem . '<br>';
    $alert .= '</div>';
    return $alert;
}

/**
 * Transforma o tamanho de uma arquivo de bytes para um mais legível
 * 
 * @param type $size
 * @param type $precision
 * @return type
 */
function formatarBytes($size, $precision = 2) {
    $base = log($size, 1024);
    $suffixes = array('b', 'Kb', 'Mb', 'Gb', 'Tb');
    $valor = GF::trocarPonto(round(pow(1024, $base - floor($base)), $precision));
    return $valor . ' ' . $suffixes[floor($base)];
}

/**
 * Calcular o tamanho de um diretório
 * 
 * @param string $dir
 * @return int
 */
function foldersize($dir) {
    $count_size = 0;
    $count = 0;
    $dir_array = scandir($dir);
    foreach ($dir_array as $key => $filename) {
        if ($filename != ".." && $filename != ".") {
            if (is_dir($dir . "/" . $filename)) {
                $new_foldersize = foldersize($dir . "/" . $filename);
                $count_size = $count_size + $new_foldersize;
            } else if (is_file($dir . "/" . $filename)) {
                $count_size = $count_size + filesize($dir . "/" . $filename);
                $count++;
            }
        }
    }

    return $count_size;
}

/**
 * Calcula o valor correspondente a porcentagem de um número
 * Função de porcentagem: Quanto é X% de total?
 * 
 * @param double $porcentagem
 * @param double $total
 * @return double
 */
function porcentagem_xn($porcentagem, $total) {
    return ( $porcentagem / 100 ) * $total;
}

/**
 * Calcula o percentual de um número em relação ao total
 * Função de porcentagem: parcial é X% de total
 * 
 * @param double $parcial
 * @param double $total
 * @return double
 */
function porcentagem_nx($parcial, $total) {
    $resultado = 0;
    if ($total > 0)
        $resultado = ( $parcial * 100 ) / $total;
    return $resultado;
}

/**
 * Calcula o total de um percentual de um número
 * Função de porcentagem: parcial é percentual de X
 * 
 * @param double $parcial
 * @param double $porcentagem
 * @return double
 */
function porcentagem_nnx($parcial, $porcentagem) {
    return ( $parcial / $porcentagem ) * 100;
}

/**
 * Comprime uma imagem com a qualidade desejada
 * 
 * @param string $source
 * @param string $destination
 * @param int $quality
 * @return string
 */
function compress($source, $destination, $quality) {
    $info = getimagesize($source);
    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source);
    elseif ($info['mime'] == 'image/gif')
        $image = imagecreatefromgif($source);
    elseif ($info['mime'] == 'image/png')
        $image = imagecreatefrompng($source);
    imagejpeg($image, $destination, $quality);
    return $destination;
}

/**
 * faz uma consulta no banco de dados através dos parâmentros passados, retornando os valores agrupados por virgula.
 * 
 * @param string $group
 * @param string $tabela
 * @param string $chave
 * @param string $valor
 * @return string
 */
function formatarGroupConcat($group, $tabela, $chave, $valor) {
    $retorno = '';
    try {
        $mysql = new GDbMysql();
        $mysql->execute("SELECT GROUP_CONCAT(" . $valor . ") FROM " . $tabela . " WHERE " . $chave . " IN (" . $group . ")");
        if ($mysql->fetch()) {
            $retorno = $mysql->res[0];
        }
        $mysql->close();
    } catch (GDbException $e) {
        echo $e->getError();
    }
    return $retorno;
}

/**
 * Gerar script para página de lista carregado por uma lov
 * 
 * @param string $campo
 */
function gerarScriptStyleLista($campo) {
    $script = '';
    $script .= '<script type="text/javascript">';
    $script .= 'jQuery(document).ready(function () {';
    $script .= '    jQuery(".formFiltros select").change(function () {';
    $script .= '        dt_dados.ajax.reload();';
    $script .= '    });';
    $script .= '});';
    $script .= 'function __selecionar(codigo, identificador, valor) {';
    $script .= '    jQuery.gDisplay.loadStart("HTML");';
    $script .= '    parent.jQuery("#' . $campo . '").val(codigo);';
    $script .= '    parent.jQuery("#txt_cod_' . $campo . '").val(identificador);';
    $script .= '    parent.jQuery("#txt_val_' . $campo . '").val(valor);';
    $script .= '    parent.jQuery("#txt_cod_' . $campo . '").removeClass("erro_lov");';
    $script .= '    closeColorbox();';
    $script .= '    return false;';
    $script .= '}';
    $script .= '</script>';
    echo $script;
}

/**
 * Gerar script para página de lista carregado por uma lov
 * 
 * @param string $campo
 */
function gerarScriptStyleListaMult($campo) {
    $script = '';
    $script .= '<script type="text/javascript">';
    $script .= 'jQuery(document).ready(function () {';
    $script .= '    jQuery(".formFiltros select").change(function () {';
    $script .= '        dt_dados.ajax.reload();';
    $script .= '    });';
    $script .= '    jQuery("#checkTodos").click(function () { ';
    $script .= '        jQuery(".checkLista").prop("checked", jQuery(this).prop("checked"));';
    $script .= '    });';
    $script .= '});';
    $script .= 'function __confirmar(funcao) {';
    $script .= '    jQuery("input[type=search]").val("");';
    $script .= '    dt_dados.search("").draw();';
    $script .= '    var codigo = "";';
    $script .= '    jQuery("#dt_dados .checkLista").each(function(){ ';
    $script .= '        if (this.checked) { ';
    $script .= '             codigo += jQuery(this).val() + ",";';
    $script .= '        }';
    $script .= '    });';
    $script .= '    codigo = codigo.substr(0, (codigo.length - 1)); console.log(codigo);';
    $script .= '    jQuery.gDisplay.loadStart("HTML");';
    $script .= '    parent.jQuery("#' . $campo . '").val(codigo);';
    $script .= '    eval(funcao);';
    $script .= '    closeColorbox();';
    $script .= '    return false;';
    $script .= '}';
    $script .= '</script>';
    echo $script;
}

/**
 * Carregar html para paginação com links
 * 
 * @param int $count
 * @param int $page
 * @param int $rp
 * @return string
 */
function carregarPaginacao($count, $page = 1, $rp = 10) {
    $retorno = '';

    $retorno .= '<ul class="pagination pull-right" style="margin:0;">';
    $pages = $count / $rp;
    $pages = ceil($pages);
    $pages = ($pages == 0) ? 1 : $pages;
    if ($page == 1) {
        $retorno .= '     <li class="disabled"><a>Anterior</a></li>';
    } else {
        $retorno .= '     <li><a class="__pointer" onclick="__atualizar(' . ($page - 1) . ');">Anterior</a></li>';
    }
    for ($i = 1; $i <= $pages; $i++) {
        $class = '';
        if ($page == $i) {
            $class = 'active';
        }
        $retorno .= '      <li class="' . $class . '"><a class="__pointer" onclick="__atualizar(' . $i . ');">' . $i . '</a></li>';
    }
    if ($page == $pages) {
        $retorno .= '      <li class="disabled"><a>Próximo</a></li>';
    } else {
        $retorno .= '      <li><a class="__pointer" onclick="__atualizar(' . ($page + 1) . ');">Próximo</a></li>';
    }
    $retorno .= '</ul>';

    return $retorno;
}

/**
 * verifica se existe a chave no array e retorna o valor
 * 
 * @param array $array
 * @param string $chave
 * @return string
 */
function seExisteChave($array, $chave) {
    if (@array_key_exists($chave, $array)) {
        return $array[$chave];
    } else {
        return '--';
    }
}

/**
 * Calcula o percentual de desconto baseando-se no valor original e promocional
 * 
 * @param decimal $original
 * @param decimal $promocional
 * @return decimal
 */
function calcularPercentualDesconto($original, $promocional) {
    $ret = 0;
    if ($original > 0) {
        $ret = 100 - round(($promocional / $original) * 100);
    }
    return $ret;
}

/**
 * Retorna o primeiro dia do mês atual
 * 
 * @param bool $brasil
 * @return string
 */
function buscarPrimeiroDiaMes($brasil = true) {
    return ($brasil) ? "01" . "/" . date('m') . "/" . date('Y') : date('Y') . "-" . date('m') . "-" . "01";
}

/**
 * Retorna o último dia do mês atual
 * 
 * @param bool $brasil
 * @return string
 */
function buscarUltimoDiaMes($brasil = true) {
    $mes = date('m');
    $ano = date("Y");
    $ultimo_dia = date("t", mktime(0, 0, 0, $mes, '01', $ano));
    return ($brasil) ? $ultimo_dia . "/" . date('m') . "/" . date('Y') : date('Y') . "-" . date('m') . "-" . $ultimo_dia;
}

/**
 * Retorna a data de amanhã
 * 
 * @return string
 */
function buscarDataAmanha() {
    $date = date('m-d-Y');
    $date1 = str_replace('-', '/', $date);
    return date('d/m/Y', strtotime($date1 . "+1 days"));
}

function buscarDataAnterior($dias) {
    $date = date('m-d-Y');
    $date1 = str_replace('-', '/', $date);
    return date('d/m/Y', strtotime($date1 . "-" . $dias . " days"));
}

/**
 * Carregar caixa de título para o site com opção para exibir um alerta ao lado
 * 
 * @param string $imagem
 * @param string $titulo
 * @param string $info
 * @return string
 */
function carregarTitulo($imagem, $titulo, $info = false) {
    $html = '';
    $html .= '<div class="row" id="div_' . $titulo . '">';
    $html .= '  <div class="' . (($info) ? 'col-lg-5 col-md-12' : 'col-lg-12') . '">';
    $html .= '      <div class="caixa_titulo">';
    $html .= '          <div class="icone hidden-xs hidden-sm" style="background-image:url(' . $imagem . ');"></div>';
    $html .= '          <div class="texto">' . $titulo . '</div>';
    $html .= '      </div>';
    $html .= '  </div>';
    if ($info) {
        $html .= '<div class="col-lg-7 col-md-12" style="margin-bottom:30px !important;">';
        $html .= '  <div class="alert alert-warning alert-dismissible caixa_alerta" role="alert">';
        $html .= '      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>';
        $html .= '      <i class="fa fa-info-circle" aria-hidden="true"></i>' . $info;
        $html .= '  </div>';
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Carregar caixa de título para o site com opção para exibir a quantidade de rregistros da lista
 * 
 * @param string $imagem
 * @param string $titulo
 * @param string $lista
 * @return string
 */
function carregarTituloLista($imagem, $titulo, $lista) {
    $html = '';
    $html .= '<div class="row" id="div_' . $titulo . '">';
    $html .= '  <div class="col-lg-5 col-md-6">';
    $html .= '      <div class="caixa_titulo">';
    $html .= '          <div class="icone hidden-xs hidden-sm" style="background-image:url(' . $imagem . ');"></div>';
    $html .= '          <div class="texto">' . $titulo . '</div>';
    $html .= '      </div>';
    $html .= '  </div>';
    $html .= $lista;
    $html .= '</div>';
    return $html;
}

/**
 * Formatar os estados com seus respectivos nomes
 * 
 * @param string $arr Ex: SE,BA,SP,MG,PA
 * @return string
 */
function formatarEstados($arr) {
    global $__arrayEstados;
    $arrEstados = array();
    $arrTemp = explode(",", $arr);
    if (count($arrTemp)) {
        foreach ($arrTemp as $sigla) {
            $arrEstados[] = $__arrayEstados[$sigla];
        }
    }
    return implode(", ", $arrEstados);
}

/**
 * Formata o texto retirando os caracteres de bloco de notas
 * 
 * @param string $valor
 * @return string
 */
function formatarCaracteresTXT($valor) {
    return str_replace(array("\n", "\t", "\r"), '', $valor);
}

/**
 * Formata o texto trocando a quebra de linha por <br>
 * 
 * @param string $valor
 * @return string
 */
function formatarQuebraLinhaTXT($valor) {
    return str_replace(array("\n"), '<br/>', $valor);
}

/**
 * Formata o texto trocando o espaço em html por espaço em branco
 * 
 * @param string $valor
 * @return string
 */
function formatarEspacosTXT($valor) {
    return str_replace('&nbsp;', ' ', $valor);
}

/**
 * Formata se o valor for 0 para a palavra Grátis
 * 
 * @param string $valor
 * @return string
 */
function formatarGratis($valor) {
    if ($valor == "R$ 0,00") {
        return 'Grátis';
    } else {
        return $valor;
    }
}

/**
 * Retorna qual é a extensão do arquivo
 * 
 * @param string $arquivo
 * @return string
 */
function getExtensaoArquivo($arquivo) {
    return pathinfo($arquivo, PATHINFO_EXTENSION);
}

/**
 * Retorna qual é nome do arquivo
 * 
 * @param string $arquivo
 * @return string
 */
function getNomeArquivo($arquivo) {
    return pathinfo($arquivo, PATHINFO_FILENAME);
}

function girarImagem($folder, $filename, $graus = 90) {
    criarArquivoTemp($folder, $filename);

    ini_set('memory_limit', '512M');
    GF::carregarLib(array("imagem"));

    $src = ROOT_UPLOAD . 'tmp/' . $filename;

    $img = new imaging();
    $img->set_quality(100);
    $img->set_img($src);
    $img->rotate_img($graus);

    enviarArquivoTemp($folder, $filename);
}

function carregarGraficoPizza($tipo) {
    $mysql = new GDbMysql();
    if ($tipo == 'autorizacoes') {
        global $__arrayStatusMedicamentoSimulacao;
        $arrStatus = $mysql->executeCombo("SELECT ms_cha_status, COUNT(med_int_codigo) FROM medicamento_simulacao GROUP BY ms_cha_status;");
        $grafico = 'var data = [';
        global $__arrayCoresStatus;
        if (count($arrStatus)) {
            foreach ($arrStatus as $status => $qtd) {
                $grafico .= '   {label: "' . $__arrayStatusMedicamentoSimulacao[$status] . '", data: ' . $qtd . ', color: "' . $__arrayCoresStatus[$status] . '"},';
            }
        }
        $grafico .= '];';
    }
    return $grafico;
}

/**
 * Formata a string permitindo somente números
 * 
 * @param string $str
 * @return string
 */
function formatarSomenteNumeros($str) {
    return preg_replace("/[^0-9]/", "", $str);
}

/**
 * Verifica se o arquivo passado existe e dar um include, senão existir dar um include na página ops.php
 * 
 * @param string $arq
 * @param bool $site Se for o mesmo ops para o site
 */
function ifIncludeOnce($arq, $site = false) {
    if (trim($arq) != '') {
        if (file_exists($arq)) {
            include_once($arq);
        } else {
            if ($site)
                require_once(__DIR__ . "/../ops.php");
            else
                require_once(__DIR__ . "/../ops.php");
        }
    } else
        require_once(__DIR__ . "/../ops.php");
}

/**
 * Busca o código do usuário de acordo com a sessão que está aberta;
 * @return int
 */
function getSessao() {
    $mysql = new GDbMysql();
    return $mysql->executeValue("SELECT usu_int_codigo FROM usuario WHERE usu_var_sessao = ?;", array("s", session_id()));
}

/**
 * Busca o código de ssessão de acordo com usuário passado;
 * @return int
 */
function getSessaoByUsuario($usu_int_codigo) {
    $mysql = new GDbMysql();
    return $mysql->executeValue("SELECT usu_var_sessao FROM usuario WHERE usu_int_codigo = ?;", array("i", $usu_int_codigo));
}

/**
 * Grava no banco de dados, o codigo da sessão e a data e hora do ultimo acesso do usuário;
 * 
 * @param int $usu_int_codigo
 */
function setSessao($usu_int_codigo, $sair = false) {
    $mysql = new GDbMysql();
    if (isset($usu_int_codigo)) {
        if ($sair) {
            $mysql->execute("UPDATE usuario SET usu_var_sessao = NULL, usu_dti_ultimo = CURRENT_TIMESTAMP WHERE usu_int_codigo = ?;", array("i", $usu_int_codigo), false);
        } else {
            $mysql->execute("UPDATE usuario SET usu_var_sessao = ?, usu_dti_ultimo = CURRENT_TIMESTAMP WHERE usu_int_codigo = ?;", array("si", session_id(), $usu_int_codigo), false);
        }
        global $__arrayNaoGravarAcesso;
        if (!in_array($_SERVER["REQUEST_URI"], $__arrayNaoGravarAcesso)) {
            $mysql->execute("INSERT INTO acesso (ace_dti_criacao, ace_int_usuario, ace_var_ip, ace_var_sessao, ace_var_server, ace_var_url, ace_txt_request, ace_var_agent, ace_txt_json) VALUES (NOW(),?,?,?,?,?,?,?,?);", array("isssssss", $usu_int_codigo, getClientIP(), session_id(), $_SERVER["SERVER_ADDR"], $_SERVER["REQUEST_URI"], json_encode($_REQUEST), $_SERVER["HTTP_USER_AGENT"], json_encode($_SERVER)), false);
        }
    }
}

/**
 * Buscar o Ip do cliente
 * 
 * @return string
 */
function getClientIP() {
    if (array_key_exists('HTTP_X_FORWARDED_FOR', $_SERVER)) {
        return $_SERVER["HTTP_X_FORWARDED_FOR"];
    } else if (array_key_exists('REMOTE_ADDR', $_SERVER)) {
        return $_SERVER["REMOTE_ADDR"];
    } else if (array_key_exists('HTTP_CLIENT_IP', $_SERVER)) {
        return $_SERVER["HTTP_CLIENT_IP"];
    }
    return '0.0.0.0';
}

/**
 * Gera o Certificado do candidato com base na avaliação e inscrição
 * 
 * @param int $ava_int_codigo
 * @param int $ins_int_codigo 
 * @param int $mod_int_codigo  
 * @return array
 * @throws Exception
 */
function gerarCertificado($ava_int_codigo, $ins_int_codigo, $mod_int_codigo = false) {
    GF::import(array("avaliacao", "inscricao"));
    $arquivo = '';

    $avaliacao = new Avaliacao();
    $avaliacao->setAva_int_codigo($ava_int_codigo);
    $avaliacaoDao = new AvaliacaoDao();
    $avaliacao = $avaliacaoDao->selectById($avaliacao);
    if (!is_null($avaliacao->getAva_var_descricao()) || $ava_int_codigo == 0) {
        $inscricao = new Inscricao();
        $inscricao->setIns_int_codigo($ins_int_codigo);
        $inscricaoDao = new InscricaoDao();
        $inscricao = $inscricaoDao->selectById($inscricao);
        if (!is_null($inscricao->getIns_var_identificador()) || $ins_int_codigo == 0) {

            if ($mod_int_codigo != false) {
                $modelo = new Modelo();
                $modelo->setMod_int_codigo($mod_int_codigo);
                $modeloDao = new ModeloDao();
                $modelo = $modeloDao->selectById($modelo);
                $nomeArquivo = 'teste';
            } else {
                $modelo = $avaliacao->getModelo();
                $nomeArquivo = uniqid();
            }
            $chave = md5($nomeArquivo);

            GF::carregarLib(array("gd-text", "phpqrcode", "imagem", "fpdf17"));

            $arquivoModelo = formataArquivoURL('modelo', $modelo->getMod_var_frente(false));
            $configuracoes = $modelo->getMod_txt_coordenadas();
            $param = explode("||", $configuracoes);

            try {
                require_once(ROOT_SYS_INC . "aws/AwsS3.php");
                $s3 = new AwsS3();
                $ret_bai = $s3->Baixar('modelo/' . $arquivoModelo, ROOT_UPLOAD . 'modelo/' . $arquivoModelo);
                if ($ret_bai["status"]) {
                    if (is_file(ROOT_UPLOAD . 'modelo/' . $arquivoModelo)) {
                        $extModelo = pathinfo(ROOT_UPLOAD . 'modelo/' . $arquivoModelo, PATHINFO_EXTENSION);
                        switch (strtoupper($extModelo)) {
                            case 'PNG':
                                $img = imagecreatefrompng(ROOT_UPLOAD . 'modelo/' . $arquivoModelo);
                                break;
                            case 'JPG':
                            case 'JPEG':
                                $img = imagecreatefromjpeg(ROOT_UPLOAD . 'modelo/' . $arquivoModelo);
                                break;
                            case 'GIF':
                                $img = imagecreatefromgif(ROOT_UPLOAD . 'modelo/' . $arquivoModelo);
                                break;
                            default:
                                break;
                        }
                        @unlink(ROOT_UPLOAD . 'modelo/' . $arquivoModelo);

                        $box = new Box($img);
                        if ($nomeArquivo == 'teste') {
                            $box->enableDebug();
                        }
                        $box->setFontColor(new Color(0, 0, 0));
                        $box->setLineHeight(1.5);
                        $box->setTextAlign('left', 'top');

                        foreach ($param as $value) {
                            $dados = explode(";", $value);
                            $n = $dados[0]; // nome
                            $v = $dados[1]; // visible
                            $x = $dados[2]; // left
                            $y = $dados[3]; // top
                            $w = $dados[4]; // width
                            $h = $dados[5]; // height
                            $s = $dados[6]; // size 
                            $a = $dados[7]; // align 
                            if ($v == 'S') { // se for para exibir o campo
                                switch ($n) {
                                    case 'QRCode':
                                        // <editor-fold desc="QR-Code">
                                        $nomeQrCode = uniqid();
                                        $link = URL_SYS . 'certificado/' . $chave . '/';
                                        QRcode::png($link, ROOT_UPLOAD . 'certificado/' . $nomeQrCode . '.png', QR_ECLEVEL_L, $s);
                                        $qrcode = imagecreatefrompng(ROOT_UPLOAD . 'certificado/' . $nomeQrCode . '.png');

                                        imagealphablending($img, false);
                                        imagesavealpha($img, true);
                                        imagecopymerge($img, $qrcode, $x, $y, 0, 0, $w, $h, 100);
                                        imagedestroy($qrcode);
                                        unlink(ROOT_UPLOAD . 'certificado/' . $nomeQrCode . '.png');
// </editor-fold>
                                        break;
                                    default:
                                        $box->setFontFace(ROOT_GENESIS . 'font/arial.ttf');
                                        $box->setFontSize($s);
                                        $box->setBox($x, $y, $w, $h);
                                        switch ($a) {
                                            case "E":
                                                $box->setTextAlign('left', 'center');
                                                break;
                                            case "C":
                                                $box->setTextAlign('center', 'center');
                                                break;
                                            case "D":
                                                $box->setTextAlign('right', 'center');
                                                break;
                                            default:
                                                break;
                                        }
                                        $box->draw(getDadoCertificado($avaliacao, $inscricao, $modelo, $n));
                                        break;
                                }
                            }
                        }
                        // <editor-fold desc="PDF">
                        $pdf = new PDF_MemImage('l');
                        $pdf->SetMargins(0, 0);
                        $pdf->GDImage($img, null, null, 297, 210);
                        $pdf->Output(ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.pdf', 'F');

                        $s3 = new AwsS3();
                        $ret_env = $s3->Enviar('certificado/' . $nomeArquivo . '.pdf', ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.pdf');
                        if ($ret_env["status"]) {
                            switch (strtoupper($extModelo)) {
                                case 'PNG':
                                    imagepng($img, ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.png');
                                    $arquivo = $nomeArquivo . '.png';
                                    break;
                                case 'JPG':
                                case 'JPEG':
                                    imagejpeg($img, ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.jpg');
                                    $arquivo = $nomeArquivo . '.jpg';
                                    break;
                                case 'GIF':
                                    imagegif($img, ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.gif');
                                    $arquivo = $nomeArquivo . '.gif';
                                    break;
                                default:
                                    throw new Exception("Extensão do arquivo modelo inválida");
                                    break;
                            }
                            $ret_env = $s3->Enviar('certificado/' . $arquivo, ROOT_UPLOAD . 'certificado/' . $arquivo);
                            if ($ret_env["status"]) {
                                $return["status"] = true;
                                $return["msg"] = 'Geração do certificado realizada com sucesso!';
                                $return["arquivo"] = $arquivo;
                                $return["chave"] = $chave;
                            }
                            @unlink(ROOT_UPLOAD . 'certificado/' . $arquivo);
                        } else {
                            throw new Exception("Desculpa, mas não foi possível enviar esse arquivo, tente novamente e se o problema persistir, favor avisar ao administrador do sistema.");
                        }
                        @unlink(ROOT_UPLOAD . 'certificado/' . $nomeArquivo . '.pdf');
                        // </editor-fold>
                    } else {
                        throw new Exception("O modelo do certificado está inválido");
                    }
                } else {
                    throw new Exception("O modelo do certificado está inválido S3. " . $ret_bai["msg"]);
                }
            } catch (Exception $e) {
                $return["status"] = false;
                $return["msg"] = $e->getMessage();
                $return["arquivo"] = null;
                $return["chave"] = null;
                salvarEvento('E', $e->getMessage(), $e->getTraceAsString());
            }
        } else {
            $return["status"] = false;
            $return["msg"] = 'Não foi encontrada essa inscrição.';
            $return["arquivo"] = null;
            $return["chave"] = null;
        }
    } else {
        $return["status"] = false;
        $return["msg"] = 'Não foi encontrada essa avaliação.';
        $return["arquivo"] = null;
        $return["chave"] = null;
    }
    return $return;
}

/**
 * Trata uma lista de operações executadas com sucesso e/ou com erros, 
 * retornando um objeto compatível com a exibição do alert personalizado
 * 
 * @param array $arrLista
 * @param string $msgSucPlu
 * @param string $msgSucSin
 * @param string $msgErrPlu
 * @param string $msgErrSin
 * @param string $ops
 * @param boolean $botaoOcultarExibir Default true
 * @return string
 */
function tratarMensagemLote($arrLista, $msgSucPlu, $msgSucSin, $msgErrPlu, $msgErrSin, $ops, $botaoOcultarExibir = true) {
    $msg = '';
    $btn = ($botaoOcultarExibir) ? '<a onclick="verListaSucessosErros();" class="btnOcultarExibir __hover">Exbir/Ocultar Detalhes</a><br/>' : '';
    if (isset($arrLista[true]) && is_array($arrLista[true]) && count($arrLista[true])) {
        if (count($arrLista[true]) > 1)
            $msg = count($arrLista[true]) . ' ' . $msgSucPlu . '<br/>';
        else
            $msg = count($arrLista[true]) . ' ' . $msgSucSin . '<br/>';
        $msg .= $btn;
        $msg .= '<ul class="listaSucessosErros listaSucessos" style="' . ($botaoOcultarExibir ? 'display: none;' : '') . '">';
        foreach ($arrLista[true] as $sucesso) {
            $msg .= '<li><i class="ace-icon fa fa-check bigger-110 blue-dark"></i> ' . $sucesso . '</li>';
        }
        $msg .= '</ul>';
        if (isset($arrLista[false]) && is_array($arrLista[false]) && count($arrLista[false])) {
            $msg .= '<br/>';
            if (count($arrLista[false]) > 1)
                $msg .= count($arrLista[false]) . ' ' . $msgErrPlu . '<br/>';
            else
                $msg .= count($arrLista[false]) . ' ' . $msgErrSin . '<br/>';
            $msg .= $btn;
            $msg .= '<ul class="listaSucessosErros listaErros" style="' . ($botaoOcultarExibir ? 'display: none;' : '') . '">';
            foreach ($arrLista[false] as $erro) {
                $msg .= '<li><i class="ace-icon fa fa-times bigger-110 red"></i> ' . $erro . '</li>';
            }
            $msg .= '</ul>';
        }
        $return["status"] = true;
        $return["msg"] = $msg;
    } else {
        $return["status"] = false;
        if (isset($arrLista[false]) && is_array($arrLista[false]) && count($arrLista[false])) {
            if (count($arrLista[false]) > 1)
                $msg = count($arrLista[false]) . ' ' . $msgErrPlu . '<br/>';
            else
                $msg = count($arrLista[false]) . ' ' . $msgErrSin . '<br/>';
            $msg .= $btn;
            $msg .= '<ul class="listaSucessosErros listaErros" style="' . ($botaoOcultarExibir ? 'display: none;' : '') . '">';
            foreach ($arrLista[false] as $erro) {
                $msg .= '<li><i class="ace-icon fa fa-times bigger-110 red"></i> ' . $erro . '</li>';
            }
            $msg .= '</ul>';
            $return["msg"] = $msg;
        } else {
            $return["msg"] = "Ops, " . $ops;
        }
    }
    return $return;
}

/**
 * Substitui as palavras chaves pelos valores
 * 
 * @param type $txt
 * @param type $parametros
 * @return type
 */
function substituirParametros($txt, $parametros) {
    foreach ($parametros as $key => $value) {
        $txt = str_replace($key, $value, $txt);
    }
    return $txt;
}

/**
 * 
 * @param Avaliacao $avaliacao
 * @param Inscricao $inscricao
 * @param Modelo $modelo
 * @param string $n
 * @return string
 */
function getDadoCertificado($avaliacao, $inscricao, $modelo, $n) {
    $retorno = '';

    switch ($n) {
        case 'Texto':
            if ($avaliacao->getAva_int_codigo() == 0 && $inscricao->getIns_int_codigo() == 0) {
                $nome = getUsuarioSessao()->getUsu_var_nome();
                $cpf = '012.345.678-90';
                $registro = 'DF-012345';
                $dataAvaliacao = date("d/m/Y");
                $uf = 'DF';
            } else {
                $nome = $inscricao->getUsuario()->getUsu_var_nome();
                $cpf = $inscricao->getIns_var_cpf();
                $uf = $inscricao->getIns_cha_uf();
                $registro = $inscricao->getIns_var_registro();
                $dataAvaliacao = GF::formatarData($avaliacao->getAva_dti_inicio_prova(), false);
            }

            $parametros["#NOME#"] = strtoupper($nome);
            $parametros["#UF#"] = strtoupper($uf);
            $parametros["#CPF#"] = formatarCpf($cpf);
            $parametros["#REGISTRO#"] = $registro;
            $parametros["#DATA#"] = date("d/m/Y");
            $parametros["#DATAEXT#"] = dataExtenso();
            $parametros["#DATAAVALIACAO#"] = $dataAvaliacao;

            $retorno = substituirParametros($modelo->getMod_txt_texto(), $parametros);
            break;
        case 'Nome':
            if ($avaliacao->getAva_int_codigo() == 0 && $inscricao->getIns_int_codigo() == 0)
                $retorno = getUsuarioSessao()->getUsu_var_nome();
            else
                $retorno = $inscricao->getUsuario()->getUsu_var_nome();
            break;
        case 'Assinatura':
            $retorno = buscarParametro("ASSINATURA_CERTIFICADO", "Conselho Federal de Contabilidade");
            break;
        case 'Data':
            $cidade = buscarParametro("CIDADE_CERTIFICADO");
            $cidade = (seNuloOuVazio($cidade) ? 'Brasília-DF' : $cidade);
            $retorno = GF::dataExtenso($cidade . ', ', 'now', false);
            break;
        default:
            break;
    }
    return $retorno;
}

function dataExtenso($time = 'now') {
    $hoje = strtotime($time);
    $i = getdate($hoje); // Consegue informações data/hora
    $data = $i["mday"]; //Representação numérica do dia do mês (1 a 31)
    $dia = $i["wday"]; // representação numérica do dia da semana com 0 (para Domingo) a 6 (para Sabado)
    $mes = $i["mon"]; // Representação numérica de um mês (1 a 12)
    $ano = $i["year"]; // Ano com 4 digitos, lógico, né?
    $data = str_pad($data, 2, "0", STR_PAD_LEFT); // só para colocar um zerinho à esquerda caso seja de 1 à 9, sacou?
    $nomemes = array("", "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro");
    return "$data de {$nomemes[$mes]} de $ano";
}

/** Exibe uma legenda em HTML para informar as respostas corretas e erradas da correçao da prova
 * 
 */
function loadLegenda() {
    $html = '';
    $html .= '<div class="legenda">';
    $html .= '  <h5><i class="ace-icon fa fa-list"></i> Legenda</h5>';
    $html .= '  <ul class="listaLegenda">';
    $html .= '      <li class="alternativaCorreta acertou">Resposta Correta</li>';
    $html .= '      <li class="alternativaCorreta">Alternativa Correta</li>';
    $html .= '      <li class="alternativaCorreta errou">Resposta Errada</li>';
    $html .= '      <li class="alternativaCorreta anulada">Questão Anulada</li>';
    $html .= '  </ul>';
    $html .= '</div>';
    return $html;
}

function carregarLegenda($arr) {
    $html = '';
    $html .= '<div class="col-12 col-md-6 col-lg-4 col-xl-3 mt-4 tabelaLegenda">';
    $html .= '<div class="row">';
    $html .= '<table class="table table-responsive table-striped">';
    $html .= '<thead><tr><th colspan="2">Legenda</th></tr></thead>';
    $html .= '<tbody>';
    foreach ($arr as $key => $value) {
        $html .= '<tr><th width="20%">' . $key . '</th><td width="80%">' . $value . '</td></tr>';
    }
    $html .= '</tbody>';
    $html .= '</table>';
    $html .= '</div>';
    $html .= '</div>';
    return $html;
}

/**
 * Buscar o link de endereço do arquivo em pdf do certificado
 * 
 * @param string $arquivo
 * @return string
 */
function buscarPdfCertificado($arquivo) {
    $retorno = $arquivo;
    if (!seNuloOuVazio($arquivo)) {
        $nome = pathinfo($arquivo, PATHINFO_FILENAME);
        $retorno = URL_UPLOAD . 'certificado/' . $nome . '.pdf';
    }
    return $retorno;
}

/**
 * Busca a quantidade de notificações dessa prova
 * 
 * @param int $pro_int_codigo
 * @return int
 */
function buscarQtdNotificacoes($pro_int_codigo) {
    $mysql = new GDbMysql();
    return $mysql->executeValue("SELECT COUNT(not_int_codigo) FROM notificacao WHERE pro_int_codigo = ?", array("i", $pro_int_codigo));
}

/**
 * Cria um array com números sequenciais do início ao fim
 * 
 * @param int $inicio
 * @param int $fim
 * @return array
 */
function createArrayNumeros($inicio, $fim) {
    $arr = array();
    for ($i = $inicio; $i <= $fim; $i++) {
        $arr[$i] = $i;
    }
    return $arr;
}

function minifierHtml($code) {
    $search = array(
// Remove whitespaces after tags 
        '/\>[^\S ]+/s',
// Remove whitespaces before tags 
        '/[^\S ]+\</s',
// Remove multiple whitespace sequences 
        '/(\s)+/s',
// Removes comments 
        '/<!--(.|\s)*?-->/'
    );
    $replace = array('>', '<', '\\1');
    $code = preg_replace($search, $replace, $code);
    return $code;
}

/**
 * Monta um array com 
 * 
 * 
 * @param Avaliacao $avaliacao
 * @param Inscricao $inscricao
 */
function montarArrayParametros($avaliacao, $inscricao) {
    $arr = array();
    global $__arrayTiposParametrosTermo;
    foreach ($__arrayTiposParametrosTermo as $chave => $valor) {
        switch ($chave) {
            case "#NOME#":
                $arr[$chave] = $inscricao->getUsuario()->getUsu_var_nome();
                break;
            case "#AVALIACAO#":
                $arr[$chave] = $avaliacao->getAva_var_descricao();
                break;
            default:
                break;
        }
    }
    return $arr;
}

/**
 * Busca o objeto do tipo termo já preenchido com os valores
 * 
 * @param Avaliacao $avaliacao
 * @param Inscricao $inscricao
 */
function buscarTextoTermo() {
    GF::import(array("termo"));
    $termo = new Termo();
    $termoDao = new TermoDao();
    $termo = $termoDao->selectTermo();
    return '<h3>' . $termo->getTer_var_titulo() . '</h3>' . $termo->getTer_txt_texto();
}

/**
 * Retorna verdadeiro se o cpf passado é válido
 * 
 * @param string $cpf (sem formatação)
 * @return boolean
 */
function validaCPF($cpf) {

    // Extrai somente os números
    $cpf = preg_replace('/[^0-9]/is', '', $cpf);

    // Verifica se foi informado todos os digitos corretamente
    if (strlen($cpf) != 11) {
        return false;
    }

    // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Faz o calculo para validar o CPF
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

/**
 * Retorna verdadeiro se o eamil passado é válido
 * 
 * @param string $email
 * @param boolean
 */
function validaEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

/**
 * Calcula a diferença de um tempo para o atual
 * 
 * @return date
 */
function getTempoRestante($dti) {
    $previsao = new DateTime($dti);
    $atual = new DateTime();
    $interval = $atual->diff($previsao);
    if ($atual->getTimestamp() > $previsao->getTimestamp()) {
        return '00:00:00';
    } else {
        return $interval->format('%H:%I:%S');
    }
}

/**
 * retira do array os valores vazios
 * 
 * @param array $arr
 * @return array
 */
function retirarElementosVazios($arr) {
    $new = array();
    foreach ($arr as $value) {
        if (!seNuloOuVazio($value))
            $new[] = $value;
    }
    return $new;
}

/**
 * Busca a identificação do servidor
 * 
 * @global array $__arrayServer
 * @return string
 */
function getServer() {
    global $__arrayServer;
    if (isset($__arrayServer[$_SERVER["SERVER_ADDR"]])) {
        return $__arrayServer[$_SERVER["SERVER_ADDR"]];
    } else {
        return $_SERVER["SERVER_ADDR"];
    }
}

/**
 * Retorna o objeto $mysql com os dados de uma consulta de relatório genérico de acordo com o os filtros do $_POST
 * 
 * @param Relatorio $relatorio
 * @param $_POST $post
 * @return array
 */
function getDadosRelatorio($relatorio, $post) {
    $arrReturn = array("status" => false, "msg" => "Nenhum dado encontrado.");

    GF::import(array("relatorio", "filtro"));

    $filtro = new Filtro();
    $filtroDao = new FiltroDao();
    $arrFiltros = $filtroDao->selectByRelatorio($relatorio);

    $indices = "";
    $param = array();
    $where = "";
    foreach ($arrFiltros as $filtro) {

        $identificador = getPosicaoSplit($filtro->getFil_var_identificador(), '.', 1);
        if (!seNuloOuVazioOuMenosUm($_POST[$identificador])) {
            switch ($filtro->getFil_cha_tipo()) {
                case "DAT":
                case "DTI":
                    $where .= " AND (" . $filtro->getFil_var_identificador() . " = ?) ";
                    $indices .= "s";
                    $param = array_merge($param, array($_POST[$identificador]));
                    break;
                case "TXT":
                    $where .= " AND (" . $filtro->getFil_var_identificador() . " LIKE ?) ";
                    $indices .= "s";
                    $param = array_merge($param, array('%' . $_POST[$identificador] . '%'));
                    break;
                case "DTR":
                    $arrData = explode(" - ", $_POST[$identificador]);
                    $where .= " AND (" . $filtro->getFil_var_identificador() . " BETWEEN ? AND ?) ";
                    $indices .= "ss";
                    $param = array_merge($param, array(GF::formatarData($arrData[0]) . ' 00:00:00', GF::formatarData($arrData[1]) . ' 23:59:59'));
                    break;
                case "SPN":
                    $where .= " AND (" . $filtro->getFil_var_identificador() . " = ?) ";
                    $indices .= "i";
                    $param = array_merge($param, array($_POST[$identificador]));
                    break;
                default:
                    break;
            }
        }
    }
    array_unshift($param, $indices);
//    echo '<pre>';
//    var_dump($where);
//    var_dump($param);
//    echo '</pre>';

    try {
        $mysql = new GDbMysql();
        if (seNuloOuVazio($where)) {
            $mysql->execute($relatorio->getRel_txt_query());
        } else {
            $mysql->execute($relatorio->getRel_txt_query() . $where, $param);
        }
        if ($mysql->numRows()) {

            $arrTitulos = array();
            $arrDados = array();

            $arrProjecoes = explode(";", $relatorio->getRel_txt_projecoes());
            foreach ($arrProjecoes as $projecao) {
                list($k, $v) = explode(":", $projecao);
                $arrTitulos[] = $v;
            }

            while ($mysql->fetch()) {
                $arr = array();
                foreach ($arrProjecoes as $projecao) {
                    list($k, $v) = explode(":", $projecao);
                    $arr[$v] = $mysql->res[$k];
                }
                $arrDados[] = $arr;
            }
            $arrReturn["status"] = true;
            $arrReturn["msg"] = $mysql->numRows() . " Registros encontrados.";
            $arrReturn["titulos"] = $arrTitulos;
            $arrReturn["dados"] = $arrDados;
        }
        $mysql->close();
    } catch (GDbException $e) {
        $arrReturn["status"] = false;
        $arrReturn["msg"] = $e->getError();
    }

    return $arrReturn;
}

/**
 * Busca o valor de parte uma de string separada pelo delimitador
 * 
 * @param string $string
 * @param char $delimitador
 * @param int $posicao
 * @return string
 */
function getPosicaoSplit($string, $delimitador = ';', $posicao = 0) {
    $arr = explode($delimitador, $string);
    if (is_array($arr)) {
        if (isset($arr[$posicao]))
            return $arr[$posicao];
        else
            return null;
    } else {
        return null;
    }
}

/**
 * Gerar o html de uma tabela com os dados e títulos passados
 * 
 * @param array $arrTitulos
 * @param array $arrDados
 * @param array $arrFormats
 * @return string
 */
function gerarTabela($arrTitulos, $arrDados, $arrFormats, $tituloCentral = false, $filtroObrigatorio = "Favor selecionar um filtro") {
    $html = '';
    if (count($arrTitulos)) {
        if (count($arrDados)) {
            $html .= '<table style="margin-bottom: 0;" class="table table-responsiv table-bordered table-hover table-striped">';
            $html .= '<thead>';
            if ($tituloCentral) {
                $html .= '<tr><th colspan="' . count($arrTitulos) . '" style="text-align: center">' . $tituloCentral . '</th></tr>';
            }
            $html .= '<tr>';
            foreach ($arrTitulos as $titulo) {
                $html .= '<th style="text-align: center">' . $titulo . '</th>';
            }
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';
            foreach ($arrDados as $dado) {
                $html .= '<tr>';
                $i = 0;
                foreach ($dado as $key => $val) {
                    $html .= '<td ' . (isset($arrFormats[$i]) ? 'style="' . $arrFormats[$i] . '" ' : '') . '>' . $val . '</td>';
                    $i++;
                }
                $html .= '</tr>';
            }
            $html .= '</tbody>';
            $html .= '</table>';
            if (count($arrDados) > 1) {
                $html .= carregarRodapeTabela("<b>" . count($arrDados) . "</b> registros encontrados");
            } else {
                $html .= carregarRodapeTabela("Nenhum registro encontrado");
            }
        } else {
            $html = carregarMensagem("A", "Nenhum dado foi encontrado", 12, false, '0');
        }
    } else {
        $html = carregarMensagem("A", $filtroObrigatorio, 12, false, '0');
    }
    return $html;
}

/**
 * Gerar o html de uma tabela com os dados e títulos passados
 * 
 * @param array $arrTitulos
 * @param array $arrDados
 * @return string
 */
function arrayToTable($arrTitulos, $arrDados) {
    $html = '';
    $html .= '<table border="1" width="100%">';
    $html .= '<thead>';
    $html .= '<tr>';
    foreach ($arrTitulos as $titulo) {
        $html .= '<th>' . GF::converter($titulo, FALSE) . '</th>';
    }
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';
    foreach ($arrDados as $dado) {
        $html .= '<tr>';
        foreach ($dado as $key => $val) {
            if (isHTML($val) || is_numeric($val))
                $html .= '<td>' . $val . '</td>';
            else
                $html .= '<td>' . mb_convert_encoding($val, 'utf-16', 'utf-8') . '</td>';
        }
        $html .= '</tr>';
    }
    $html .= '</tbody>';
    $html .= '</table>';
    return $html;
}

/**
 * Verifica se a string passada é um HTML ou não
 * 
 * @param string $string
 * @return boolean
 */
function isHTML($string) {
    return $string != strip_tags($string) ? true : false;
}

/**
 * Convert em char uma variável booleana
 * 
 * @param boolean $bool
 * @return char
 */
function convertBooleanToChar($bool) {
    return ($bool) ? 'S' : 'N';
}

/**
 * Valida se o user agent é aceitável
 * 
 * @param array $userAgent
 * @return array
 */
function validarUserAgent($userAgent) {
    $arrSistemasOperacionais = explode(";", buscarParametro("SISTEMAS_OPERACIONAIS_ACEITOS"));
    $retorno = array('S', 'Dentro dos parâmetros necessários');
    if ($userAgent["device"]["is_mobile_device"]) {
        $retorno = array('N', 'Dispositivo Mobile');
    } else if ($userAgent["crawler"]["is_crawler"]) {
        $retorno = array('N', 'Crawler');
    } else if (((int) $userAgent["browser"]["version"]) < (((int) $userAgent["browser"]["version_major"]) - 2)) {
        $retorno = array('N', 'Browser: "' . $userAgent["browser"]["name"] . '" desatualizado. Versão Utilizada: "' . $userAgent["browser"]["version"] . '" Versão Atual: "' . $userAgent["browser"]["version_major"] . '"');
    } else if (!in_array($userAgent["os"]["code"], $arrSistemasOperacionais)) {
        $retorno = array('N', 'Sistema Operacional: "' . $userAgent["os"]["name"] . '" inexistente na lista de permitidos.');
    }
    return $retorno;
}

function buscarRelatorios() {
    global $__arrRelatorio;
    $arrayNovo = $__arrRelatorio;
    $mysql = new GDbMysql();
    $mysql->execute("SELECT rel_int_codigo, rel_var_permissao, rel_var_titulo FROM relatorio WHERE rel_cha_status = 'A';");
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $arrayNovo[$mysql->res["rel_int_codigo"]] = $mysql->res["rel_var_permissao"] . ';' . $mysql->res["rel_var_titulo"];
        }
    }
    return $arrayNovo;
}

/**
 * Gerar uma parte de uma query contendo a formatação de LIKE dos campos passado
 * 
 * @param boolean $logic
 * @param array $arrFields
 * @param array $valueParam
 * @return string
 */
function montarQueryWhereLike($logic, $arrFields, $valueParam) {
    $where = array();
    $arrValues = explode(" ", $valueParam);
    $where[] = $logic . ' ( ';
    $or = false;
    $and = false;
    foreach ($arrFields as $field) {
        if ($or) {
            $where[] = ' OR ';
        }
        $or = true;
        $where[] = ' ( ';
        $and = false;
        foreach ($arrValues as $value) {
            if ($and) {
                $where[] = ' AND ';
            }
            $and = true;
            $where[] = " UPPER(" . $field . ") LIKE UPPER('%" . $value . "%') ";
        }
        $where[] = ' ) ';
    }
    $where[] = ' ) ';
    return implode("", $where);
}

/**
 * Verifica se a página atual é um iframe
 * 
 * @global array $__param
 * @param boolean $default
 * @return boolean
 */
function isFrame($default = false) {
    global $__param;
    if (isset($__param[1])) {
        parse_str($__param[1], $arrParam);
    }
    if ($arrParam["iframe"] ?? null == 'on') {
        return true;
    } else {
        return $default;
    }
}

/**
 * Retorna um parâmetro identificando quando é iframe
 * 
 * @global array $__param
 * @param boolean $force
 * @return string
 */
function getIframe($force = false) {
    if ($force) {
        return '?iframe=on';
    } else {
        global $__param;
        if (isset($__param[1])) {
            parse_str($__param[1], $arrParam);
        }
        if ($arrParam["iframe"] ?? null == 'on') {
            return '?iframe=on';
        } else {
            return '';
        }
    }
}

/**
 * Retorna a string vazia ou com a palavra .min para carregar os CSS e JavaScripts minimizados
 * 
 * @return string
 */
function getMinify() {
    return (SYS_MINIFY_TEMA) ? '.min' : '';
}

/**
 * Verifica se existe algum convite que foi aceito no projeto
 * 
 * @param int $pro_int_codigo
 * @return boolean
 */
function existeConvitesAceitos($pro_int_codigo) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT COUNT(*) FROM convite WHERE con_cha_status = 'A' AND pro_int_codigo = ?;", array("i", $pro_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Verifica se existe algum convite que não foi respondido (aceito ou rejeitado) no projeto
 * 
 * @param int $pro_int_codigo
 * @return boolean
 */
function existeConvitesPendentes($pro_int_codigo) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT COUNT(*) FROM convite WHERE con_cha_status = 'C' AND pro_int_codigo = ?;", array("i", $pro_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Verifica se existe alguma escolha realizada no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @return boolean
 */
function existeEscolhas($pro_int_codigo, $rod_int_codigo = false) {
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT COUNT(*) FROM escolha WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT COUNT(*) FROM escolha WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Verifica se existe alguma escolha realizada no plano e/ou na rodada se especificada
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo Default: False
 * @return boolean
 */
function existeEscolhasPlano($pla_int_codigo, $rod_int_codigo = false) {
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT COUNT(*) FROM escolha_plano WHERE pla_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pla_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT COUNT(*) FROM escolha_plano WHERE pla_int_codigo = ?;", array("i", $pla_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Busca a quantidade de cartões escolhidos no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarQtdEscolhas($pro_int_codigo, $rod_int_codigo = false, $distinct = true) {
    $qtd = 0;
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo)" : "esc_int_codigo";
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM escolha WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM escolha WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    return $qtd;
}

/**
 * Busca a quantidade de cartões escolhidos no plano e/ou na rodada se especificada
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarQtdEscolhasPlano($la_int_codigo, $rod_int_codigo = false, $distinct = true) {
    $qtd = 0;
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo)" : "esc_int_codigo";
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM escolha_plano WHERE pla_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pla_int_codigo, $rod_int_codigo));
    else
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM escolha_plano WHERE pla_int_codigo = ?;", array("i", $pla_int_codigo));
    return $qtd;
}

/**
 * Busca cartões escolhidos no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarCartoesEscolhas($pro_int_codigo, $rod_int_codigo = false, $distinct = true) {
    GF::import(array("cartao"));
    $arrCartoes = array();
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo) as car_int_codigo" : "car_int_codigo";
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT $projecao FROM escolha WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT $projecao FROM escolha WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    if ($mysql->numRows()) {
        $cartaoDao = new CartaoDao();
        while ($mysql->fetch()) {
            $cartao = new Cartao();
            $cartao->setCar_int_codigo($mysql->res["car_int_codigo"]);
            $arrCartoes[] = $cartaoDao->selectById($cartao, false);
        }
    }
    return $arrCartoes;
}

/**
 * Busca cartões escolhidos no plano e/ou na rodada se especificada
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarCartoesEscolhasPlano($pla_int_codigo, $rod_int_codigo = false, $distinct = true) {
    GF::import(array("cartao"));
    $arrCartoes = array();
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo) as car_int_codigo" : "car_int_codigo";
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT $projecao FROM escolha_plano WHERE pla_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pla_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT $projecao FROM escolha_plano WHERE pla_int_codigo = ?;", array("i", $pla_int_codigo));
    if ($mysql->numRows()) {
        $cartaoDao = new CartaoDao();
        while ($mysql->fetch()) {
            $cartao = new Cartao();
            $cartao->setCar_int_codigo($mysql->res["car_int_codigo"]);
            $arrCartoes[] = $cartaoDao->selectById($cartao, false);
        }
    }
    return $arrCartoes;
}

/**
 * Verifica se existe alguma votação realizada no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @return boolean
 */
function existeVotacoes($pro_int_codigo, $rod_int_codigo = false) {
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT COUNT(*) FROM votacao WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT COUNT(*) FROM votacao WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Busca a quantidade de cartões filtrados no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarQtdFiltrados($pro_int_codigo, $rod_int_codigo = false, $distinct = true) {
    $qtd = 0;
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo)" : "fil_int_codigo";
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM filtragem WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $qtd = $mysql->executeValue("SELECT COUNT($projecao) FROM filtragem WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    return $qtd;
}

/**
 * Busca cartões com votações no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @param boolean $distinct Default: true 
 * @return int
 */
function buscarCartoesVotacoes($pro_int_codigo, $rod_int_codigo = false, $tipo = '-1', $distinct = true) {
    GF::import(array("cartao"));
    $arrCartoes = array();
    $projecao = ($distinct) ? "DISTINCT(car_int_codigo) as car_int_codigo" : "car_int_codigo";
    $where = ($tipo != '-1') ? " AND vot_cha_tipo = '" . $tipo . "' " : "";
    $mysql = new GDbMysql();
    if ($rod_int_codigo) {
        $mysql->execute("SELECT $projecao FROM votacao WHERE pro_int_codigo = ? AND rod_int_codigo = ? $where;", array("ii", $pro_int_codigo, $rod_int_codigo));
    } else {
        $mysql->execute("SELECT $projecao FROM votacao WHERE pro_int_codigo = ? $where;", array("i", $pro_int_codigo));
    }
    if ($mysql->numRows()) {
        $cartaoDao = new CartaoDao();
        while ($mysql->fetch()) {
            $cartao = new Cartao();
            $cartao->setCar_int_codigo($mysql->res["car_int_codigo"]);
            $arrCartoes[] = $cartaoDao->selectById($cartao, false);
        }
    }
    return $arrCartoes;
}

/**
 * Verifica se existe alguma filtragem realizada no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @return boolean
 */
function existeFiltragens($pro_int_codigo, $rod_int_codigo = false) {
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT COUNT(*) FROM filtragem WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT COUNT(*) FROM filtragem WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    $mysql->fetch();
    return ($mysql->res[0] > 0) ? true : false;
}

/**
 * Busca cartões filtrados no projeto e/ou na rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo Default: False
 * @return int
 */
function buscarCartoesFiltragens($pro_int_codigo, $rod_int_codigo = false) {
    GF::import(array("cartao"));
    $arrCartoes = array();
    $mysql = new GDbMysql();
    if ($rod_int_codigo)
        $mysql->execute("SELECT car_int_codigo FROM filtragem WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    else
        $mysql->execute("SELECT car_int_codigo FROM filtragem WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    if ($mysql->numRows()) {
        $cartaoDao = new CartaoDao();
        while ($mysql->fetch()) {
            $cartao = new Cartao();
            $cartao->setCar_int_codigo($mysql->res["car_int_codigo"]);
            $arrCartoes[] = $cartaoDao->selectById($cartao, false);
        }
    }
    return $arrCartoes;
}

/**
 * Busca a quantidade de participantes do projeto
 * 
 * @param int $pro_int_codigo
 * @return int
 */
function buscarQtdParticipantes($pro_int_codigo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    $qtd = $mysql->executeValue("SELECT COUNT(par_int_codigo) FROM participante_projeto WHERE pro_int_codigo = ?;", array("i", $pro_int_codigo));
    return $qtd;
}

/**
 * Busca a quantidade de participantes do plano
 * 
 * @param int $pla_int_codigo
 * @return int
 */
function buscarQtdParticipantesPlano($pla_int_codigo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    $qtd = $mysql->executeValue("SELECT COUNT(par_int_codigo) FROM participante_plano WHERE pla_int_codigo = ?;", array("i", $pla_int_codigo));
    return $qtd;
}

/**
 * Busca a quantidade de participantes que escolheram os cartões no projeto e rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo
 * @param cha $rod_cha_tipo
 * @return int
 */
function buscarQtdParticipantesRodada($pro_int_codigo, $rod_int_codigo, $rod_cha_tipo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    if ($rod_cha_tipo == 'F') {
        $qtd = $mysql->executeValue("SELECT COUNT(DISTINCT(par_int_codigo)) FROM votacao WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    } else {
        $qtd = $mysql->executeValue("SELECT COUNT(DISTINCT(par_int_codigo)) FROM escolha WHERE pro_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pro_int_codigo, $rod_int_codigo));
    }

    return $qtd;
}

/**
 * Busca a quantidade de participantes que não escolheram os cartões no projeto e rodada se especificada
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo
 * @param cha $rod_cha_tipo
 * @return int
 */
function buscarQtdNaoParticipantesRodada($pro_int_codigo, $rod_int_codigo, $rod_cha_tipo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    if ($rod_cha_tipo == 'F') {
        $qtd = $mysql->executeValue("SELECT COUNT(par_int_codigo) FROM participante_projeto pp WHERE pp.pro_int_codigo = ? AND NOT EXISTS (SELECT 1 FROM votacao vot WHERE vot.pro_int_codigo = pp.pro_int_codigo AND pp.par_int_codigo = vot.par_int_codigo AND vot.rod_int_codigo = ?);", array("ii", $pro_int_codigo, $rod_int_codigo));
    } else {
        $qtd = $mysql->executeValue("SELECT COUNT(par_int_codigo) FROM participante_projeto pp WHERE pp.pro_int_codigo = ? AND NOT EXISTS (SELECT 1 FROM escolha esc WHERE esc.pro_int_codigo = pp.pro_int_codigo AND pp.par_int_codigo = esc.par_int_codigo AND esc.rod_int_codigo = ?);", array("ii", $pro_int_codigo, $rod_int_codigo));
    }

    return $qtd;
}

/**
 * Busca a quantidade de participantes que escolheram os cartões no plano e rodada se especificada
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo
 * @return int
 */
function buscarQtdParticipantesRodadaPlano($pla_int_codigo, $rod_int_codigo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    $qtd = $mysql->executeValue("SELECT COUNT(DISTINCT(par_int_codigo)) FROM escolha_plano WHERE pla_int_codigo = ? AND rod_int_codigo = ?;", array("ii", $pla_int_codigo, $rod_int_codigo));

    return $qtd;
}

/**
 * Busca a quantidade de participantes que não escolheram os cartões no plano e rodada se especificada
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo
 * @return int
 */
function buscarQtdNaoParticipantesRodadaPlano($pla_int_codigo, $rod_int_codigo) {
    $qtd = 0;
    $mysql = new GDbMysql();
    $qtd = $mysql->executeValue("SELECT COUNT(par_int_codigo) FROM participante_plano pp WHERE pp.pla_int_codigo = ? AND NOT EXISTS (SELECT 1 FROM escolha_plano esc WHERE esc.pla_int_codigo = pp.pla_int_codigo AND pp.par_int_codigo = esc.par_int_codigo AND esc.rod_int_codigo = ?);", array("ii", $pla_int_codigo, $rod_int_codigo));

    return $qtd;
}

/**
 * Gera html com o cartão formatado
 * 
 * @param Cartao $cartao
 * @param char $posicao Default: A - Valores: A => Arrastar; T => Topo; E => Esquerda; D => Direita 
 * @return string
 */
function montarCartao($cartao, $posicao = 'A', $frente = true, $virar = true) {
    GF::import(array("cartao"));

    $tamanho = '';
    switch ($posicao) {
        case 'A':
            $acao = '<a class="arrastar_cartao" alt="Arrastar impulsionador" title="Arrastar impulsionador"><i class="fa fa-arrows"></i></a>';
            break;
        case 'T':
            $acao = '<a onclick="discutir(' . $cartao->getCar_int_codigo() . ')" class="discutir_cartao" alt="Colocar impulsionador para discutir" title="Colocar impulsionador para discutir"><i class="fa fa-arrow-down"></i></a>';
            $tamanho = ' cartao_reduzido ';
            break;
        case 'E':
            $acao = '<a onclick="discutir(' . $cartao->getCar_int_codigo() . ')" class="discutir_cartao" alt="Colocar impulsionador para discutir" title="Colocar impulsionador para discutir"><i class="fa fa-arrow-right"></i></a>';
            $tamanho = ' cartao_reduzido ';
            break;
        case 'D':
            //$acao = '<a onclick="selecionar(' . $cartao->getCar_int_codigo() . ')" class="selecionar_cartao" alt="Adicionar impulsionador a lista TOP" title="Adicionar impulsionador a lista TOP"><i class="fa fa-arrow-up"></i></a>';
            //$acao .= ' <a onclick="devolver(' . $cartao->getCar_int_codigo() . ')" class="devolver_cartao" alt="Devolver impulsionador" title="Devolver impulsionador"><i class="fa fa-arrow-left"></i></a>';
            break;
    }

    $html = '';
    $html .= '<div id="' . $cartao->getCar_int_codigo() . '" rel="cat_' . $cartao->getCategoria()->getCat_int_codigo() . '" class="caixa_cartao portlet' . $tamanho . '">';
    $html .= '<div class="row">';
    if ($cartao->getSugestao() == 'S') {
        $html .= '<span class="sugestao_cartao" alt="Sugerido pela IPE" title="Sugerido pela IPE"><i class="fa fa-star"></i></span>';
    }
    $html .= '  <div class="cartao_frente ' . ($frente ? 'visivel' : 'invisivel') . '">';
    $html .= '      <div class="col-12">';
    $html .= '          <img src="' . $cartao->getCar_var_imagem() . '" class="img-responsive imagem_cartao">';
    $html .= '      </div>';
    $html .= '      <div class="col-12">';
    $html .= '          <div class="baixo_cartao" style="background: ' . $cartao->getCategoria()->getCat_var_cor() . '; ' . ($virar ? '' : 'min-height: 60px;') . '">';
    $html .= '              <h3 lang="pt-br" class="titulo_cartao">' . $cartao->getCar_var_titulo() . '</h3>';
    $html .= $acao;
    if ($virar) {
        $html .= '              <a onclick="virar(this, ' . $cartao->getCar_int_codigo() . ')" class="virar_cartao" rel="frente" alt="Virar impulsionador" title="Virar impulsionador"><i class="fa fa-info-circle"></i></a>';
    }
    $html .= '          </div>';
    $html .= '      </div>';
    $html .= '  </div>';
    $html .= '  <div class="col-12 cartao_verso ' . ($frente ? 'invisivel' : 'visivel') . '">';
    $html .= '      <div class="baixo_cartao" style="background: ' . $cartao->getCategoria()->getCat_var_cor() . '; ' . ($virar ? '' : 'min-height: 60px;') . '">';
    $html .= '          <h3 lang="pt-br" class="titulo_cartao">' . $cartao->getCar_var_titulo() . '</h3>';
    $html .= '          <p lang="pt-br" class="resumo_cartao">' . $cartao->getCar_var_resumo() . '</p>';
    $html .= $acao;
    if ($virar) {
        $html .= '          <a onclick="virar(this, ' . $cartao->getCar_int_codigo() . ')" class="virar_cartao" rel="verso" alt="Virar impulsionador" title="Virar impulsionador"><i class="fa fa-picture-o"></i></a>';
    }
    $html .= '      </div>';
    $html .= '  </div>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}

/**
 * Gera html com o cartão formatado
 * 
 * @param Cartao $cartao
 * @return string
 */
function montarCartaoAce($cartao) {
    GF::import(array("cartao"));
    $html = '';
    $html .= '<li class="caixaCartao thumbnail search-thumbnail">';
    // $html .= '      <a href="' . $cartao->getCar_var_imagem() . '" data-rel="colorbox">';
    $html .= '          <img class="imagemBox media-object" src="' . $cartao->getCar_var_imagem() . '" />';
    // $html .= '      </a>';
    if (false) {
        $html .= '      <div class="tools tools-top">';
        $html .= '          <a class="__pointer" onclick="__ver(\'' . $cartao->getCar_int_codigo() . '\')"><i class="ace-icon fa fa-eye white"></i> Ver Cartão</a>';
        $html .= '          <a class="__pointer" onclick="__excluir(\'' . $cartao->getCar_int_codigo() . '\')"><i class="ace-icon fa fa-times white"></i> Excluir</a>';
        $html .= '      </div>';
    }
    $html .= '      <div class="caixaBaixo" style="background: ' . buscarCorCategoriaCartao($cartao->getCar_int_codigo()) . '">';
    $html .= '          <p class="caixaTitulo">' . $cartao->getCar_var_titulo() . '</p>';
//                $html .= '          <p class="caixaResumo">' . $cartao->getCar_var_resumo() . '</p>';
    $html .= '      </div>';
    $html .= '</li>';
    return $html;
}

/**
 * Gera html com o cartão vazio formatado
 * 
 * @param int $posicao
 * @return string
 */
function montarCartaoVazio($posicao = false) {
    $html = '';
    if ($posicao) {
        $html .= '<div class="caixa_cartao cartao_vazio">';
        $html .= '  <span class="numeroCartao">' . $posicao . '</span>';
        $html .= '</div>';
    } else {
        $html .= '<div class="caixa_cartao cartao_vazio cartao_em_votacao">';
        $html .= '</div>';
    }

    return $html;
}

/**
 * Monta os dados de votação do impulsionador
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo
 * @param int $car_int_codigo
 * @param boolean $ajax
 * @param boolean $votar 
 * @return string 
 */
function montarVotacao($pro_int_codigo, $rod_int_codigo, $car_int_codigo, $ajax = false, $votar = true) {
    $arr = array("P" => 0, "N" => 0);
    $mysql = new GDbMysql();
    $mysql->execute("SELECT COUNT(vot_int_codigo), vot_cha_tipo FROM votacao WHERE pro_int_codigo = ? AND rod_int_codigo = ? AND car_int_codigo = ? GROUP BY vot_cha_tipo;", array("iii", $pro_int_codigo, $rod_int_codigo, $car_int_codigo));
    while ($mysql->fetch()) {
        $arr[$mysql->res[1]] = $mysql->res[0];
    }
    $html = '';
    if (!$ajax)
        $html .= '<table class="dados_votacao" id="votacao_' . $car_int_codigo . '" style="position: relative;">';
    if ($car_int_codigo > 0) {
        $html .= '<tbody>';
        $html .= ' <tr>';
        $html .= '     <td align="right">';
        if ($votar)
            $html .= '      <a class="hoverBig" onclick="concordar(' . $car_int_codigo . ')" alt="Votar Concordando" title="Votar Concordando">';
        $html .= '              <i class="concordar fa fa-thumbs-up"></i>';
        if ($votar)
            $html .= '      </a>';
        $html .= '     </td>';
        $html .= '     <td align="left" class="concordar">' . $arr["P"] . '</td>';
        $html .= '     <td align="right">';
        if ($votar)
            $html .= '      <a class="hoverBig" onclick="discordar(' . $car_int_codigo . ')" alt="Votar Discordando" title="Votar Discordando">';
        $html .= '              <i class="discordar fa fa-thumbs-down"></i>';
        if ($votar)
            $html .= '      </a>';
        $html .= '     </td>';
        $html .= '     <td align="left" class="discordar">' . $arr["N"] . '</td>';
        $html .= ' </tr>';
        $html .= '</tbody>';
    }
    if (!$ajax)
        $html .= '</table>';
    return $html;
}

/**
 * Montar html com os botões de discussão
 * 
 * @param int $car_int_codigo
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo
 * @param int $rod_int_anterior
 * @return string
 */
function montarBotoesDiscussao($car_int_codigo, $pro_int_codigo = false, $rod_int_codigo = false, $rod_int_anterior = false) {
    $html = '';
    if ($car_int_codigo > 0) {
        $html .= '<a onclick="selecionar(' . $car_int_codigo . ')" class="btn btn-md btn-success btn_discussao selecionar_cartao" alt="Adicionar a lista Top de Impulsionadores" title="Adicionar a lista Top de Impulsionadores"><i class="fa fa-check"></i> Adicionar ao TOP</a>';
        $html .= '<a onclick="devolver(' . $car_int_codigo . ')" class="btn btn-md btn-danger btn_discussao devolver_cartao" alt="Devolver Impulsionador a listagem" title="Devolver Impulsionador a listagem"><i class="fa fa-times"></i> Devolver à Lista</a>';

        // <editor-fold defaultstate="collapsed" desc="Participantes">
        $arr = array();
        $query = "SELECT DISTINCT(par.par_int_codigo), par_var_nome, usu_var_foto ";
        $query .= "FROM participante_projeto pp ";
        $query .= "INNER JOIN participante par ON (pp.par_int_codigo = par.par_int_codigo) ";
        $query .= "INNER JOIN usuario usu ON (usu.usu_int_codigo = par.usu_int_codigo) ";
        $query .= "WHERE pp.pro_int_codigo = ? ";
        $query .= "ORDER BY par_var_nome ";
        $mysql = new GDbMysql();
        $mysql->execute($query, array("i", $pro_int_codigo));
        while ($mysql->fetch()) {
            $arr[] = '<img src="' . URL_UPLOAD . 'usuario/' . $mysql->res["usu_var_foto"] . '" alt="' . $mysql->res["par_var_nome"] . '" title="' . $mysql->res["par_var_nome"] . '">';
        }
        $html .= montarListasDiscussao('Participantes', $arr);
        // </editor-fold>
        // <editor-fold defaultstate="collapsed" desc="Quem já Votou">
        $arr = array();
        $query = "SELECT DISTINCT(par.par_int_codigo), par_var_nome, usu_var_foto ";
        $query .= "FROM participante_projeto pp ";
        $query .= "INNER JOIN participante par ON (pp.par_int_codigo = par.par_int_codigo) ";
        $query .= "INNER JOIN usuario usu ON (usu.usu_int_codigo = par.usu_int_codigo) ";
        $query .= "WHERE pp.pro_int_codigo = ? ";
        $query .= "AND EXISTS (SELECT 1 FROM votacao vot WHERE vot.par_int_codigo = par.par_int_codigo AND vot.pro_int_codigo = pp.pro_int_codigo AND vot.rod_int_codigo = ? AND vot.car_int_codigo = ?) ";
        $query .= "ORDER BY par_var_nome ";
        $mysql = new GDbMysql();
        $mysql->execute($query, array("iii", $pro_int_codigo, $rod_int_codigo, $car_int_codigo));
        while ($mysql->fetch()) {
            $arr[] = '<img src="' . URL_UPLOAD . 'usuario/' . $mysql->res["usu_var_foto"] . '" alt="' . $mysql->res["par_var_nome"] . '" title="' . $mysql->res["par_var_nome"] . '">';
        }
        $html .= montarListasDiscussao('Já Votou', $arr);
        // </editor-fold>
        // <editor-fold defaultstate="collapsed" desc="Quem escolheu nas rodadas anteriores">
        $arr = array();
        $query = "SELECT DISTINCT(par.par_int_codigo), par_var_nome, usu_var_foto ";
        $query .= "FROM participante_projeto pp ";
        $query .= "INNER JOIN participante par ON (pp.par_int_codigo = par.par_int_codigo) ";
        $query .= "INNER JOIN usuario usu ON (usu.usu_int_codigo = par.usu_int_codigo) ";
        $query .= "WHERE pp.pro_int_codigo = ? ";
        $query .= "AND EXISTS (SELECT 1 FROM escolha esc WHERE esc.par_int_codigo = par.par_int_codigo AND esc.pro_int_codigo = pp.pro_int_codigo AND esc.rod_int_codigo = ? AND esc.car_int_codigo = ?) ";
        $query .= "ORDER BY par_var_nome ";
        $mysql = new GDbMysql();
        $mysql->execute($query, array("iii", $pro_int_codigo, $rod_int_anterior, $car_int_codigo));
        while ($mysql->fetch()) {
            $arr[] = '<img src="' . URL_UPLOAD . 'usuario/' . $mysql->res["usu_var_foto"] . '" alt="' . $mysql->res["par_var_nome"] . '" title="' . $mysql->res["par_var_nome"] . '">';
        }
        $html .= montarListasDiscussao('Escolheu', $arr);
        // </editor-fold>
    }
    return $html;
}

/**
 * Monta o HTML com a lista dos participantes
 * 
 * @param string $titulo
 * @param array $arr
 * @return string
 */
function montarListasDiscussao($titulo, $arr) {
    $html = '';
    $html .= '<div class="listaVotantes">';
    $html .= '  <h5>' . $titulo . ' (' . count($arr) . ')</h5>';
    $html .= '  <ul>';
    if (count($arr)) {
        foreach ($arr as $val) {
            $html .= '<li>' . $val . '</li>';
        }
    } else {
        $html .= '<li class="vazio">Ninguém</li>';
    }
    $html .= '  </ul>';
    $html .= '</div>';
    return $html;
}

/**
 * Obter o código da rodada anterior
 * 
 * @param int $pro_int_codigo
 * @param int $rod_int_codigo
 * @return int
 */
function obterRodadaAnterior($pro_int_codigo, $rod_int_codigo) {
    $query = "SELECT rp.rod_int_codigo ";
    $query .= "FROM rodada_projeto rp ";
    $query .= "INNER JOIN rodada rod ON (rod.rod_int_codigo = rp.rod_int_codigo) ";
    $query .= "WHERE rod.rod_cha_status = 'A' ";
    $query .= "AND rp.pro_int_codigo = ? ";
    $query .= "AND rp.rp_int_ordem < (SELECT rpa.rp_int_ordem FROM rodada_projeto rpa WHERE rpa.rod_int_codigo = ? AND rpa.pro_int_codigo = rp.pro_int_codigo) ";
    $query .= "ORDER BY rp.rp_int_ordem DESC ";
    $query .= "LIMIT 1;";
    $mysql = new GDbMysql();
    return formataNvl($mysql->executeValue($query, array("ii", $pro_int_codigo, $rod_int_codigo)), false);
}

/**
 * Obter o código da rodada anterior do plano
 * 
 * @param int $pla_int_codigo
 * @param int $rod_int_codigo
 * @return int
 */
function obterRodadaAnteriorPlano($pla_int_codigo, $rod_int_codigo) {
    $query = "SELECT rp.rod_int_codigo ";
    $query .= "FROM rodada_plano rp ";
    $query .= "INNER JOIN rodada rod ON (rod.rod_int_codigo = rp.rod_int_codigo) ";
    $query .= "WHERE rod.rod_cha_status = 'A' ";
    $query .= "AND rp.pla_int_codigo = ? ";
    $query .= "AND rp.rp_int_ordem < (SELECT rpa.rp_int_ordem FROM rodada_plano rpa WHERE rpa.rod_int_codigo = ? AND rpa.pla_int_codigo = rp.pla_int_codigo) ";
    $query .= "ORDER BY rp.rp_int_ordem DESC ";
    $query .= "LIMIT 1;";
    $mysql = new GDbMysql();
    return formataNvl($mysql->executeValue($query, array("ii", $pla_int_codigo, $rod_int_codigo)), false);
}

/**
 * Gera html com o campo select (combobox) baseado em um array de dados
 * 
 * @param array $arr
 * @param string $class
 * @return string
 */
function montarSelect($arr, $class) {
    $html = '';
    $html .= '<select class="' . $class . '">';
    if (count($arr)) {
        foreach ($arr as $key => $val) {
            $html .= '<option value="' . $key . '">' . $val . '</option>';
        }
    }
    $html .= '</select>';

    return $html;
}

/**
 * Retorna um array contendo as cores das categorias
 * 
 * @return array
 */
function montarArrayCoresCategoria() {
    $mysql = new GDbMysql();
    return $mysql->executeCombo("SELECT cat_int_codigo, cat_var_cor FROM categoria");
}

/**
 * Retorna se a data informada ou não, está dentro do período de datas de início e término informados
 * 
 * @param datetime $inicio
 * @param datetime $termino
 * @param datetime $datahora default null
 * @return boolean
 */
function dentroDoPeriodo($inicio, $termino, $datahora = null) {
    if (is_null($datahora)) {
        $datahora = date("Y-m-d H:i:s");
    }
    return (strtotime($inicio) <= strtotime($datahora) && strtotime($termino) >= strtotime($datahora));
}

/**
 * Retorna somente o primeiro nome de um nome completo
 * 
 * @param string $nome
 * @return string
 */
function obterPrimeiroNome($nome) {
    $arrNome = explode(" ", $nome);
    return $arrNome[0];
}

/**
 * gera o HTML com um Iframe de um vídeo
 * 
 * @param string $url
 * @return string
 */
function formataIframe($url) {
    $url = (is_null($url)) ? '' : $url;
    return '<div style="padding: 56.25% 0px 0px; position: relative;"><iframe src="' . $url . '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen="allowfullscreen" frameborder="0" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%;"></iframe></div>';
}

/**
 * Formata o código com os zeros na frente
 * 
 * @param int $codigo
 * @return string
 */
function formataCodigoCaso($codigo) {
    return str_pad($codigo, 3, '0', STR_PAD_LEFT);
}

?>