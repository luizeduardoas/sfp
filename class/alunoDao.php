<?php

require_once(ROOT_SYS_CLASS . "aluno.php");

GF::import(array("usuario", "estado"));

class AlunoDao {

    private $sql;
    private $sqlCount;

    function __construct() {

        $this->sql = "SELECT alu.alu_int_codigo,alu.usu_int_codigo,alu.use_int_codigo,alu.alu_var_nome,alu.est_cha_sigla FROM aluno alu ";
        $this->sqlCount = "SELECT COUNT(alu_int_codigo) FROM aluno alu ";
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

    /** @param Aluno $aluno */
    public function ifExists($aluno) {
        $retorno = false;
        $param = array("i", $aluno->getAlu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE alu.alu_int_codigo = ?  ", $param);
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

    /** @param Aluno $aluno */
    public function selectById($aluno, $loadObj = true) {
        $param = array("i", $aluno->getAlu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE alu.alu_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $aluno = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $aluno;
    }

    /** @param Usuario $usuario */
    public function selectByUsuario($usuario, $loadObj = true) {
        $array = array();
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE alu.usu_int_codigo = ? ", $param);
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

    /** @param Estado $estado */
    public function selectByEstado($estado, $loadObj = true) {
        $array = array();
        $param = array("s", $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE alu.est_cha_sigla = ? ", $param);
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

    /** @param Aluno $aluno */
    public function insert($aluno) {

        $return = array();
        $param = array("iiss", $aluno->getUsuario()->getUsu_int_codigo(), $aluno->getUse_int_codigo(), $aluno->getAlu_var_nome(), $aluno->getEstado()->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_aluno_ins(?,?,?,?);", $param);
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
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Aluno $aluno */
    public function insertUsuario($aluno) {
        $usuario = $aluno->getUsuario();
        $return = array();
        $param = array("isssssssssssi", $usuario->getPerfil()->getPef_int_codigo(), $usuario->getUsu_var_nome(), seVazioRetorneNulo($usuario->getUsu_var_identificador()), $usuario->getUsu_var_email(), md5($usuario->getUsu_var_senha()), $usuario->getUsu_cha_status(), $usuario->getUsu_var_motivo(), $usuario->getUsu_var_token(), formataArquivoURL('usuario', $usuario->getUsu_var_foto()), $usuario->getUsu_cha_validado(), $aluno->getAlu_var_nome(), $aluno->getEstado()->getEst_cha_sigla(), $aluno->getUse_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_aluno_ins_usuario(?,?,?,?,?,?,?,?,?,?,?,?,?);", $param);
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
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Aluno $aluno */
    public function update($aluno) {

        $return = array();
        $param = array("iiiss", $aluno->getAlu_int_codigo(), $aluno->getUsuario()->getUsu_int_codigo(), $aluno->getUse_int_codigo(), $aluno->getAlu_var_nome(), $aluno->getEstado()->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_aluno_upd(?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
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
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Aluno $aluno */
    public function delete($aluno) {

        $return = array();
        $param = array("i", $aluno->getAlu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_aluno_del(?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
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
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    private function carregarObjeto($mysql, $loadObj = true) {
        $aluno = new Aluno();
        $aluno->setAlu_int_codigo($mysql->res["alu_int_codigo"]);

        $usuario = new Usuario();
        $usuario->setUsu_int_codigo($mysql->res["usu_int_codigo"]);
        if ($loadObj) {
            $usuarioDao = new UsuarioDao();
            $usuario = $usuarioDao->selectById($usuario);
        }
        $aluno->setUsuario($usuario);

        $aluno->setUse_int_codigo($mysql->res["use_int_codigo"]);
        $aluno->setAlu_var_nome($mysql->res["alu_var_nome"]);

        $estado = new Estado();
        $estado->setEst_cha_sigla($mysql->res["est_cha_sigla"]);
        if ($loadObj) {
            $estadoDao = new EstadoDao();
            $estado = $estadoDao->selectById($estado);
        }
        $aluno->setEstado($estado);


        return $aluno;
    }

}
