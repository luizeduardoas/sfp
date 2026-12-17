<?php

require_once(ROOT_SYS_CLASS . "usuario.php");
GF::import(array("perfil"));

class UsuarioDao {

    private $usu_cha_status;
    private $usu_dti_criacao;
    private $pef_cha_status;
    private $usu_cha_validado;
    private $usu_dti_ultimo;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayBloqueado, $__arrayAtivo, $__arrayValidado;
        $this->usu_dti_criacao = gerarDate_format("usu_dti_criacao", false);
        $this->usu_cha_status = gerarCase("usu_cha_status", $__arrayBloqueado, false);
        $this->pef_cha_status = gerarCase("pef_cha_status", $__arrayAtivo, false);
        $this->usu_cha_validado = gerarCase("usu_cha_validado", $__arrayValidado, false);
        $this->usu_dti_ultimo = gerarDate_format("usu_dti_ultimo", false);
        $this->sql = "SELECT usu.usu_int_codigo,usu.pef_int_codigo,usu_var_nome,usu_var_identificador,usu_var_email,usu_var_senha,$this->usu_cha_status,usu_var_motivo,$this->usu_dti_criacao,usu_var_token,pef_var_descricao,$this->pef_cha_status,usu_var_foto,$this->usu_cha_validado,$this->usu_dti_ultimo,IFNULL(usu_var_sessao, 0) as usu_var_sessao FROM usuario usu INNER JOIN perfil pef ON (usu.pef_int_codigo = pef.pef_int_codigo) ";
        $this->sqlCount = "SELECT COUNT(usu_int_codigo) FROM usuario usu ";
    }

    public function select($where = false, $param = false, $loadObj = true) {
        $array = array();
        try {
            $mysql = new GDbMysql();
            if ($param)
                $mysql->execute($this->sql . $where, $param);
            else
                $mysql->execute($this->sql . $where);
            while ($mysql->fetch()) {
                $array[] = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $array;
    }

    public function selectCount($where = false, $param = false) {
        $qtd = 0;
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . $where, $param);
            if ($mysql->fetch())
                $qtd = $mysql->res[0];
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $qtd;
    }

    /** @param Usuario $usuario */
    public function selectById($usuario, $loadObj = true) {
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE usu.usu_int_codigo = ? ", $param);
            if ($mysql->fetch()) {
                $usuario = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $usuario;
    }

    /** @param Usuario $usuario */
    public function selectByIdentificador($usuario, $loadObj = true) {
        $param = array("s", $usuario->getUsu_var_identificador());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE usu.usu_var_identificador = ? ", $param);
            if ($mysql->fetch()) {
                $usuario = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $usuario;
    }

    /** @param Perfil $perfil */
    public function selectByPerfil($perfil, $loadObj = true) {
        $array = array();
        $param = array("i", $perfil->getPef_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE usu.pef_int_codigo = ? ", $param);
            while ($mysql->fetch()) {
                $array[] = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $array;
    }

    /** @param Usuario $usuario */
    public function selectByEmail($usuario, $loadObj = true) {
        $param = array("s", $usuario->getUsu_var_email());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE usu.usu_var_email = ? ", $param);
            if ($mysql->fetch()) {
                $usuario = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $usuario;
    }

    /** @param Usuario $usuario */
    public function insert($usuario) {

        $return = array();
        $param = array("isssssssss", $usuario->getPerfil()->getPef_int_codigo(), $usuario->getUsu_var_nome(), $usuario->getUsu_var_identificador(), $usuario->getUsu_var_email(), md5($usuario->getUsu_var_senha()), $usuario->getUsu_cha_status(), $usuario->getUsu_var_motivo(), $usuario->getUsu_var_token(), formataArquivoURL('usuario', $usuario->getUsu_var_foto(false)), $usuario->getUsu_cha_validado());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_ins(?,?,?,?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["insertId"] = $mysql->res[2];
            if ($return["status"]) {
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function update($usuario) {
        $senha = (is_null($usuario->getUsu_var_senha()) || $usuario->getUsu_var_senha() == "") ? null : md5($usuario->getUsu_var_senha());
        $return = array();
        $param = array("iisssssssss", $usuario->getUsu_int_codigo(), $usuario->getPerfil()->getPef_int_codigo(), $usuario->getUsu_var_nome(), $usuario->getUsu_var_identificador(), $usuario->getUsu_var_email(), $senha, $usuario->getUsu_cha_status(), $usuario->getUsu_var_motivo(), $usuario->getUsu_var_token(), formataArquivoURL('usuario', $usuario->getUsu_var_foto(false)), $usuario->getUsu_cha_validado());
        try {
            $usuario_old = $this->selectById($usuario);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_upd(?,?,?,?,?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                if ($usuario->getUsu_var_foto(false) != $usuario_old->getUsu_var_foto(false)) {
                    deleteUpload('usuario', formataArquivoURL('usuario', $usuario_old->getUsu_var_foto(false)));
                }
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function delete($usuario) {

        $return = array();
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $usuario_old = $this->selectById($usuario);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_del(?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                deleteUpload('usuario', formataArquivoURL('usuario', $usuario_old->getUsu_var_foto(false)));
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (Exception $e) {
            $return["status"] = false;
            $return["msg"] = $e->getMessage();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function validarIdentificador($usuario) {

        $return = array();
        $param = array("is", $usuario->getUsu_int_codigo(), $usuario->getUsu_var_identificador());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_validar(?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $mysql->close();
        } catch (Exception $e) {
            $return["status"] = false;
            $return["msg"] = $e->getMessage();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function atualizar($usuario) {
        $return = array();
        $param = array("iisssssssss", $usuario->getUsu_int_codigo(), $usuario->getPerfil()->getPef_int_codigo(), $usuario->getUsu_var_nome(), $usuario->getUsu_var_identificador(), $usuario->getUsu_var_email(), null, $usuario->getUsu_cha_status(), $usuario->getUsu_var_motivo(), $usuario->getUsu_var_token(), formataArquivoURL('usuario', $usuario->getUsu_var_foto(false)), $usuario->getUsu_cha_validado());
        try {
            $usuario_old = $this->selectById($usuario);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_upd(?,?,?,?,?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                if ($usuario->getUsu_var_foto() != $usuario_old->getUsu_var_foto()) {
                    deleteUpload('usuario', formataArquivoURL('usuario', $usuario_old->getUsu_var_foto(false)));
                }
                $ctx_pef = getPerfilSessao();
                $ctx_emp = getEmpresaSessao();
                $usuario = $this->selectById($usuario);
                unset($_SESSION["usuario"]);
                unset($_SESSION["pef_int_codigo"]);
                $_SESSION["usuario"] = serialize($usuario);
                if (!is_null($ctx_pef)) {
                    setPerfilSessao($ctx_pef, $ctx_emp);
                } else {
                    $this->carregarPermissoes();
                }
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function autenticar($usuario) {
        $return = array();
        $param = array("ss", $usuario->getUsu_var_identificador(), md5($usuario->getUsu_var_senha()));
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_autenticar(?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            if ($return["status"]) {
                $usuario->setUsu_int_codigo($mysql->res[2]);
                $usuario = $this->selectById($usuario);
                setSessao($usuario->getUsu_int_codigo());
                unset($_SESSION["usuario"]);
                unset($_SESSION["pef_int_codigo"]);
                $_SESSION["usuario"] = serialize($usuario);
                $this->iniciarContexto();
                salvarEvento('S', 'Autenticação realizada com Sucesso', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
            } else {
                unset($_SESSION["usuario"]);
                salvarEvento('A', 'Autenticação não realizada', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            unset($_SESSION["usuario"]);
            unset($_SESSION["pef_int_codigo"]);
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function logarComo($usuario) {
        $return = array();
        $return["status"] = true;
        $return["msg"] = "Usuario não encontrado";
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("SELECT COUNT(usu_int_codigo) FROM usuario WHERE usu_int_codigo = ?;", $param);
            $mysql->fetch();
            if ($mysql->res[0] == 1) {
                $return["status"] = true;
                $return["msg"] = "Logar como outro usuário com sucesso";
                $usuario = $this->selectById($usuario);
                setSessao($usuario->getUsu_int_codigo());
                salvarEvento('S', 'Logar como outro usuário com sucesso', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
                unset($_SESSION["usuario"]);
                unset($_SESSION["pef_int_codigo"]);
                $_SESSION["usuario"] = serialize($usuario);
                $this->iniciarContexto();
            } else {
                $return["status"] = false;
                $return["msg"] = "Usuário não encontrado";
                salvarEvento('E', 'Logar como outro usuário não realizado', 'Usuário: ' . $usuario->getUsu_int_codigo() . ' - Mensagem: ' . $return["msg"]);
                unset($_SESSION["usuario"]);
                unset($_SESSION["pef_int_codigo"]);
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            unset($_SESSION["usuario"]);
            unset($_SESSION["pef_int_codigo"]);
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /**
     * Retorna os contextos (perfil + empresa) que o usuário pode escolher.
     * Chave = "perfil|empresa" (empresa 0 quando o perfil não é de empresa); valor = descrição.
     * Vem dos vínculos ativos (usuario_vinculo) e, se $incluirTroca, dos perfis de troca (perfil_troca).
     * Enquanto o usuário não tiver nenhum vínculo, vale o perfil cadastrado no próprio usuário.
     *
     * @param int $usu_int_codigo
     * @param bool $incluirTroca
     * @return array
     */
    public function buscarContextos($usu_int_codigo, $incluirTroca = true) {
        $mysql = new GDbMysql();
        $sql = "SELECT CONCAT(v.pef_int_codigo, '|', IFNULL(v.emp_int_codigo, 0)) AS codigo, CONCAT(pef.pef_var_descricao, IF(emp.emp_int_codigo IS NULL, '', CONCAT(' - ', emp.emp_var_nome))) AS descricao "
                . "FROM usuario_vinculo v "
                . "INNER JOIN perfil pef ON (pef.pef_int_codigo = v.pef_int_codigo AND pef.pef_cha_status = 'A') "
                . "LEFT JOIN empresa emp ON (emp.emp_int_codigo = v.emp_int_codigo) "
                . "WHERE v.usu_int_codigo = ? AND v.usv_cha_status = 'A' AND (v.emp_int_codigo IS NULL OR emp.emp_cha_status = 'A')";
        $param = array("i", $usu_int_codigo);
        $temVinculo = $mysql->executeValue("SELECT COUNT(*) FROM usuario_vinculo WHERE usu_int_codigo = ? AND usv_cha_status = 'A';", array("i", $usu_int_codigo)) > 0;
        if (!$temVinculo) {
            // usuário ainda sem vínculo: vale o perfil do próprio cadastro
            $sql = "SELECT CONCAT(pef.pef_int_codigo, '|0') AS codigo, pef.pef_var_descricao AS descricao FROM usuario usu INNER JOIN perfil pef ON (pef.pef_int_codigo = usu.pef_int_codigo AND pef.pef_cha_status = 'A') WHERE usu.usu_int_codigo = ?";
        }
        if ($incluirTroca) {
            $sql .= " UNION SELECT CONCAT(pef.pef_int_codigo, '|0'), pef.pef_var_descricao FROM perfil_troca pt INNER JOIN perfil pef ON (pef.pef_int_codigo = pt.pef_int_codigo_troca AND pef.pef_cha_status = 'A') "
                    . "WHERE pt.pef_int_codigo IN (" . ($temVinculo ? "SELECT pef_int_codigo FROM usuario_vinculo WHERE usu_int_codigo = ? AND usv_cha_status = 'A' AND emp_int_codigo IS NULL" : "SELECT pef_int_codigo FROM usuario WHERE usu_int_codigo = ?") . ")";
            $param[0] .= "i";
            $param[] = $usu_int_codigo;
        }
        $sql .= " ORDER BY 2";
        return $mysql->executeCombo($sql, $param);
    }

    /**
     * Verifica se o usuário pode usar o perfil (e a empresa) informados
     *
     * @param int $usu_int_codigo
     * @param int $pef_int_codigo
     * @param int $emp_int_codigo 0 quando o perfil não é de empresa
     * @return bool
     */
    public function contextoPermitido($usu_int_codigo, $pef_int_codigo, $emp_int_codigo) {
        return array_key_exists((int) $pef_int_codigo . '|' . (int) $emp_int_codigo, $this->buscarContextos($usu_int_codigo));
    }

    /**
     * Define o contexto (perfil + empresa) logo após o login: se o usuário tem exatamente
     * um vínculo ativo, entra direto; se tem vários, fica sem perfil e é levado à tela de escolha.
     * Sem nenhum vínculo, usa o perfil do cadastro do usuário (comportamento anterior).
     */
    public function iniciarContexto() {
        unset($_SESSION["arr_permissao"]);
        unset($_SESSION["pef_int_codigo"]);
        unset($_SESSION["emp_int_codigo"]);
        unset($_SESSION["emp_var_nome"]);
        unset($_SESSION["emp_var_marca"]);
        $_SESSION["qtd_contextos"] = 0;
        $usuario = getUsuarioSessao();
        if (!is_null($usuario)) {
            $vinculos = $this->buscarContextos($usuario->getUsu_int_codigo(), false);
            $_SESSION["qtd_contextos"] = count($this->buscarContextos($usuario->getUsu_int_codigo()));
            if (count($vinculos) == 1) {
                $partes = explode("|", (string) array_key_first($vinculos));
                setPerfilSessao((int) $partes[0], (int) $partes[1]);
            }
        }
    }

    public function carregarPermissoes() {
        unset($_SESSION["arr_permissao"]);
        $usuario = getUsuarioSessao();
        if (!is_null($_SESSION["usuario"])) {
            $param = array("i", $usuario->getPerfil()->getPef_int_codigo());
            try {
                $mysql = new GDbMysql();
                $mysql->execute("SELECT pem_var_codigo FROM perfil_permissao WHERE pef_int_codigo = ?;", $param);
                while ($mysql->fetch()) {
                    $_SESSION["arr_permissao"][] = $mysql->res[0];
                }
                $mysql->close();
                $_SESSION["pef_int_codigo"] = $usuario->getPerfil()->getPef_int_codigo();
            } catch (GDbException $e) {
                unset($_SESSION["arr_permissao"]);
                unset($_SESSION["pef_int_codigo"]);
                salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
            }
        }
    }

    /** @param Usuario $usuario */
    public function alterarSenha($usuario) {

        $return = array();
        $usuarioSessao = getUsuarioSessao();
        $param = array("iss", $usuarioSessao->getUsu_int_codigo(), md5($usuario->getUsu_var_senha()), md5($usuario->getUsu_var_senha_new()));
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_alterar_senha(?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            if ($return["status"]) {
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
                $this->avisarSenhaAlterada($usuarioSessao);
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', 'Erro ao tentar alterar a senha', 'Usuário: ' . $usuarioSessao->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
        }
        return $return;
    }

    /** Avisa por e-mail que a senha foi alterada (a falha no envio nunca atrapalha a alteração). */
    private function avisarSenhaAlterada($usuario) {
        try {
            $email = new GEmail();
            $email->setMensagem(gerarEmailSenhaAlterada($usuario));
            $email->setAssunto("Sua senha foi alterada");
            $email->setDestinatario($usuario->getUsu_var_nome() . "<" . $usuario->getUsu_var_email() . ">");
            $email->enviar();
        } catch (Throwable $e) {
            salvarEvento('E', 'Envio do aviso de senha alterada', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - ' . $e->getMessage());
        }
    }

    /** @param Usuario $usuario */
    public function esqueciSenha($usuario, $enviarEmail = true) {
        $token = uniqid();
        $return = array();
        $usuario = $this->selectByEmail($usuario);
        $param = array("ss", $usuario->getUsu_var_email(), $token);
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_esqueci(?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["token"] = $token;
            if ($return["status"] && $enviarEmail) {
                $email = new GEmail();
                $mensagem = gerarEmailEsqueciSenha($usuario, $token);
                $email->setMensagem($mensagem);
                $email->setAssunto("Recuperar sua Senha");
                $email->setDestinatario($usuario->getUsu_var_nome() . "<" . $usuario->getUsu_var_email() . ">");
                $returnEmail = $email->enviar();
                if ($returnEmail["status"]) {
                    $return["msg"] = "Você solicitou a recuperação de sua senha de acesso do " . SYS_NOME . ", será necessário criar uma nova senha e confirmar essa solicitação.<br/>Para isso, acesse seu e-mail e clique no link de alteração de senha.<br><br><strong>OBS.: Caso não receba o email, verifique se está na caixa de spam ou lixo eletrônico.</strong>";
                    $tipo = 'S';
                } else {
                    $return["status"] = false;
                    $return["msg"] = "Não foi possível enviar um email com o link da alteração de senha, favor entrar em contato através do endereço: <a href=\"mailto:" . CONTATO . "\" target=\"_blanc\">" . CONTATO . "</a>.";
                    $tipo = 'E';
                }
                salvarEvento($tipo, 'Envio de email pelo esqueci minha senha', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $returnEmail["msg"]);
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function ifExists($usuario) {
        $retorno = false;
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE usu.usu_int_codigo = ?;", $param);
            $mysql->fetch();
            $retorno = ($mysql->res[0] > 0) ? true : false;
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            $retorno = false;
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $retorno;
    }

    /** @param Usuario $usuario */
    public function validateToken($usuario) {

        $return = array();
        $param = array("s", $usuario->getUsu_var_token());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_validar_token(?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["usu_int_codigo"] = $mysql->res[2];
            $return["autenticar"] = $mysql->res[3];
            if ($return["status"]) {
                if ($return["autenticar"]) {
                    $usuario->setUsu_int_codigo($mysql->res[2]);
                    $usuario = $this->selectById($usuario);
                    setSessao($usuario->getUsu_int_codigo());
                    unset($_SESSION["usuario"]);
                    $_SESSION["usuario"] = serialize($usuario);
                    $this->carregarPermissoes();
                }
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $tipo = ($return["status"]) ? 'S' : 'E';
            salvarEvento($tipo, 'Validação de Token do cadastro do usuário.', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function validateTokenSenha($usuario) {

        $return = array();
        $param = array("ss", $usuario->getUsu_var_token(), md5($usuario->getUsu_var_senha_new()));
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_validar_token_esqueci(?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["usu_int_codigo"] = $mysql->res[2];
            $return["autenticar"] = $mysql->res[3];
            if ($return["status"]) {
                if ($return["autenticar"]) {
                    $usuario->setUsu_int_codigo($mysql->res[2]);
                    $usuario = $this->selectById($usuario);
                    setSessao($usuario->getUsu_int_codigo());
                    unset($_SESSION["usuario"]);
                    $_SESSION["usuario"] = serialize($usuario);
                    $this->carregarPermissoes();
                }
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $tipo = ($return["status"]) ? 'S' : 'E';
            salvarEvento($tipo, 'Validação de Token da senha do usuário.', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $return["msg"]);
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    public function gerarNovaSenha($usuario) {
        $token = uniqid();
        $arrSenha = explode('.', uniqid(rand(), true));
        $senha = $arrSenha[1];
        $return = array();
        $param = array("ssi", md5($senha), $token, $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("UPDATE usuario SET usu_var_senha = ?, usu_var_token = ? WHERE usu_int_codigo = ?;", $param, false);
            $usuario = $this->selectById($usuario);
            $email = new GEmail();
            $mensagem = gerarEmailCadastro($usuario, $usuario->getUsu_var_token(), $senha);
            $email->setMensagem($mensagem);
            $email->setAssunto("Bem-vindo ao " . SYS_NOME);
            $email->setDestinatario($usuario->getUsu_var_nome() . "<" . $usuario->getUsu_var_email() . ">");
            $returnEmail = $email->enviar();
            if ($returnEmail["status"]) {
                $return["status"] = true;
                $return["msg"] = "Email com link de ativação enviado com sucesso.";
            } else {
                $return["status"] = false;
                $return["msg"] = "Não foi possível enviar um email com o link de ativação.";
            }
            $tipo = ($returnEmail["status"]) ? 'S' : 'E';
            salvarEvento($tipo, 'Geração de nova senha para usuário.', 'Usuário: ' . $usuario->getUsu_var_identificador() . ' - Mensagem: ' . $returnEmail["msg"]);
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    public function verificaExisteIdentficador($usu_var_identificador) {
        $return = array();
        $param = array("s", $usu_var_identificador);
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE usu_var_identificador = ?;", $param);
            $mysql->fetch();
            if ($mysql->res[0] > 0) {
                $return["status"] = false;
                $return["msg"] = "Usuário existente, favor informar outro.";
            } else {
                $return["status"] = true;
                $return["msg"] = "Não existe usuário com esse identificador.";
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    public function verificaExisteEmail($usu_var_email, $usu_int_codigo = null) {
        $return = array();
        try {
            $mysql = new GDbMysql();
            if ($usu_int_codigo != null) {
                $param = array("si", $usu_var_email, $usu_int_codigo);
                $mysql->execute($this->sqlCount . " WHERE usu_var_email = ? AND usu_int_codigo <> ?;", $param);
            } else {
                $param = array("s", $usu_var_email);
                $mysql->execute($this->sqlCount . " WHERE usu_var_email = ?;", $param);
            }
            $mysql->fetch();
            if ($mysql->res[0] > 0) {
                $return["status"] = false;
                $return["msg"] = "E-mail existente, favor informar outro.";
            } else {
                $return["status"] = true;
                $return["msg"] = "Não existe usuário com esse e-mail.";
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Usuario $usuario */
    public function cadastrarse($usuario) {
        if (buscarParametro('EMAIL_ATIVACAO') == 'V') {
            $token = uniqid();
            $validado = 0;
        } else {
            $token = $usuario->getUsu_var_token();
            $validado = 2;
        }

        $return = array();
        $param = array("isssssssss", $usuario->getPerfil()->getPef_int_codigo(), $usuario->getUsu_var_nome(), $usuario->getUsu_var_identificador(), $usuario->getUsu_var_email(), md5($usuario->getUsu_var_senha()), $usuario->getUsu_cha_status(), $usuario->getUsu_var_motivo(), $token, formataArquivoURL('usuario', $usuario->getUsu_var_foto(false)), $validado);
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_usuario_ins(?,?,?,?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["insertId"] = $mysql->res[2];
            $return["autenticar"] = $mysql->res[3];
            if ($return["status"]) {
                $return["msg"] = 'Parabéns, seu cadastro no ' . SYS_NOME . ' foi realizado com sucesso!';
                $usuario->setUsu_int_codigo($mysql->res[2]);
                $usuario = $this->selectById($usuario);
                if (buscarParametro('EMAIL_ATIVACAO') == 'V') {
                    $email = new GEmail();
                    $mensagem = gerarEmailCadastro($usuario, $token);
                    $email->setMensagem($mensagem);
                    $email->setAssunto('Bem-vindo(a) ao ' . SYS_NOME);
                    $email->setDestinatario($usuario->getUsu_var_nome() . "<" . $usuario->getUsu_var_email() . ">");
                    $returnEmail = $email->enviar();
                    $return["msg"] .= ($returnEmail["status"]) ? '<br/>Para ter acesso ao sistema, precisamos primeiro ativar sua conta, acesse seu email e clique no link de ativação enviado pelo sistema.<br><br><strong>OBS.: Caso não receba o email na caixa de entrada, verifique se está na caixa de spam ou lixo eletrônico.</strong>' : '<br/>Mas não foi possível enviar um email com o link de ativação. Favor entrar em contato com o nosso suporte através do email <a href="mailto:' . CONTATO . '">' . CONTATO . '</a>.';
                    $tipo = ($returnEmail["status"]) ? 'S' : 'E';
                    salvarEvento($tipo, 'Envio de email ao cadastrar-se', $returnEmail["msg"]);
                } else {
                    if ($return["autenticar"]) {
                        setSessao($usuario->getUsu_int_codigo());
                        unset($_SESSION[SYS_MODULO]["usuario"]);
                        $_SESSION[SYS_MODULO]["usuario"] = serialize($usuario);
                        $this->carregarPermissoes();
                    }
                    salvarEvento('S', 'Usuário cadastrado e ativo', 'O usuário: ' . $usuario->getUsu_var_identificador() . ' foi cadastrado e já teve seu acesso liberado sem necessidade de ativação por e-mail');
                }
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    private function carregarObjeto($mysql, $loadObj = true) {
        $usuario = new Usuario();
        $usuario->setUsu_int_codigo($mysql->res["usu_int_codigo"]);

        $perfil = new Perfil();
        $perfil->setPef_int_codigo($mysql->res["pef_int_codigo"]);
        $perfil->setPef_var_descricao($mysql->res["pef_var_descricao"]);
        $perfil->setPef_cha_status($mysql->res["pef_cha_status"]);
        $perfil->setPef_cha_status_format($mysql->res["pef_cha_status_format"]);

        $usuario->setPerfil($perfil);
        $usuario->setUsu_var_nome($mysql->res["usu_var_nome"]);
        $usuario->setUsu_var_identificador($mysql->res["usu_var_identificador"]);
        $usuario->setUsu_var_email($mysql->res["usu_var_email"]);
        $usuario->setUsu_var_senha($mysql->res["usu_var_senha"]);
        $usuario->setUsu_cha_status($mysql->res["usu_cha_status"]);
        $usuario->setUsu_cha_status_format($mysql->res["usu_cha_status_format"]);
        $usuario->setUsu_var_motivo($mysql->res["usu_var_motivo"]);
        $usuario->setUsu_dti_criacao($mysql->res["usu_dti_criacao"]);
        $usuario->setUsu_dti_criacao_format($mysql->res["usu_dti_criacao_format"]);
        $usuario->setUsu_var_token($mysql->res["usu_var_token"]);
        $usuario->setUsu_var_foto($mysql->res["usu_var_foto"]);
        $usuario->setUsu_cha_validado($mysql->res["usu_cha_validado"]);
        $usuario->setUsu_cha_validado_format($mysql->res["usu_cha_validado_format"]);
        $usuario->setUsu_dti_ultimo($mysql->res["usu_dti_ultimo"]);
        $usuario->setUsu_dti_ultimo_format($mysql->res["usu_dti_ultimo_format"]);
        $usuario->setUsu_var_sessao($mysql->res["usu_var_sessao"]);
        return $usuario;
    }

}

?>