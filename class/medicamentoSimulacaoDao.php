<?php

require_once(ROOT_SYS_CLASS . "medicamentoSimulacao.php");

GF::import(array("medicamento", "simulacao", "retorno"));

class MedicamentoSimulacaoDao {

    private $ms_dec_valor_referencia;
    private $ms_dec_valor_venda;
    private $ms_dec_taxa;
    private $ms_dec_valor_maximo;
    private $ms_cha_status;
    private $ms_dec_valor_ms;
    private $ms_dec_valor_cliente;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arrayStatusMedicamentoSimulacao;
        $this->ms_dec_valor_referencia = gerarConcatMoney("ms_dec_valor_referencia", false);
        $this->ms_dec_valor_venda = gerarConcatMoney("ms_dec_valor_venda", false);
        $this->ms_dec_taxa = gerarConcatPercentual("ms_dec_taxa", false);
        $this->ms_dec_valor_maximo = gerarConcatMoney("ms_dec_valor_maximo", false);
        $this->ms_cha_status = gerarCase("ms_cha_status", $__arrayStatusMedicamentoSimulacao, false);
        $this->ms_dec_valor_ms = gerarConcatMoney("ms_dec_valor_ms", false);
        $this->ms_dec_valor_cliente = gerarConcatMoney("ms_dec_valor_cliente", false);
        $join = " INNER JOIN medicamento m ON (m.med_int_codigo = ms.med_int_codigo) INNER JOIN simulacao s ON (s.sim_int_codigo = ms.sim_int_codigo) ";
        $this->sql = "SELECT ms.med_int_codigo,ms.sim_int_codigo,ms.ms_int_quantidade,ms.ms_int_posologia,$this->ms_dec_valor_referencia,$this->ms_dec_valor_venda,$this->ms_dec_taxa,$this->ms_dec_valor_maximo,$this->ms_cha_status,$this->ms_dec_valor_ms,$this->ms_dec_valor_cliente,ms.ms_var_autorizacao,ms.ret_cha_codigo FROM medicamento_simulacao ms " . $join;
        $this->sqlCount = "SELECT COUNT(ms.med_int_codigo) FROM medicamento_simulacao ms " . $join;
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function ifExists($medicamentoSimulacao) {
        $retorno = false;
        $param = array("ii", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE ms.med_int_codigo = ? AND ms.sim_int_codigo = ?  ", $param);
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function selectById($medicamentoSimulacao, $loadObj = true) {
        $param = array("ii", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ms.med_int_codigo = ? AND ms.sim_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $medicamentoSimulacao = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medicamentoSimulacao;
    }

    /** @param Medicamento $medicamento */
    public function selectByMedicamento($medicamento, $loadObj = true) {
        $array = array();
        $param = array("i", $medicamento->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ms.med_int_codigo = ? ", $param);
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

    /** @param Simulacao $simulacao */
    public function selectBySimulacao($simulacao, $loadObj = true) {
        $array = array();
        $param = array("i", $simulacao->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ms.sim_int_codigo = ? ", $param);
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

    /** @param Simulacao $simulacao */
    public function selectAutorizadosBySimulacao($simulacao, $loadObj = true) {
        $array = array();
        $param = array("i", $simulacao->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ms.ms_cha_status = 'A' AND ms.sim_int_codigo = ? ", $param);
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

    /** @param Retorno $retorno */
    public function selectByRetorno($retorno, $loadObj = true) {
        $array = array();
        $param = array("s", $retorno->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE ms.ret_cha_codigo = ? ", $param);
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

    /** @param Simulacao $simulacao */
    public function autorizarBySimulacao($simulacao) {
        $ms_var_autorizacao = uniqid();
        $return = array();
        $param = array("is", $simulacao->getSim_int_codigo(), $ms_var_autorizacao);
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_simulacao_autorizar(?,?);", $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function ifExistsRestricaoPrincipio($medicamentoSimulacao) {
        $retorno = false;
        $param = array("ii", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $where = " WHERE med.pri_int_codigo IN (
                                                        SELECT prir.pri_int_codigo
                                                        FROM medicamento med
                                                        INNER JOIN principio pri ON (med.pri_int_codigo = pri.pri_int_codigo)
                                                        INNER JOIN restricao_principio rp ON (pri.pri_int_codigo = rp.pri_int_codigo)
                                                        INNER JOIN principio prir ON (rp.pri_int_codigo_restrito = prir.pri_int_codigo)
                                                        WHERE med.med_int_codigo = ?
                                                    )
                       AND EXISTS (
                                        SELECT 1
                                        FROM medicamento_simulacao ms
                                        WHERE ms.sim_int_codigo = ?
                                        AND ms.med_int_codigo = med.med_int_codigo
                                   )";
            $mysql->execute($this->sqlCount . $where, $param);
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function insert($medicamentoSimulacao) {

        $return = array();
        $param = array("iiissssssss", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo(), $medicamentoSimulacao->getMs_int_quantidade(), $medicamentoSimulacao->getMs_int_posologia(), $medicamentoSimulacao->getMs_dec_valor_referencia(), $medicamentoSimulacao->getMs_dec_valor_venda(), $medicamentoSimulacao->getMs_dec_taxa(), $medicamentoSimulacao->getMs_dec_valor_maximo(), $medicamentoSimulacao->getMs_cha_status(), $medicamentoSimulacao->getMs_dec_valor_cliente(), $medicamentoSimulacao->getMs_var_autorizacao(), $medicamentoSimulacao->getRetorno()->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_simulacao_ins(?,?,?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function update($medicamentoSimulacao) {

        $return = array();
        $param = array("iiiissssssss", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo(), $medicamentoSimulacao->getMs_int_quantidade(), $medicamentoSimulacao->getMs_int_posologia(), $medicamentoSimulacao->getMs_dec_valor_referencia(), $medicamentoSimulacao->getMs_dec_valor_venda(), $medicamentoSimulacao->getMs_dec_taxa(), $medicamentoSimulacao->getMs_dec_valor_maximo(), $medicamentoSimulacao->getMs_cha_status(), $medicamentoSimulacao->getMs_dec_valor_cliente(), $medicamentoSimulacao->getMs_var_autorizacao(), $medicamentoSimulacao->getRetorno()->getRet_cha_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_simulacao_upd(?,?,?,?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param MedicamentoSimulacao $medicamentoSimulacao */
    public function delete($medicamentoSimulacao) {

        $return = array();
        $param = array("ii", $medicamentoSimulacao->getMedicamento()->getMed_int_codigo(), $medicamentoSimulacao->getSimulacao()->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_simulacao_del(?,?);", $param);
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
        $medicamentoSimulacao = new MedicamentoSimulacao();

        $medicamento = new Medicamento();
        $medicamento->setMed_int_codigo($mysql->res["med_int_codigo"]);
        if ($loadObj) {
            $medicamentoDao = new MedicamentoDao();
            $medicamento = $medicamentoDao->selectById($medicamento);
        }
        $medicamentoSimulacao->setMedicamento($medicamento);


        $simulacao = new Simulacao();
        $simulacao->setSim_int_codigo($mysql->res["sim_int_codigo"]);
        if ($loadObj) {
            $simulacaoDao = new SimulacaoDao();
            $simulacao = $simulacaoDao->selectById($simulacao);
        }
        $medicamentoSimulacao->setSimulacao($simulacao);

        $medicamentoSimulacao->setMs_int_quantidade($mysql->res["ms_int_quantidade"]);
        $medicamentoSimulacao->setMs_int_posologia($mysql->res["ms_int_posologia"]);
        $medicamentoSimulacao->setMs_dec_valor_referencia($mysql->res["ms_dec_valor_referencia"]);
        $medicamentoSimulacao->setMs_dec_valor_referencia_format($mysql->res["ms_dec_valor_referencia_format"]);
        $medicamentoSimulacao->setMs_dec_valor_venda($mysql->res["ms_dec_valor_venda"]);
        $medicamentoSimulacao->setMs_dec_valor_venda_format($mysql->res["ms_dec_valor_venda_format"]);
        $medicamentoSimulacao->setMs_dec_taxa($mysql->res["ms_dec_taxa"]);
        $medicamentoSimulacao->setMs_dec_taxa_format($mysql->res["ms_dec_taxa_format"]);
        $medicamentoSimulacao->setMs_dec_valor_maximo($mysql->res["ms_dec_valor_maximo"]);
        $medicamentoSimulacao->setMs_dec_valor_maximo_format($mysql->res["ms_dec_valor_maximo_format"]);
        $medicamentoSimulacao->setMs_cha_status($mysql->res["ms_cha_status"]);
        $medicamentoSimulacao->setMs_cha_status_format($mysql->res["ms_cha_status_format"]);
        $medicamentoSimulacao->setMs_dec_valor_ms($mysql->res["ms_dec_valor_ms"]);
        $medicamentoSimulacao->setMs_dec_valor_ms_format($mysql->res["ms_dec_valor_ms_format"]);
        $medicamentoSimulacao->setMs_dec_valor_cliente($mysql->res["ms_dec_valor_cliente"]);
        $medicamentoSimulacao->setMs_dec_valor_cliente_format($mysql->res["ms_dec_valor_cliente_format"]);
        $medicamentoSimulacao->setMs_var_autorizacao($mysql->res["ms_var_autorizacao"]);

        $retorno = new Retorno();
        $retorno->setRet_cha_codigo($mysql->res["ret_cha_codigo"]);
        if ($loadObj) {
            $retornoDao = new RetornoDao();
            $retorno = $retornoDao->selectById($retorno);
        }
        $medicamentoSimulacao->setRetorno($retorno);


        return $medicamentoSimulacao;
    }

}
