<?php

require_once(ROOT_SYS_CLASS . "medicamentoCaso.php");

GF::import(array("medicamento", "caso"));

class MedicamentoCasoDao {

    private $mc_dec_preco;
    private $sql;
    private $sqlCount;

    function __construct() {

        $this->mc_dec_preco = gerarConcatMoney("mc_dec_preco", false);
        $this->sql = "SELECT mc.med_int_codigo, mc.cas_int_codigo, mc.mc_int_quantidade,mc.mc_var_posologia,$this->mc_dec_preco FROM medicamento_caso mc ";
        $this->sqlCount = "SELECT COUNT(med_int_codigo) FROM medicamento_caso mc ";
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

    /** @param MedicamentoCaso $medicamentoCaso */
    public function ifExists($medicamentoCaso) {
        $retorno = false;
        $param = array("ii", $medicamentoCaso->getMedicamento()->getMed_int_codigo(), $medicamentoCaso->getCaso()->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE mc.med_int_codigo = ? AND mc.cas_int_codigo = ?  ", $param);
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

    /** @param MedicamentoCaso $medicamentoCaso */
    public function selectById($medicamentoCaso, $loadObj = true) {
        $param = array("ii", $medicamentoCaso->getMedicamento()->getMed_int_codigo(), $medicamentoCaso->getCaso()->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE mc.med_int_codigo = ? AND mc.cas_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $medicamentoCaso = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medicamentoCaso;
    }

    /** @param Medicamento $medicamento */
    public function selectByMedicamento($medicamento, $loadObj = true) {
        $array = array();
        $param = array("i", $medicamento->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE mc.med_int_codigo = ? ", $param);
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
    public function selectByCaso($caso, $loadObj = true) {
        $array = array();
        $param = array("i", $caso->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE mc.cas_int_codigo = ? ", $param);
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

    /** @param MedicamentoCaso $medicamentoCaso */
    public function insert($medicamentoCaso) {

        $return = array();
        $param = array("iiiss", $medicamentoCaso->getMedicamento()->getMed_int_codigo(), $medicamentoCaso->getCaso()->getCas_int_codigo(), $medicamentoCaso->getMc_int_quantidade(), $medicamentoCaso->getMc_var_posologia(), $medicamentoCaso->getMc_dec_preco());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_caso_ins(?,?,?,?,?);", $param);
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

    /** @param MedicamentoCaso $medicamentoCaso */
    public function update($medicamentoCaso) {

        $return = array();
        $param = array("iiiss", $medicamentoCaso->getMedicamento()->getMed_int_codigo(), $medicamentoCaso->getCaso()->getCas_int_codigo(), $medicamentoCaso->getMc_int_quantidade(), $medicamentoCaso->getMc_var_posologia(), $medicamentoCaso->getMc_dec_preco());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_caso_upd(?,?,?,?,?);", $param);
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

    /** @param MedicamentoCaso $medicamentoCaso */
    public function delete($medicamentoCaso) {

        $return = array();
        $param = array("ii", $medicamentoCaso->getMedicamento()->getMed_int_codigo(), $medicamentoCaso->getCaso()->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_caso_del(?,?);", $param);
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
        $medicamentoCaso = new MedicamentoCaso();

        $medicamento = new Medicamento();
        $medicamento->setMed_int_codigo($mysql->res["med_int_codigo"]);
        if ($loadObj) {
            $medicamentoDao = new MedicamentoDao();
            $medicamento = $medicamentoDao->selectById($medicamento);
        }
        $medicamentoCaso->setMedicamento($medicamento);


        $caso = new Caso();
        $caso->setCas_int_codigo($mysql->res["cas_int_codigo"]);
        if ($loadObj) {
            $casoDao = new CasoDao();
            $caso = $casoDao->selectById($caso);
        }
        $medicamentoCaso->setCaso($caso);

        $medicamentoCaso->setMc_int_quantidade($mysql->res["mc_int_quantidade"]);
        $medicamentoCaso->setMc_var_posologia($mysql->res["mc_var_posologia"]);
        $medicamentoCaso->setMc_dec_preco($mysql->res["mc_dec_preco"]);
        $medicamentoCaso->setMc_dec_preco_format($mysql->res["mc_dec_preco_format"]);

        return $medicamentoCaso;
    }

}
