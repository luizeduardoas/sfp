<?php

require_once(ROOT_SYS_CLASS . "relatorio.php");

class RelatorioDao {

    private $rel_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayAtivo;
        $this->rel_cha_status = gerarCase("rel_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT rel.rel_int_codigo,rel.rel_var_titulo,rel.rel_txt_query,rel.rel_var_permissao,rel.rel_txt_projecoes,$this->rel_cha_status FROM relatorio rel ";
        $this->sqlCount = "SELECT COUNT(rel_int_codigo) FROM relatorio rel ";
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

    /** @param Relatorio $relatorio */
    public function ifExists($relatorio) {
        $retorno = false;
        $param = array("i", $relatorio->getRel_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE rel.rel_int_codigo = ?  ", $param);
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

    /** @param Relatorio $relatorio */
    public function selectById($relatorio, $loadObj = true) {
        $param = array("i", $relatorio->getRel_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE rel.rel_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $relatorio = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $relatorio;
    }

    /** @param Relatorio $relatorio */
    public function selectByPermissao($relatorio, $loadObj = true) {
        $param = array("s", $relatorio->getRel_var_permissao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE rel.rel_var_permissao = ? ", $param);
            if ($mysql->fetch()) {
                $relatorio = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $relatorio;
    }

    /** @param Relatorio $relatorio */
    public function insert($relatorio) {

        $return = array();
        $param = array("sssss", $relatorio->getRel_var_titulo(), $relatorio->getRel_txt_query(), $relatorio->getRel_var_permissao(), $relatorio->getRel_txt_projecoes(), $relatorio->getRel_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_relatorio_ins(?,?,?,?,?);", $param);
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

    /** @param Relatorio $relatorio */
    public function update($relatorio) {

        $return = array();
        $param = array("isssss", $relatorio->getRel_int_codigo(), $relatorio->getRel_var_titulo(), $relatorio->getRel_txt_query(), $relatorio->getRel_var_permissao(), $relatorio->getRel_txt_projecoes(), $relatorio->getRel_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_relatorio_upd(?,?,?,?,?,?);", $param);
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

    /** @param Relatorio $relatorio */
    public function delete($relatorio) {

        $return = array();
        $param = array("i", $relatorio->getRel_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_relatorio_del(?);", $param);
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
        $relatorio = new Relatorio();
        $relatorio->setRel_int_codigo($mysql->res["rel_int_codigo"]);
        $relatorio->setRel_var_titulo($mysql->res["rel_var_titulo"]);
        $relatorio->setRel_txt_query($mysql->res["rel_txt_query"]);
        $relatorio->setRel_var_permissao($mysql->res["rel_var_permissao"]);
        $relatorio->setRel_txt_projecoes($mysql->res["rel_txt_projecoes"]);
        $relatorio->setRel_cha_status($mysql->res["rel_cha_status"]);
        $relatorio->setRel_cha_status_format($mysql->res["rel_cha_status_format"]);

        return $relatorio;
    }

}
