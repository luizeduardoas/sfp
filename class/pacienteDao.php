<?php

require_once(ROOT_SYS_CLASS . "paciente.php");

class PacienteDao {

    private $pac_cha_sexo;
    private $pac_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayAtivo, $__arraySexo;
        $this->pac_cha_sexo = gerarCase("pac_cha_sexo", $__arraySexo, false);
        $this->pac_cha_status = gerarCase("pac_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT pac.pac_int_codigo,pac.pac_var_nome,pac.pac_var_cpf,$this->pac_cha_sexo,pac.pac_int_idade,$this->pac_cha_status FROM paciente pac ";
        $this->sqlCount = "SELECT COUNT(pac_int_codigo) FROM paciente pac ";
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

    /** @param Paciente $paciente */
    public function ifExists($paciente) {
        $retorno = false;
        $param = array("i", $paciente->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE pac.pac_int_codigo = ?  ", $param);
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

    /** @param Paciente $paciente */
    public function selectById($paciente, $loadObj = true) {
        $param = array("i", $paciente->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pac.pac_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $paciente = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $paciente;
    }

    /** @param Paciente $paciente */
    public function selectByCpf($paciente, $loadObj = true) {
        $param = array("s", $paciente->getPac_var_cpf());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pac.pac_var_cpf = ?  ", $param);
            if ($mysql->fetch()) {
                $paciente = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $paciente;
    }

    /** @param Paciente $paciente */
    public function insert($paciente) {

        $return = array();
        $param = array("sssis", $paciente->getPac_var_nome(), $paciente->getPac_var_cpf(), $paciente->getPac_cha_sexo(), $paciente->getPac_int_idade(), $paciente->getPac_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_paciente_ins(?,?,?,?,?);", $param);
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

    /** @param Paciente $paciente */
    public function update($paciente) {

        $return = array();
        $param = array("isssis", $paciente->getPac_int_codigo(), $paciente->getPac_var_nome(), $paciente->getPac_var_cpf(), $paciente->getPac_cha_sexo(), $paciente->getPac_int_idade(), $paciente->getPac_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_paciente_upd(?,?,?,?,?,?);", $param);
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

    /** @param Paciente $paciente */
    public function delete($paciente) {

        $return = array();
        $param = array("i", $paciente->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_paciente_del(?);", $param);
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
        $paciente = new Paciente();
        $paciente->setPac_int_codigo($mysql->res["pac_int_codigo"]);
        $paciente->setPac_var_nome($mysql->res["pac_var_nome"]);
        $paciente->setPac_var_cpf($mysql->res["pac_var_cpf"]);
        $paciente->setPac_cha_sexo($mysql->res["pac_cha_sexo"]);
        $paciente->setPac_cha_sexo_format($mysql->res["pac_cha_sexo_format"]);
        $paciente->setPac_int_idade($mysql->res["pac_int_idade"]);
        $paciente->setPac_cha_status($mysql->res["pac_cha_status"]);
        $paciente->setPac_cha_status_format($mysql->res["pac_cha_status_format"]);

        return $paciente;
    }

}
