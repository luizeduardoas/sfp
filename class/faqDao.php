<?php

require_once(ROOT_SYS_CLASS . "faq.php");

class FaqDao {

    private $faq_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {

        global $__arrayAtivo;
        $this->faq_cha_status = gerarCase("faq_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT faq.faq_int_codigo,faq.faq_var_pergunta,faq.faq_txt_resposta,faq.faq_int_ordem,$this->faq_cha_status FROM faq ";
        $this->sqlCount = "SELECT COUNT(faq_int_codigo) FROM faq ";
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
        }
        return $qtd;
    }

    /** @param Faq $faq */
    public function ifExists($faq) {
        $retorno = false;
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE faq.faq_int_codigo = ?  ", array("i", $faq->getFaq_int_codigo()));
            $mysql->fetch();
            $retorno = ($mysql->res[0] > 0) ? true : false;
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            $retorno = false;
        }
        return $retorno;
    }

    /** @param Faq $faq */
    public function selectById($faq, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE faq.faq_int_codigo = ?  ", array("i", $faq->getFaq_int_codigo()));
            if ($mysql->fetch()) {
                $faq = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $faq;
    }

    /** @param Faq $faq */
    public function insert($faq) {

        $return = array();
        $param = array("ssis", $faq->getFaq_var_pergunta(), $faq->getFaq_txt_resposta(), $faq->getFaq_int_ordem(), $faq->getFaq_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_faq_ins(?,?,?,?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Faq $faq */
    public function update($faq) {

        $return = array();
        $param = array("issis", $faq->getFaq_int_codigo(), $faq->getFaq_var_pergunta(), $faq->getFaq_txt_resposta(), $faq->getFaq_int_ordem(), $faq->getFaq_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_faq_upd(?,?,?,?,?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Faq $faq */
    public function delete($faq) {

        $return = array();
        $param = array("i", $faq->getFaq_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_faq_del(?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Faq $faq */
    public function updateOrder($faq) {
        $return = array();
        $param = array("ii", $faq->getFaq_int_codigo(), $faq->getFaq_int_ordem());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_faq_order(?,?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    private function carregarObjeto($mysql, $loadObj = true) {
        $faq = new Faq();
        $faq->setFaq_int_codigo($mysql->res["faq_int_codigo"]);
        $faq->setFaq_var_pergunta($mysql->res["faq_var_pergunta"]);
        $faq->setFaq_txt_resposta($mysql->res["faq_txt_resposta"]);
        $faq->setFaq_int_ordem($mysql->res["faq_int_ordem"]);
        $faq->setFaq_cha_status($mysql->res["faq_cha_status"]);
        $faq->setFaq_cha_status_format($mysql->res["faq_cha_status_format"]);

        return $faq;
    }

}
