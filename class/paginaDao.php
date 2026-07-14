<?php

require_once(ROOT_SYS_CLASS . "pagina.php");

class PaginaDao {

    private $pag_cha_tipo;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayTipoPagina;
        $this->pag_cha_tipo = gerarCase("pag_cha_tipo", $__arrayTipoPagina, false);
        $this->sql = "SELECT pag.pag_int_codigo,pag.pag_var_titulo,pag.pag_var_subtitulo,pag.pag_var_link,pag.pag_txt_conteudo,$this->pag_cha_tipo FROM pagina pag ";
        $this->sqlCount = "SELECT COUNT(pag_int_codigo) FROM pagina pag ";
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

    /** @param Pagina $pagina */
    public function ifExists($pagina) {
        $retorno = false;
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE pag.pag_int_codigo = ?", array("i", $pagina->getPag_int_codigo()));
            $mysql->fetch();
            $retorno = ($mysql->res[0] > 0) ? true : false;
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            $retorno = false;
        }
        return $retorno;
    }

    /** @param Pagina $pagina */
    public function selectById($pagina, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pag.pag_int_codigo = ?", array("i", $pagina->getPag_int_codigo()));
            if ($mysql->fetch()) {
                $pagina = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $pagina;
    }

    /** @param Pagina $pagina */
    public function selectByLink($pagina, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pag.pag_var_link = ?", array("s", $pagina->getPag_var_link()));
            if ($mysql->fetch()) {
                $pagina = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $pagina;
    }

    /** @param Pagina $pagina */
    public function insert($pagina) {

        $return = array();
        $param = array("sssss", $pagina->getPag_var_titulo(), $pagina->getPag_var_subtitulo(), $pagina->getPag_var_link(), $pagina->getPag_txt_conteudo(), $pagina->getPag_cha_tipo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_pagina_ins(?,?,?,?,?);", $param);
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

    /** @param Pagina $pagina */
    public function update($pagina) {

        $return = array();
        $param = array("isssss", $pagina->getPag_int_codigo(), $pagina->getPag_var_titulo(), $pagina->getPag_var_subtitulo(), $pagina->getPag_var_link(), $pagina->getPag_txt_conteudo(), $pagina->getPag_cha_tipo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_pagina_upd(?,?,?,?,?,?);", $param);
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

    /** @param Pagina $pagina */
    public function delete($pagina) {

        $return = array();
        $param = array("i", $pagina->getPag_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_pagina_del(?);", $param);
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
        $pagina = new Pagina();
        $pagina->setPag_int_codigo($mysql->res["pag_int_codigo"]);
        $pagina->setPag_var_titulo($mysql->res["pag_var_titulo"]);
        $pagina->setPag_var_subtitulo($mysql->res["pag_var_subtitulo"]);
        $pagina->setPag_var_link($mysql->res["pag_var_link"]);
        $pagina->setPag_txt_conteudo($mysql->res["pag_txt_conteudo"]);
        $pagina->setPag_cha_tipo($mysql->res["pag_cha_tipo"]);
        $pagina->setPag_cha_tipo_format($mysql->res["pag_cha_tipo_format"]);

        return $pagina;
    }

}
