<?php

require_once(ROOT_SYS_CLASS . "emailForm.php");

class EmailFormDao {

    private $ema_dti_envio;
    private $ema_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayStatusEmail;
        $this->ema_dti_envio = gerarDate_format("ema_dti_envio", false);
        $this->ema_cha_status = gerarCase("ema_cha_status", $__arrayStatusEmail, false);
        $this->sql = "SELECT ema.ema_int_codigo,$this->ema_dti_envio,ema.ema_var_nome,ema.ema_var_remetente,ema.ema_var_assunto,ema.ema_var_contatos,ema.ema_txt_mensagem,$this->ema_cha_status FROM email ema ";
        $this->sqlCount = "SELECT COUNT(ema_int_codigo) FROM email ema ";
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

    /** @param Email $email */
    public function ifExists($email) {
        $retorno = false;
        $param = array("i", $email->getEma_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE ema.ema_int_codigo = ?  ", $param);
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

    /** @param Email $email */
    public function selectById($email, $loadObj = true) {
        $param = array("i", $email->getEma_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ema.ema_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $email = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $email;
    }

    /** @param Email $email */
    public function insert($email) {

        $return = array();
        $param = array("ssssss", $email->getEma_var_nome(), $email->getEma_var_remetente(), $email->getEma_var_assunto(), $email->getEma_var_contatos(), $email->getEma_txt_mensagem(), $email->getEma_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_email_ins(?,?,?,?,?,?);", $param);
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

    /** @param Email $email */
    public function update($email) {

        $return = array();
        $param = array("issssss", $email->getEma_int_codigo(), $email->getEma_var_nome(), $email->getEma_var_remetente(), $email->getEma_var_assunto(), $email->getEma_var_contatos(), $email->getEma_txt_mensagem(), $email->getEma_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_email_upd(?,?,?,?,?,?,?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Email $email */
    public function marcar($email) {

        $return = array();
        $param = array("is", $email->getEma_int_codigo(), $email->getEma_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_email_marcar(?,?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    /** @param Email $email */
    public function delete($email) {

        $return = array();
        $param = array("i", $email->getEma_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_email_del(?);", $param);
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
            salvarEvento('E', $e->getErrorLog(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    private function carregarObjeto($mysql, $loadObj = true) {
        $email = new EmailForm();
        $email->setEma_int_codigo($mysql->res["ema_int_codigo"]);
        $email->setEma_dti_envio($mysql->res["ema_dti_envio"]);
        $email->setEma_dti_envio_format($mysql->res["ema_dti_envio_format"]);
        $email->setEma_var_nome($mysql->res["ema_var_nome"]);
        $email->setEma_var_remetente($mysql->res["ema_var_remetente"]);
        $email->setEma_var_assunto($mysql->res["ema_var_assunto"]);
        $email->setEma_var_contatos($mysql->res["ema_var_contatos"]);
        $email->setEma_txt_mensagem($mysql->res["ema_txt_mensagem"]);
        $email->setEma_cha_status($mysql->res["ema_cha_status"]);
        $email->setEma_cha_status_format($mysql->res["ema_cha_status_format"]);

        return $email;
    }

}
