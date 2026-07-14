<?php

require_once(ROOT_SYS_CLASS . "medicamento.php");

GF::import(array("principio", "intercambialidade"));

class MedicamentoDao {

    private $med_cha_participa;
    private $sql;
    private $sqlCount;

    function __construct() {
        global $__arraySimNao;
        $this->med_cha_participa = gerarCase("med_cha_participa", $__arraySimNao, false);
        $join = "INNER JOIN principio pri ON (pri.pri_int_codigo = med.pri_int_codigo) ";
        $this->sql = "SELECT med.med_int_codigo,med.pri_int_codigo,med.int_int_codigo,med.med_var_ean,med.med_var_nome,med.med_var_apresentacao,$this->med_cha_participa,med.med_int_quantidade_apresentacao FROM medicamento med " . $join;
        $this->sqlCount = "SELECT COUNT(med_int_codigo) FROM medicamento med " . $join;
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

    /** @param Medicamento $medicamento */
    public function ifExists($medicamento) {
        $retorno = false;
        $param = array("i", $medicamento->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE med.med_int_codigo = ?  ", $param);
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

    /** @param Medicamento $medicamento */
    public function selectById($medicamento, $loadObj = true) {
        $param = array("i", $medicamento->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.med_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $medicamento = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medicamento;
    }

    /** @param Medicamento $medicamento */
    public function selectByEan($medicamento, $loadObj = true) {
        $param = array("s", $medicamento->getMed_var_ean());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.med_var_ean = ?  ", $param);
            if ($mysql->fetch()) {
                $medicamento = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $medicamento;
    }

    /** @param Principio $principio */
    public function selectByPrincipio($principio, $loadObj = true) {
        $array = array();
        $param = array("i", $principio->getPri_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.pri_int_codigo = ? ", $param);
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

    /** @param Intercambialidade $intercambialidade */
    public function selectByIntercambialidade($intercambialidade, $loadObj = true) {
        $array = array();
        $param = array("i", $intercambialidade->getInt_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE med.int_int_codigo = ? ", $param);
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

    /** @param string $tipo
     * @param string $valor */
    public function selectByPesquisa($tipo, $valor, $loadObj = true) {
        $array = array();
        try {
            require_once(ROOT_GENESIS . "inc/filter.class.php");
            $filter = new GFilter();
            $mysql = new GDbMysql();
            switch ($tipo) {
                case 'EAN':
                    $filter->addLike("AND", array("med.med_var_ean"), $valor);
                    break;
                case 'PA':
                    $filter->addLike("AND", array("pri.pri_var_descricao", "pri.pri_var_identificador"), $valor);
                    break;
                case 'NOME':
                    $filter->addLike("AND", array("med.med_var_nome", "med.med_var_apresentacao"), $valor);
                    break;
            }
            $mysql->execute($this->sql . $filter->getWhere(true), $filter->getParam());
            while ($mysql->fetch()) {
                $array[] = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode(array($tipo, $valor), JSON_UNESCAPED_UNICODE));
        }
        return $array;
    }

    /** Busca medicamentos combinando (AND) os filtros preenchidos.
     * @param string $ean Código de barras
     * @param string $pa Princípio ativo
     * @param string $nome Nome comercial / apresentação */
    public function selectByFiltros($ean, $pa, $nome, $loadObj = true) {
        $array = array();
        try {
            require_once(ROOT_GENESIS . "inc/filter.class.php");
            $filter = new GFilter();
            $mysql = new GDbMysql();
            if (trim($ean) != '') {
                $filter->addLike("AND", array("med.med_var_ean"), $ean);
            }
            if (trim($pa) != '') {
                $filter->addLike("AND", array("pri.pri_var_descricao", "pri.pri_var_identificador"), $pa);
            }
            if (trim($nome) != '') {
                $filter->addLike("AND", array("med.med_var_nome", "med.med_var_apresentacao"), $nome);
            }
            $mysql->execute($this->sql . $filter->getWhere(true), $filter->getParam());
            while ($mysql->fetch()) {
                $array[] = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode(array($ean, $pa, $nome), JSON_UNESCAPED_UNICODE));
        }
        return $array;
    }

    /** @param Medicamento $medicamento */
    public function insert($medicamento) {

        $return = array();
        $param = array("iissssi", $medicamento->getPrincipio()->getPri_int_codigo(), $medicamento->getIntercambialidade()->getInt_int_codigo(), $medicamento->getMed_var_ean(), $medicamento->getMed_var_nome(), $medicamento->getMed_var_apresentacao(), $medicamento->getMed_cha_participa(), $medicamento->getMed_int_quantidade_apresentacao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_ins(?,?,?,?,?,?,?);", $param);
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

    /** @param Medicamento $medicamento */
    public function update($medicamento) {

        $return = array();
        $param = array("iiissssi", $medicamento->getMed_int_codigo(), $medicamento->getPrincipio()->getPri_int_codigo(), $medicamento->getIntercambialidade()->getInt_int_codigo(), $medicamento->getMed_var_ean(), $medicamento->getMed_var_nome(), $medicamento->getMed_var_apresentacao(), $medicamento->getMed_cha_participa(), $medicamento->getMed_int_quantidade_apresentacao());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_upd(?,?,?,?,?,?,?,?);", $param);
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

    /** @param Medicamento $medicamento */
    public function delete($medicamento) {

        $return = array();
        $param = array("i", $medicamento->getMed_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_medicamento_del(?);", $param);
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
        $medicamento = new Medicamento();
        $medicamento->setMed_int_codigo($mysql->res["med_int_codigo"]);

        $principio = new Principio();
        $principio->setPri_int_codigo($mysql->res["pri_int_codigo"]);
        if ($loadObj) {
            $principioDao = new PrincipioDao();
            $principio = $principioDao->selectById($principio);
        }
        $medicamento->setPrincipio($principio);


        $intercambialidade = new Intercambialidade();
        $intercambialidade->setInt_int_codigo($mysql->res["int_int_codigo"]);
        if ($loadObj) {
            $intercambialidadeDao = new IntercambialidadeDao();
            $intercambialidade = $intercambialidadeDao->selectById($intercambialidade);
        }
        $medicamento->setIntercambialidade($intercambialidade);

        $medicamento->setMed_var_ean($mysql->res["med_var_ean"]);
        $medicamento->setMed_var_nome($mysql->res["med_var_nome"]);
        $medicamento->setMed_var_apresentacao($mysql->res["med_var_apresentacao"]);
        $medicamento->setMed_cha_participa($mysql->res["med_cha_participa"]);
        $medicamento->setMed_cha_participa_format($mysql->res["med_cha_participa_format"]);
        $medicamento->setMed_int_quantidade_apresentacao($mysql->res["med_int_quantidade_apresentacao"]);

        return $medicamento;
    }

}
