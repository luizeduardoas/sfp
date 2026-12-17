<?php

class Simulacao {

    private $sim_int_codigo;
    /* @var $caso Caso */
    private $caso;
    /* @var $usuario Usuario */
    private $usuario;
    /* @var $empresa Empresa */
    private $empresa;
    /* @var $estado Estado */
    private $estado;
    private $sim_dti_criacao;
    private $sim_dti_criacao_format;
    private $sim_dat_venda;
    private $sim_dat_venda_format;
    private $sim_dat_prescricao;
    private $sim_dat_prescricao_format;
    /* @var $medico Medico */
    private $medico;
    /* @var $paciente Paciente */
    private $paciente;

    public function getSim_int_codigo() {
        return $this->sim_int_codigo;
    }

    public function setSim_int_codigo($sim_int_codigo) {
        $this->sim_int_codigo = $sim_int_codigo;
    }

    /** @return Caso */
    public function getCaso() {
        return $this->caso;
    }

    /** @param Caso $caso */
    public function setCaso($caso) {
        $this->caso = $caso;
    }

    /** @return Usuario */
    public function getUsuario() {
        return $this->usuario;
    }

    /** @param Usuario $usuario */
    public function setUsuario($usuario) {
        $this->usuario = $usuario;
    }

    /** @return Empresa */
    public function getEmpresa() {
        return $this->empresa;
    }

    /** @param Empresa $empresa */
    public function setEmpresa($empresa) {
        $this->empresa = $empresa;
    }

    /** @return Estado */
    public function getEstado() {
        return $this->estado;
    }

    /** @param Estado $estado */
    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function getSim_dti_criacao() {
        return $this->sim_dti_criacao;
    }

    public function setSim_dti_criacao($sim_dti_criacao) {
        $this->sim_dti_criacao = $sim_dti_criacao;
    }

    public function getSim_dti_criacao_format() {
        return $this->sim_dti_criacao_format;
    }

    public function setSim_dti_criacao_format($sim_dti_criacao_format) {
        $this->sim_dti_criacao_format = $sim_dti_criacao_format;
    }

    public function getSim_dat_venda() {
        return $this->sim_dat_venda;
    }

    public function setSim_dat_venda($sim_dat_venda) {
        $this->sim_dat_venda = $sim_dat_venda;
    }

    public function getSim_dat_venda_format() {
        return $this->sim_dat_venda_format;
    }

    public function setSim_dat_venda_format($sim_dat_venda_format) {
        $this->sim_dat_venda_format = $sim_dat_venda_format;
    }

    public function getSim_dat_prescricao() {
        return $this->sim_dat_prescricao;
    }

    public function setSim_dat_prescricao($sim_dat_prescricao) {
        $this->sim_dat_prescricao = $sim_dat_prescricao;
    }

    public function getSim_dat_prescricao_format() {
        return $this->sim_dat_prescricao_format;
    }

    public function setSim_dat_prescricao_format($sim_dat_prescricao_format) {
        $this->sim_dat_prescricao_format = $sim_dat_prescricao_format;
    }

    /** @return Medico */
    public function getMedico() {
        return $this->medico;
    }

    /** @param Medico $medico */
    public function setMedico($medico) {
        $this->medico = $medico;
    }

    /** @return Paciente */
    public function getPaciente() {
        return $this->paciente;
    }

    /** @param Paciente $paciente */
    public function setPaciente($paciente) {
        $this->paciente = $paciente;
    }

    public function getArray() {
        $array = array();
        $array["sim_int_codigo"] = $this->sim_int_codigo;
        $array["cas_int_codigo"] = $this->caso->getCas_int_codigo();
        $array["Caso"] = $this->caso->getDescricao();
        $array["usu_int_codigo"] = $this->usuario->getUsu_int_codigo();
        $array["Usuário"] = $this->usuario->getDescricao();
        $array["emp_int_codigo"] = $this->empresa->getEmp_int_codigo();
        $array["Empresa"] = $this->empresa->getDescricao();
        $array["est_cha_sigla"] = $this->estado->getEst_cha_sigla();
        $array["Estado"] = $this->estado->getDescricao();
        $array["sim_dti_criacao"] = $this->sim_dti_criacao;
        $array["sim_dti_criacao_format"] = $this->sim_dti_criacao_format;
        $array["sim_dat_venda"] = $this->sim_dat_venda;
        $array["sim_dat_venda_format"] = $this->sim_dat_venda_format;
        $array["sim_dat_prescricao"] = $this->sim_dat_prescricao;
        $array["sim_dat_prescricao_format"] = $this->sim_dat_prescricao_format;
        $array["med_int_codigo"] = $this->medico->getMed_int_codigo();
        $array["Medico"] = $this->medico->getDescricao();
        $array["pac_int_codigo"] = $this->paciente->getPac_int_codigo();
        $array["Paciente"] = $this->paciente->getDescricao();

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->sim_int_codigo;
        $array["Caso"] = $this->caso->getDescricao();
        $array["Usuário"] = $this->usuario->getDescricao();
        $array["Empresa"] = $this->empresa->getDescricao();
        $array["Estado"] = $this->estado->getDescricao();
        $array["Data e Hora"] = $this->sim_dti_criacao;
        $array["Data e Hora"] = $this->sim_dti_criacao_format;
        $array["Data de Venda"] = $this->sim_dat_venda;
        $array["Data de Venda"] = $this->sim_dat_venda_format;
        $array["Data de Prescrição"] = $this->sim_dat_prescricao;
        $array["Data de Prescrição"] = $this->sim_dat_prescricao_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->sim_int_codigo . ' - ' . $this->cas_int_codigo : '' . $this->cas_int_codigo;
    }

}
