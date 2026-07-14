<?php

require_once(ROOT_SYS_CLASS . "banner.php");

class BannerDao {

    private $ban_dti_inicio;
    private $ban_dti_termino;
    private $ban_var_local;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayBanner;
        $this->ban_var_local = gerarCase("ban_var_local", $__arrayBanner, false);
        $this->ban_dti_inicio = gerarDate_format("ban_dti_inicio", false);
        $this->ban_dti_termino = gerarDate_format("ban_dti_termino", false);
        $this->sql = "SELECT ban.ban_int_codigo,ban.ban_var_titulo,ban.ban_var_arquivo,ban.ban_var_link,$this->ban_var_local,$this->ban_dti_inicio,$this->ban_dti_termino,ban.ban_var_target FROM banner ban ";
        $this->sqlCount = "SELECT COUNT(ban_int_codigo) FROM banner ban ";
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

    /** @param Banner $banner */
    public function ifExists($banner) {
        $retorno = false;
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE ban.ban_int_codigo = ?  ", array("i", $banner->getBan_int_codigo()));
            $mysql->fetch();
            $retorno = ($mysql->res[0] > 0) ? true : false;
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            $retorno = false;
        }
        return $retorno;
    }

    /** @param Banner $banner */
    public function selectById($banner, $loadObj = true) {
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ban.ban_int_codigo = ?  ", array("i", $banner->getBan_int_codigo()));
            if ($mysql->fetch()) {
                $banner = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
        }
        return $banner;
    }

    /** @param Banner $banner */
    public function insert($banner) {

        $return = array();
        $param = array("sssssss", $banner->getBan_var_titulo(), formataArquivoURL('banner', $banner->getBan_var_arquivo()), $banner->getBan_var_link(), $banner->getBan_var_local(), $banner->getBan_dti_inicio(), $banner->getBan_dti_termino(), $banner->getBan_var_target());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_banner_ins(?,?,?,?,?,?,?);", $param);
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

    /** @param Banner $banner */
    public function update($banner) {

        $return = array();
        $param = array("isssssss", $banner->getBan_int_codigo(), $banner->getBan_var_titulo(), formataArquivoURL('banner', $banner->getBan_var_arquivo()), $banner->getBan_var_link(), $banner->getBan_var_local(), $banner->getBan_dti_inicio(), $banner->getBan_dti_termino(), $banner->getBan_var_target());
        try {
            $banner_old = $this->selectById($banner);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_banner_upd(?,?,?,?,?,?,?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                if ($banner->getBan_var_arquivo() != $banner_old->getBan_var_arquivo()) {
                    deleteUploadAll('banner', formataArquivoURL('banner', $banner_old->getBan_var_arquivo()));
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

    /** @param Banner $banner */
    public function delete($banner) {

        $return = array();
        $param = array("i", $banner->getBan_int_codigo());
        try {
            $banner_old = $this->selectById($banner);
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_banner_del(?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            $return["affectedRows"] = $mysql->res[2];
            if ($return["status"]) {
                deleteUploadAll('banner', formataArquivoURL('banner', $banner_old->getBan_var_arquivo()));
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
        $banner = new Banner();
        $banner->setBan_int_codigo($mysql->res["ban_int_codigo"]);
        $banner->setBan_var_titulo($mysql->res["ban_var_titulo"]);

        $banner->setBan_var_arquivo(setUpload("banner", $mysql->res["ban_var_arquivo"], ""));

        $banner->setBan_var_link($mysql->res["ban_var_link"]);
        $banner->setBan_var_local($mysql->res["ban_var_local"]);
        $banner->setBan_var_local_format($mysql->res["ban_var_local_format"]);
        $banner->setBan_dti_inicio($mysql->res["ban_dti_inicio"]);
        $banner->setBan_dti_inicio_format($mysql->res["ban_dti_inicio_format"]);
        $banner->setBan_dti_termino($mysql->res["ban_dti_termino"]);
        $banner->setBan_dti_termino_format($mysql->res["ban_dti_termino_format"]);
        $banner->setBan_var_target($mysql->res["ban_var_target"]);

        return $banner;
    }

}
