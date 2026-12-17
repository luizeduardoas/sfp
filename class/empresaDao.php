<?php

require_once(ROOT_SYS_CLASS . "empresa.php");

class EmpresaDao {

    private $emp_cha_status;
    private $sql;
    private $sqlCount;

    function __construct() {

        global $__arrayAtivo;
        $this->emp_cha_status = gerarCase("emp_cha_status", $__arrayAtivo, false);
        $this->sql = "SELECT emp.emp_int_codigo,emp.emp_var_nome,emp.emp_var_razao_social,emp.emp_var_marca,emp.emp_var_cnpj,emp.est_cha_sigla,$this->emp_cha_status,"
                . "(SELECT COUNT(*) FROM usuario_vinculo uv INNER JOIN usuario us ON (us.usu_int_codigo = uv.usu_int_codigo) "
                . "WHERE uv.emp_int_codigo = emp.emp_int_codigo AND uv.pef_int_codigo = " . PERFIL_RESPONSAVEL . " AND uv.usv_cha_status = 'A' AND us.usu_cha_status = 'A') AS emp_int_responsaveis "
                . "FROM empresa emp ";
        $this->sqlCount = "SELECT COUNT(emp_int_codigo) FROM empresa emp ";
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

    /** @param Empresa $empresa */
    public function ifExists($empresa) {
        $retorno = false;
        $param = array("i", $empresa->getEmp_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE emp.emp_int_codigo = ?  ", $param);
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

    /** @param Empresa $empresa */
    public function selectById($empresa, $loadObj = true) {
        $param = array("i", $empresa->getEmp_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE emp.emp_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $empresa = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $empresa;
    }

    /** @param Empresa $empresa */
    public function insert($empresa) {

        $return = array();
        $param = array("ssssss", $empresa->getEmp_var_nome(), $empresa->getEmp_var_razao_social(), $empresa->getEmp_var_marca(), $empresa->getEmp_var_cnpj(), $empresa->getEst_cha_sigla(), $empresa->getEmp_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_empresa_ins(?,?,?,?,?,?);", $param);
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

    /** @param Empresa $empresa */
    public function update($empresa) {

        $return = array();
        $param = array("issssss", $empresa->getEmp_int_codigo(), $empresa->getEmp_var_nome(), $empresa->getEmp_var_razao_social(), $empresa->getEmp_var_marca(), $empresa->getEmp_var_cnpj(), $empresa->getEst_cha_sigla(), $empresa->getEmp_cha_status());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_empresa_upd(?,?,?,?,?,?,?);", $param);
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

    /** @param Empresa $empresa */
    public function delete($empresa) {

        $return = array();
        $param = array("i", $empresa->getEmp_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_empresa_del(?);", $param);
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
        $empresa = new Empresa();
        $empresa->setEmp_int_codigo($mysql->res["emp_int_codigo"]);
        $empresa->setEmp_var_nome($mysql->res["emp_var_nome"]);
        $empresa->setEmp_var_razao_social($mysql->res["emp_var_razao_social"]);
        $empresa->setEmp_var_marca($mysql->res["emp_var_marca"]);
        $empresa->setEmp_var_cnpj($mysql->res["emp_var_cnpj"]);
        $empresa->setEst_cha_sigla($mysql->res["est_cha_sigla"]);
        $empresa->setEmp_cha_status($mysql->res["emp_cha_status"]);
        $empresa->setEmp_cha_status_format($mysql->res["emp_cha_status_format"]);
        $empresa->setEmp_int_responsaveis($mysql->res["emp_int_responsaveis"]);

        return $empresa;
    }

}
