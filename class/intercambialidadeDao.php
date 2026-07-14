<?php

require_once(ROOT_SYS_CLASS . "intercambialidade.php");

class IntercambialidadeDao {

    private $sql;
    private $sqlCount;

    function __construct() {

        $this->sql = "SELECT i.int_int_codigo,i.int_var_descricao FROM intercambialidade i ";
        $this->sqlCount = "SELECT COUNT(int_int_codigo) FROM intercambialidade i ";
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

    /** @param Intercambialidade $intercambialidade */
    public function ifExists($intercambialidade) {
        $retorno = false;
        $param = array("i", $intercambialidade->getInt_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE i.int_int_codigo = ?  ", $param);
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

    /** @param Intercambialidade $intercambialidade */
    public function selectById($intercambialidade, $loadObj = true) {
        $param = array("i", $intercambialidade->getInt_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE i.int_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $intercambialidade = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $intercambialidade;
    }

    /** @param Intercambialidade $intercambialidade */
    public function insert($intercambialidade) {

        $return = array();
        $param = array("s", $intercambialidade->getInt_var_descricao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_intercambialidade_ins(?);", $param);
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

    /** @param Intercambialidade $intercambialidade */
    public function update($intercambialidade) {

        $return = array();
        $param = array("is", $intercambialidade->getInt_int_codigo(), $intercambialidade->getInt_var_descricao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_intercambialidade_upd(?,?);", $param);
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

    /** @param Intercambialidade $intercambialidade */
    public function delete($intercambialidade) {

        $return = array();
        $param = array("i", $intercambialidade->getInt_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_intercambialidade_del(?);", $param);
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
        $intercambialidade = new Intercambialidade();
        $intercambialidade->setInt_int_codigo($mysql->res["int_int_codigo"]);
        $intercambialidade->setInt_var_descricao($mysql->res["int_var_descricao"]);

        return $intercambialidade;
    }

}
