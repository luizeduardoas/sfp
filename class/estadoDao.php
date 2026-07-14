<?php

require_once(ROOT_SYS_CLASS . "estado.php");

class EstadoDao {

    private $est_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {

        global $__arrayAtivo;
        $this->est_cha_status = gerarCase("est_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT est.est_cha_sigla,est.est_var_descricao,$this->est_cha_status FROM estado est ";
        $this->sqlCount = "SELECT COUNT(est_cha_sigla) FROM estado est ";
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

    /** @param Estado $estado */
    public function ifExists($estado) {
        $retorno = false;
        $param = array("s", $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE est.est_cha_sigla = ?  ", $param);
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

    /** @param Estado $estado */
    public function selectById($estado, $loadObj = true) {
        $param = array("s", $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE est.est_cha_sigla = ?  ", $param);
            if ($mysql->fetch()) {
                $estado = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $estado;
    }

    /** @param Estado $estado */
    public function insert($estado) {

        $return = array();
        $param = array("sss", $estado->getEst_var_descricao(), $estado->getEst_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_estado_ins(?,?,?);", $param);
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

    /** @param Estado $estado */
    public function update($estado) {

        $return = array();
        $param = array("sss", $estado->getEst_cha_sigla(), $estado->getEst_var_descricao(), $estado->getEst_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_estado_upd(?,?,?);", $param);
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

    /** @param Estado $estado */
    public function delete($estado) {

        $return = array();
        $param = array("s", $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_estado_del(?);", $param);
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
        $estado = new Estado();
        $estado->setEst_cha_sigla($mysql->res["est_cha_sigla"]);
        $estado->setEst_var_descricao($mysql->res["est_var_descricao"]);
        $estado->setEst_cha_status($mysql->res["est_cha_status"]);
        $estado->setEst_cha_status_format($mysql->res["est_cha_status_format"]);

        return $estado;
    }

}
