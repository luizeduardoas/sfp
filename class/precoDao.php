<?php

require_once(ROOT_SYS_CLASS . "preco.php");

GF::import(array("principio", "estado"));

class PrecoDao {

    private $pre_dec_valor_referencia;
    private $sql;
    private $sqlCount;

    function __construct() {

        $this->pre_dec_valor_referencia = gerarConcatMoney("pre_dec_valor_referencia", false);
        $this->sql = "SELECT pre.pre_int_codigo,pre.pri_int_codigo,pre.est_cha_sigla,$this->pre_dec_valor_referencia FROM preco pre ";
        $this->sqlCount = "SELECT COUNT(pre_int_codigo) FROM preco pre ";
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

    /** @param Preco $preco */
    public function ifExists($preco) {
        $retorno = false;
        $param = array("i", $preco->getPre_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE pre.pre_int_codigo = ?  ", $param);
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

    /** @param Preco $preco */
    public function selectById($preco, $loadObj = true) {
        $param = array("i", $preco->getPre_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pre.pre_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $preco = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $preco;
    }

    /** @param Principio $principio */
    public function selectByPrincipio($principio, $loadObj = true) {
        $array = array();
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pre.pri_int_codigo = ? ", $param);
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

    /** @param Estado $estado */
    public function selectByEstado($estado, $loadObj = true) {
        $array = array();
        $param = array("s", $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pre.est_cha_sigla = ? ", $param);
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

    /** @param Principio $principio 
     * @param Estado $estado 
     */
    public function selectByPrincipioAndEstado($principio, $estado, $loadObj = true) {
        $param = array("is", $principio->getPri_int_codigo(), $estado->getEst_cha_sigla());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE pre.pri_int_codigo = ? AND pre.est_cha_sigla = ? ", $param);
            if ($mysql->fetch()) {
                $preco = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $preco;
    }

    /** @param Preco $preco */
    public function insert($preco) {

        $return = array();
        $param = array("iss", $preco->getPrincipio()->getPri_int_codigo(), $preco->getEstado()->getEst_cha_sigla(), $preco->getPre_dec_valor_referencia());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_preco_ins(?,?,?);", $param);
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

    /** @param Preco $preco */
    public function update($preco) {

        $return = array();
        $param = array("iiss", $preco->getPre_int_codigo(), $preco->getPrincipio()->getPri_int_codigo(), $preco->getEstado()->getEst_cha_sigla(), $preco->getPre_dec_valor_referencia());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_preco_upd(?,?,?,?);", $param);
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

    /** @param Preco $preco */
    public function delete($preco) {

        $return = array();
        $param = array("i", $preco->getPre_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_preco_del(?);", $param);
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

    /** @param Int $pri_int_codigo
     * @param array $arrEstados */
    public function lote($pri_int_codigo, $arrEstados) {
        $return = array();
        try {
            $mysql = new GDbMysql();
            $mysql->autoCommit(false);
            foreach ($arrEstados as $sigla => $arrCampos) {
                $qtd = $mysql->executeValue("SELECT COUNT(*) FROM preco WHERE est_cha_sigla = ? AND pri_int_codigo = ?;", array("si", $sigla, $pri_int_codigo));
                if ($qtd == 0) {
                    $mysql->execute("INSERT INTO preco ( pri_int_codigo, est_cha_sigla, pre_dec_valor_referencia ) VALUES (?,?,?);", array("isss", $pri_int_codigo, $sigla, $arrCampos["pre_dec_valor_referencia"]), false);
                } else {
                    $mysql->execute("UPDATE preco SET pre_dec_valor_referencia = ? WHERE pri_int_codigo = ? AND est_cha_sigla = ?;", array("sis", $arrCampos["pre_dec_valor_referencia"], $pri_int_codigo, $sigla), false);
                }
            }
            $mysql->commit();
            $return["status"] = true;
            $return["msg"] = 'Preços cadastrados com sucesso.';
            salvarEvento('S', $return["msg"], json_encode($arrEstados, JSON_UNESCAPED_UNICODE));
            $mysql->close();
        } catch (GDbException $e) {
            $mysql->rollback();
            $return["status"] = false;
            $return["msg"] = $e->getError();
            $return["exception"] = $e->getMessage();
            salvarEvento('E', $e->getError(), json_encode($arrEstados, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

    private function carregarObjeto($mysql, $loadObj = true) {
        $preco = new Preco();
        $preco->setPre_int_codigo($mysql->res["pre_int_codigo"]);

        $principio = new Principio();
        $principio->setPri_int_codigo($mysql->res["pri_int_codigo"]);
        if ($loadObj) {
            $principioDao = new PrincipioDao();
            $principio = $principioDao->selectById($principio);
        }
        $preco->setPrincipio($principio);


        $estado = new Estado();
        $estado->setEst_cha_sigla($mysql->res["est_cha_sigla"]);
        if ($loadObj) {
            $estadoDao = new EstadoDao();
            $estado = $estadoDao->selectById($estado);
        }
        $preco->setEstado($estado);

        $preco->setPre_dec_valor_referencia($mysql->res["pre_dec_valor_referencia"]);
        $preco->setPre_dec_valor_referencia_format($mysql->res["pre_dec_valor_referencia_format"]);

        return $preco;
    }

}
