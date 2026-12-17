<?php

require_once(ROOT_SYS_CLASS . "simulacao.php");

GF::import(array("caso", "usuario", "empresa", "estado", "medico", "paciente"));

class SimulacaoDao {

    private $sim_dti_criacao;
    private $sim_dat_venda;
    private $sim_dat_prescricao;
    private $sql;
    private $sqlCount;

    function __construct() {

        $this->sim_dti_criacao = gerarDate_format("sim_dti_criacao", false);
        $this->sim_dat_venda = gerarDate_format("sim_dat_venda", false, '%d/%m/%Y');
        $this->sim_dat_prescricao = gerarDate_format("sim_dat_prescricao", false, '%d/%m/%Y');
        $this->sql = "SELECT sim.sim_int_codigo,sim.cas_int_codigo,sim.usu_int_codigo,sim.emp_int_codigo,sim.est_cha_sigla,$this->sim_dti_criacao,$this->sim_dat_venda,$this->sim_dat_prescricao,med_int_codigo, pac_int_codigo FROM simulacao sim ";
        $this->sqlCount = "SELECT COUNT(sim_int_codigo) FROM simulacao sim ";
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

    /** @param Simulacao $simulacao */
    public function ifExists($simulacao) {
        $retorno = false;
        $param = array("i", $simulacao->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sqlCount . " WHERE sim.sim_int_codigo = ?  ", $param);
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

    /** @param Simulacao $simulacao */
    public function selectById($simulacao, $loadObj = true) {
        $param = array("i", $simulacao->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE sim.sim_int_codigo = ?  ", $param);
            if ($mysql->fetch()) {
                $simulacao = $this->carregarObjeto($mysql, $loadObj);
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $simulacao;
    }

    /** @param Caso $caso */
    public function selectByCaso($caso, $loadObj = true) {
        $array = array();
        $param = array("i", $caso->getCas_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE sim.cas_int_codigo = ? ", $param);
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

    /** @param Usuario $usuario */
    public function selectByUsuario($usuario, $loadObj = true) {
        $array = array();
        $param = array("i", $usuario->getUsu_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE sim.usu_int_codigo = ? ", $param);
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
            $mysql->execute($this->sql . " WHERE sim.est_cha_sigla = ? ", $param);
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
    public function insert($simulacao) {

        $return = array();
        $param = array("iiisssii", $simulacao->getCaso()->getCas_int_codigo(), $simulacao->getUsuario()->getUsu_int_codigo(), $simulacao->getEmpresa()->getEmp_int_codigo(), $simulacao->getEstado()->getEst_cha_sigla(), $simulacao->getSim_dat_venda(), $simulacao->getSim_dat_prescricao(), $simulacao->getMedico()->getMed_int_codigo(), $simulacao->getPaciente()->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_simulacao_ins(?,?,?,?,?,?,?,?);", $param);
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

    /** @param Simulacao $simulacao */
    public function update($simulacao) {

        $return = array();
        $param = array("iiiisssii", $simulacao->getSim_int_codigo(), $simulacao->getCaso()->getCas_int_codigo(), $simulacao->getUsuario()->getUsu_int_codigo(), $simulacao->getEmpresa()->getEmp_int_codigo(), $simulacao->getEstado()->getEst_cha_sigla(), $simulacao->getSim_dat_venda(), $simulacao->getSim_dat_prescricao(), $simulacao->getMedico()->getMed_int_codigo(), $simulacao->getPaciente()->getPac_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_simulacao_upd(?,?,?,?,?,?,?,?,?);", $param);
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

    /** @param Simulacao $simulacao */
    public function delete($simulacao) {

        $return = array();
        $param = array("i", $simulacao->getSim_int_codigo());
        try {
            $mysql = new GDbMysql();
            $mysql->execute("CALL sp_simulacao_del(?);", $param);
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
        $simulacao = new Simulacao();
        $simulacao->setSim_int_codigo($mysql->res["sim_int_codigo"]);

        $caso = new Caso();
        $caso->setCas_int_codigo($mysql->res["cas_int_codigo"]);
        if ($loadObj) {
            $casoDao = new CasoDao();
            $caso = $casoDao->selectById($caso);
        }
        $simulacao->setCaso($caso);


        $usuario = new Usuario();
        $usuario->setUsu_int_codigo($mysql->res["usu_int_codigo"]);
        if ($loadObj && !is_null($mysql->res["usu_int_codigo"])) {
            $usuarioDao = new UsuarioDao();
            $usuario = $usuarioDao->selectById($usuario);
        }
        $simulacao->setUsuario($usuario);

        $empresa = new Empresa();
        $empresa->setEmp_int_codigo($mysql->res["emp_int_codigo"]);
        if ($loadObj && !is_null($mysql->res["emp_int_codigo"])) {
            $empresaDao = new EmpresaDao();
            $empresa = $empresaDao->selectById($empresa);
        }
        $simulacao->setEmpresa($empresa);


        $estado = new Estado();
        $estado->setEst_cha_sigla($mysql->res["est_cha_sigla"]);
        if ($loadObj) {
            $estadoDao = new EstadoDao();
            $estado = $estadoDao->selectById($estado);
        }
        $simulacao->setEstado($estado);

        $simulacao->setSim_dti_criacao($mysql->res["sim_dti_criacao"]);
        $simulacao->setSim_dti_criacao_format($mysql->res["sim_dti_criacao_format"]);
        $simulacao->setSim_dat_venda($mysql->res["sim_dat_venda"]);
        $simulacao->setSim_dat_venda_format($mysql->res["sim_dat_venda_format"]);
        $simulacao->setSim_dat_prescricao($mysql->res["sim_dat_prescricao"]);
        $simulacao->setSim_dat_prescricao_format($mysql->res["sim_dat_prescricao_format"]);

        $medico = new Medico();
        $medico->setMed_int_codigo($mysql->res["med_int_codigo"]);
        if ($loadObj) {
            $medicoDao = new MedicoDao();
            $medico = $medicoDao->selectById($medico);
        }
        $simulacao->setMedico($medico);

        $paciente = new Paciente();
        $paciente->setPac_int_codigo($mysql->res["pac_int_codigo"]);
        if ($loadObj) {
            $pacienteDao = new PacienteDao();
            $paciente = $pacienteDao->selectById($paciente);
        }
        $simulacao->setPaciente($paciente);

        return $simulacao;
    }

}
