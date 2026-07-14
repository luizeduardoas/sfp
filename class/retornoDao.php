<?php

require_once(ROOT_SYS_CLASS . "retorno.php");

class RetornoDao {

    private $sql;
    private $sqlCount;

    function __construct() {

        $this->sql = "SELECT ret.ret_cha_codigo,ret.ret_var_descricao,ret.ret_var_video FROM retorno ret ";
        $this->sqlCount = "SELECT COUNT(ret_cha_codigo) FROM retorno ret ";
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

    /** @param Retorno $retorno */
    public function ifExists($retorno) {
        $retorno = false;
        $param = array("s", $retorno->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE ret.ret_cha_codigo = ?  ", $param);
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

    /** @param Retorno $retorno */
    public function selectById($retorno, $loadObj = true) {
        $param = array("s", $retorno->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ret.ret_cha_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $retorno = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $retorno;
    }

    /** @param Retorno $retorno */
    public function insert($retorno) {

        $return = array();
        $param = array("sss", $retorno->getRet_cha_codigo(), $retorno->getRet_var_descricao(), $retorno->getRet_var_video());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_retorno_ins(?,?,?);", $param);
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

    /** @param Retorno $retorno */
    public function update($retorno) {

        $return = array();
        $param = array("sss", $retorno->getRet_cha_codigo(), $retorno->getRet_var_descricao(), $retorno->getRet_var_video);
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_retorno_upd(?,?,?);", $param);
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

    /** @param Retorno $retorno */
    public function delete($retorno) {

        $return = array();
        $param = array("s", $retorno->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_retorno_del(?);", $param);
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
        $retorno = new Retorno();
        $retorno->setRet_cha_codigo($mysql->res["ret_cha_codigo"]);
        $retorno->setRet_var_descricao($mysql->res["ret_var_descricao"]);
        $retorno->setRet_var_video($mysql->res["ret_var_video"]);

        return $retorno;
    }

}
