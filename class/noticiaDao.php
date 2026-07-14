<?php

require_once(ROOT_SYS_CLASS . "noticia.php");

class NoticiaDao {

    private $not_dti_publicacao;
    private $sql;
    private $sqlCount;

    function __construct() {

        $this->not_dti_publicacao = gerarDate_format("not_dti_publicacao", false);
        $this->sql = "SELECT n.not_int_codigo,n.not_var_titulo,n.not_var_permalink,n.not_txt_texto,$this->not_dti_publicacao,n.not_var_autor,n.not_int_visualizacoes,n.not_var_thumb FROM noticia n ";
        $this->sqlCount = "SELECT COUNT(not_int_codigo) FROM noticia n ";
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

    /** @param Noticia $noticia */
    public function ifExists($noticia) {
        $retorno = false;
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE n.not_int_codigo = ?  ", array("i", $noticia->getNot_int_codigo()));
            $mysql->fetch();
            $retorno = ($mysql->res[0] > 0) ? true : false;
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            $retorno = false;
        }
        return $retorno;
    }

    /** @param Noticia $noticia */
    public function selectById($noticia, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE n.not_int_codigo = ?  ", array("i", $noticia->getNot_int_codigo()));
            if ($mysql->fetch()) {
                $noticia = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $noticia;
    }

    /** @param Noticia $noticia */
    public function selectByPermalink($noticia, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE n.not_var_permalink = ?  ", array("s", $noticia->getNot_var_permalink()));
            if ($mysql->fetch()) {
                $noticia = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $noticia;
    }

    /** @param Noticia $noticia */
    public function insert($noticia) {

        $return = array();
        $param = array("ssssss", $noticia->getNot_var_titulo(), $noticia->getNot_var_permalink(), $noticia->getNot_txt_texto(), $noticia->getNot_dti_publicacao(), $noticia->getNot_var_autor(), formataArquivoURL('noticia', $noticia->getNot_var_thumb()));
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_noticia_ins(?,?,?,?,?,?);", $param);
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

    /** @param Noticia $noticia */
    public function update($noticia) {

        $return = array();
        $param = array("issssss", $noticia->getNot_int_codigo(), $noticia->getNot_var_titulo(), $noticia->getNot_var_permalink(), $noticia->getNot_txt_texto(), $noticia->getNot_dti_publicacao(), $noticia->getNot_var_autor(), formataArquivoURL('noticia', $noticia->getNot_var_thumb()));
        try {
            $noticia_old = $this->selectById($noticia);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_noticia_upd(?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                if ($noticia->getNot_var_thumb() != $noticia_old->getNot_var_thumb()) {
                    deleteUploadAll('noticia', formataArquivoURL('noticia', $noticia_old->getNot_var_thumb()));
                }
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

    /** @param Noticia $noticia */
    public function delete($noticia) {

        $return = array();
        $param = array("i", $noticia->getNot_int_codigo());
        try {
            $noticia_old = $this->selectById($noticia);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_noticia_del(?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                deleteUploadAll('noticia', formataArquivoURL('noticia', $noticia_old->getNot_var_thumb()));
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

    /** @param Noticia $noticia */
    public function visualizar($noticia) {

        $return = array();
        $param = array("i", $noticia->getNot_int_codigo());
        try {
            $noticia_old = $this->selectById($noticia);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_noticia_visualizar(?);", $param);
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
        $noticia = new Noticia();
        $noticia->setNot_int_codigo($mysql->res["not_int_codigo"]);
        $noticia->setNot_var_titulo($mysql->res["not_var_titulo"]);
        $noticia->setNot_var_permalink($mysql->res["not_var_permalink"]);
        $noticia->setNot_txt_texto($mysql->res["not_txt_texto"]);
        $noticia->setNot_dti_publicacao($mysql->res["not_dti_publicacao"]);
        $noticia->setNot_dti_publicacao_format($mysql->res["not_dti_publicacao_format"]);
        $noticia->setNot_var_autor($mysql->res["not_var_autor"]);
        $noticia->setNot_int_visualizacoes($mysql->res["not_int_visualizacoes"]);
        $noticia->setNot_var_thumb(setUpload("noticia", $mysql->res["not_var_thumb"], ""));

        return $noticia;
    }

}
