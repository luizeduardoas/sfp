<?php

require_once(ROOT_SYS_CLASS . "filtro.php");

GF::import(array("relatorio"));

class FiltroDao {

    private $fil_cha_tipo;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayTipoFiltros;
        $this->fil_cha_tipo = gerarCase("fil_cha_tipo", $__arrayTipoFiltros, false);
        $this->sql = "SELECT fil.fil_int_codigo,fil.rel_int_codigo,fil.fil_var_identificador,fil.fil_var_titulo,$this->fil_cha_tipo,fil.fil_int_tamanho,fil.fil_int_ordem,fil.fil_txt_valores,fil.fil_var_default FROM filtro fil ";
        $this->sqlCount = "SELECT COUNT(fil_int_codigo) FROM filtro fil ";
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

    /** @param Filtro $filtro */
    public function ifExists($filtro) {
        $retorno = false;
        $param = array("i", $filtro->getFil_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE fil.fil_int_codigo = ?  ", $param);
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

    /** @param Filtro $filtro */
    public function selectById($filtro, $loadObj = true) {
        $param = array("i", $filtro->getFil_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE fil.fil_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $filtro = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $filtro;
    }

    /** @param Relatorio $relatorio */
    public function selectByRelatorio($relatorio, $loadObj = true) {
        $array = array();
        $param = array("i", $relatorio->getRel_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE fil.rel_int_codigo = ? ", $param);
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

    /** @param Filtro $filtro */
    public function insert($filtro) {

        $return = array();
        $param = array("isssiiss", $filtro->getRelatorio()->getRel_int_codigo(), $filtro->getFil_var_identificador(), $filtro->getFil_var_titulo(), $filtro->getFil_cha_tipo(), $filtro->getFil_int_tamanho(), $filtro->getFil_int_ordem(), $filtro->getFil_txt_valores(), $filtro->getFil_var_default());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_filtro_ins(?,?,?,?,?,?,?,?);", $param);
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

    /** @param Filtro $filtro */
    public function update($filtro) {

        $return = array();
        $param = array("iisssiiss", $filtro->getFil_int_codigo(), $filtro->getRelatorio()->getRel_int_codigo(), $filtro->getFil_var_identificador(), $filtro->getFil_var_titulo(), $filtro->getFil_cha_tipo(), $filtro->getFil_int_tamanho(), $filtro->getFil_int_ordem(), $filtro->getFil_txt_valores(), $filtro->getFil_var_default());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_filtro_upd(?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param Filtro $filtro */
    public function delete($filtro) {

        $return = array();
        $param = array("i", $filtro->getFil_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_filtro_del(?);", $param);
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
        $filtro = new Filtro();
        $filtro->setFil_int_codigo($mysql->res["fil_int_codigo"]);

        $relatorio = new Relatorio();
        $relatorio->setRel_int_codigo($mysql->res["rel_int_codigo"]);
        if ($loadObj) {
            $relatorioDao = new RelatorioDao();
            $relatorio = $relatorioDao->selectById($relatorio);
        }
        $filtro->setRelatorio($relatorio);

        $filtro->setFil_var_identificador($mysql->res["fil_var_identificador"]);
        $filtro->setFil_var_titulo($mysql->res["fil_var_titulo"]);
        $filtro->setFil_cha_tipo($mysql->res["fil_cha_tipo"]);
        $filtro->setFil_cha_tipo_format($mysql->res["fil_cha_tipo_format"]);
        $filtro->setFil_int_tamanho($mysql->res["fil_int_tamanho"]);
        $filtro->setFil_int_ordem($mysql->res["fil_int_ordem"]);
        $filtro->setFil_txt_valores($mysql->res["fil_txt_valores"]);
        $filtro->setFil_var_default($mysql->res["fil_var_default"]);

        return $filtro;
    }

}
