<?php

require_once(ROOT_SYS_CLASS . "medico.php");

class MedicoDao {

    private $med_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {

        global $__arrayAtivo;
        $this->med_cha_status = gerarCase("med_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT med.med_int_codigo,med.med_var_nome,med.med_var_crm,med.med_cha_uf,$this->med_cha_status FROM medico med ";
        $this->sqlCount = "SELECT COUNT(med_int_codigo) FROM medico med ";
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

    /** @param Medico $medico */
    public function ifExists($medico) {
        $retorno = false;
        $param = array("i", $medico->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE med.med_int_codigo = ?  ", $param);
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

    /** @param Medico $medico */
    public function selectById($medico, $loadObj = true) {
        $param = array("i", $medico->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.med_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $medico = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medico;
    }

    /** @param Medico $medico */
    public function selectByCrm($medico, $loadObj = true) {
        $param = array("ss", Medico::normalizarCrm($medico->getMed_var_crm()), Medico::normalizarUf($medico->getMed_cha_uf()));
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.med_var_crm = ? AND med.med_cha_uf = ?  ", $param);
            if ($mysql->fetch()) {
                $medico = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medico;
    }

    /** @param Medico $medico */
    public function insert($medico) {

        $return = array();
        $param = array("ssss", $medico->getMed_var_nome(), Medico::normalizarCrm($medico->getMed_var_crm()), Medico::normalizarUf($medico->getMed_cha_uf()), $medico->getMed_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medico_ins(?,?,?,?);", $param);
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

    /** @param Medico $medico */
    public function update($medico) {

        $return = array();
        $param = array("issss", $medico->getMed_int_codigo(), $medico->getMed_var_nome(), Medico::normalizarCrm($medico->getMed_var_crm()), Medico::normalizarUf($medico->getMed_cha_uf()), $medico->getMed_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medico_upd(?,?,?,?,?);", $param);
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

    /** @param Medico $medico */
    public function delete($medico) {

        $return = array();
        $param = array("i", $medico->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medico_del(?);", $param);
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
        $medico = new Medico();
        $medico->setMed_int_codigo($mysql->res["med_int_codigo"]);
        $medico->setMed_var_nome($mysql->res["med_var_nome"]);
        $medico->setMed_var_crm($mysql->res["med_var_crm"]);
        $medico->setMed_cha_uf($mysql->res["med_cha_uf"]);
        $medico->setMed_cha_status($mysql->res["med_cha_status"]);
        $medico->setMed_cha_status_format($mysql->res["med_cha_status_format"]);

        return $medico;
    }

}
