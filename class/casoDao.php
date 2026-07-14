<?php

require_once(ROOT_SYS_CLASS . "caso.php");

GF::import(array("paciente", "medico"));

class CasoDao {

    private $cas_cha_status;
    private $cas_dat_prescricao;
    private $sql;
    private $sqlCount;

    function __construct() {

        global $__arrayAtivo;
        $this->cas_cha_status = gerarCase("cas_cha_status", $__arrayAtivo, false);
        $this->cas_dat_prescricao = gerarDate_format("cas_dat_prescricao", false, "%d/%m/%Y");
        $this->sql = "SELECT cas.cas_int_codigo,cas.pac_int_codigo,cas.med_int_codigo,cas.cas_var_titulo,$this->cas_cha_status,$this->cas_dat_prescricao FROM caso cas ";
        $this->sqlCount = "SELECT COUNT(cas_int_codigo) FROM caso cas ";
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

    /** @param Caso $caso */
    public function ifExists($caso) {
        $retorno = false;
        $param = array("i", $caso->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE cas.cas_int_codigo = ?  ", $param);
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

    /** @param Caso $caso */
    public function selectById($caso, $loadObj = true) {
        $param = array("i", $caso->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE cas.cas_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $caso = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $caso;
    }

    /** @param Paciente $paciente */
    public function selectByPaciente($paciente, $loadObj = true) {
        $array = array();
        $param = array("i", $paciente->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE cas.pac_int_codigo = ? ", $param);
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

    /** @param Medico $medico */
    public function selectByMedico($medico, $loadObj = true) {
        $array = array();
        $param = array("i", $medico->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE cas.med_int_codigo = ? ", $param);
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

    /** @param Caso $caso */
    public function insert($caso) {

        $return = array();
        $param = array("iisss", $caso->getPaciente()->getPac_int_codigo(), $caso->getMedico()->getMed_int_codigo(), $caso->getCas_var_titulo(), $caso->getCas_cha_status(), $caso->getCas_dat_prescricao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_caso_ins(?,?,?,?,?);", $param);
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

    /** @param Caso $caso */
    public function update($caso) {

        $return = array();
        $param = array("iiisss", $caso->getCas_int_codigo(), $caso->getPaciente()->getPac_int_codigo(), $caso->getMedico()->getMed_int_codigo(), $caso->getCas_var_titulo(), $caso->getCas_cha_status(), $caso->getCas_dat_prescricao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_caso_upd(?,?,?,?,?,?);", $param);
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

    /** @param Caso $caso */
    public function delete($caso) {

        $return = array();
        $param = array("i", $caso->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_caso_del(?);", $param);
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
        $caso = new Caso();
        $caso->setCas_int_codigo($mysql->res["cas_int_codigo"]);

        $paciente = new Paciente();
        $paciente->setPac_int_codigo($mysql->res["pac_int_codigo"]);
        if ($loadObj) {
            $pacienteDao = new PacienteDao();
            $paciente = $pacienteDao->selectById($paciente);
        }
        $caso->setPaciente($paciente);


        $medico = new Medico();
        $medico->setMed_int_codigo($mysql->res["med_int_codigo"]);
        if ($loadObj) {
            $medicoDao = new MedicoDao();
            $medico = $medicoDao->selectById($medico);
        }
        $caso->setMedico($medico);

        $caso->setCas_var_titulo($mysql->res["cas_var_titulo"]);
        $caso->setCas_cha_status($mysql->res["cas_cha_status"]);
        $caso->setCas_cha_status_format($mysql->res["cas_cha_status_format"]);
        $caso->setCas_dat_prescricao($mysql->res["cas_dat_prescricao"]);
        $caso->setCas_dat_prescricao_format($mysql->res["cas_dat_prescricao_format"]);

        return $caso;
    }

}
