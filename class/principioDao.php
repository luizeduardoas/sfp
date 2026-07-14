<?php

require_once(ROOT_SYS_CLASS . "principio.php");

class PrincipioDao {

    private $pri_cha_sexo;
    private $pri_dec_taxa;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arraySexoAmbos;
        $this->pri_cha_sexo = gerarCase("pri_cha_sexo", $__arraySexoAmbos, false);
        $this->pri_dec_taxa = gerarConcatPercentual("pri_dec_taxa", false);
        $this->sql = "SELECT pri.pri_int_codigo,pri.pri_var_descricao,pri.pri_var_identificador,$this->pri_cha_sexo,pri.pri_int_idade_minima,pri.pri_int_idade_maxima,pri.pri_int_validade,pri.pri_int_quantidade_minima,pri.pri_int_quantidade_maxima,pri.pri_int_tempo_bloqueio,$this->pri_dec_taxa FROM principio pri ";
        $this->sqlCount = "SELECT COUNT(pri_int_codigo) FROM principio pri ";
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

    /** @param Principio $principio */
    public function ifExists($principio) {
        $retorno = false;
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE pri.pri_int_codigo = ?  ", $param);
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

    /** @param Principio $principio */
    public function selectById($principio, $loadObj = true) {
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pri.pri_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $principio = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $principio;
    }

    /** @param Principio $principio */
    public function selectPrincipiosRestritosByPrincipio($principio, $loadObj = true) {
        $array = array();
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " INNER JOIN restricao_principio rp ON (rp.pri_int_codigo_restrito = pri.pri_int_codigo) WHERE rp.pri_int_codigo = ? ", $param);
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

    /** @param Principio $principio */
    public function insert($principio) {

        $return = array();
        $param = array("sssiiiiiis", $principio->getPri_var_descricao(), $principio->getPri_var_identificador(), $principio->getPri_cha_sexo(), $principio->getPri_int_idade_minima(), $principio->getPri_int_idade_maxima(), $principio->getPri_int_validade(), $principio->getPri_int_quantidade_minima(), $principio->getPri_int_quantidade_maxima(), $principio->getPri_int_tempo_bloqueio(), $principio->getPri_dec_taxa());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_principio_ins(?,?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param Principio $principio */
    public function update($principio) {

        $return = array();
        $param = array("isssiiiiiis", $principio->getPri_int_codigo(), $principio->getPri_var_descricao(), $principio->getPri_var_identificador(), $principio->getPri_cha_sexo(), $principio->getPri_int_idade_minima(), $principio->getPri_int_idade_maxima(), $principio->getPri_int_validade(), $principio->getPri_int_quantidade_minima(), $principio->getPri_int_quantidade_maxima(), $principio->getPri_int_tempo_bloqueio(), $principio->getPri_dec_taxa());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_principio_upd(?,?,?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param Principio $principio */
    public function delete($principio) {

        $return = array();
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_principio_del(?);", $param);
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
        $principio = new Principio();
        $principio->setPri_int_codigo($mysql->res["pri_int_codigo"]);
        $principio->setPri_var_descricao($mysql->res["pri_var_descricao"]);
        $principio->setPri_var_identificador($mysql->res["pri_var_identificador"]);
        $principio->setPri_cha_sexo($mysql->res["pri_cha_sexo"]);
        $principio->setPri_cha_sexo_format($mysql->res["pri_cha_sexo_format"]);
        $principio->setPri_int_idade_minima($mysql->res["pri_int_idade_minima"]);
        $principio->setPri_int_idade_maxima($mysql->res["pri_int_idade_maxima"]);
        $principio->setPri_int_validade($mysql->res["pri_int_validade"]);
        $principio->setPri_int_quantidade_minima($mysql->res["pri_int_quantidade_minima"]);
        $principio->setPri_int_quantidade_maxima($mysql->res["pri_int_quantidade_maxima"]);
        $principio->setPri_int_tempo_bloqueio($mysql->res["pri_int_tempo_bloqueio"]);
        $principio->setPri_dec_taxa($mysql->res["pri_dec_taxa"]);
        $principio->setPri_dec_taxa_format($mysql->res["pri_dec_taxa_format"]);
        return $principio;
    }

}
