<?php

class Caso {

    private $cas_int_codigo;
    /* @var $paciente Paciente */
    private $paciente;
    /* @var $medico Medico */
    private $medico;
    private $cas_var_titulo;
    private $cas_cha_status;
    private $cas_cha_status_format;
    private $cas_dat_prescricao;
    private $cas_dat_prescricao_format;

    public function getCas_int_codigo() {
        return $this->cas_int_codigo;
    }

    public function setCas_int_codigo($cas_int_codigo) {
        $this->cas_int_codigo = $cas_int_codigo;
    }

    /** @return Paciente */
    public function getPaciente() {
        return $this->paciente;
    }

    /** @param Paciente $paciente */
    public function setPaciente($paciente) {
        $this->paciente = $paciente;
    }

    /** @return Medico */
    public function getMedico() {
        return $this->medico;
    }

    /** @param Medico $medico */
    public function setMedico($medico) {
        $this->medico = $medico;
    }

    public function getCas_var_titulo() {
        return $this->cas_var_titulo;
    }

    public function setCas_var_titulo($cas_var_titulo) {
        $this->cas_var_titulo = $cas_var_titulo;
    }

    public function getCas_cha_status() {
        return $this->cas_cha_status;
    }

    public function setCas_cha_status($cas_cha_status) {
        $this->cas_cha_status = $cas_cha_status;
    }

    public function getCas_cha_status_format() {
        return $this->cas_cha_status_format;
    }

    public function setCas_cha_status_format($cas_cha_status_format) {
        $this->cas_cha_status_format = $cas_cha_status_format;
    }

    function getCas_dat_prescricao() {
        return $this->cas_dat_prescricao;
    }

    function getCas_dat_prescricao_format() {
        return $this->cas_dat_prescricao_format;
    }

    function setCas_dat_prescricao($cas_dat_prescricao) {
        $this->cas_dat_prescricao = $cas_dat_prescricao;
    }

    function setCas_dat_prescricao_format($cas_dat_prescricao_format) {
        $this->cas_dat_prescricao_format = $cas_dat_prescricao_format;
    }

    public function getArray() {
        $array = array();
        $array["cas_int_codigo"] = $this->cas_int_codigo;
        $array["pac_int_codigo"] = $this->paciente->getPac_int_codigo();
        $array["Paciente"] = $this->paciente->getDescricao();
        $array["med_int_codigo"] = $this->medico->getMed_int_codigo();
        $array["Médico"] = $this->medico->getDescricao();
        $array["cas_var_titulo"] = $this->cas_var_titulo;
        $array["cas_cha_status"] = $this->cas_cha_status;
        $array["cas_cha_status_format"] = $this->cas_cha_status_format;
        $array["cas_dat_prescricao"] = $this->cas_dat_prescricao;
        $array["cas_dat_prescricao_format"] = $this->cas_dat_prescricao_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->cas_int_codigo;
        $array["Paciente"] = $this->paciente->getDescricao();
        $array["Médico"] = $this->medico->getDescricao();
        $array["Título"] = $this->cas_var_titulo;
        $array["Status"] = $this->cas_cha_status_format;
        $array["Data de Prescrição"] = $this->cas_dat_prescricao_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? str_pad($this->cas_int_codigo, 3, '0', STR_PAD_LEFT) . ' - ' . $this->cas_var_titulo : '' . $this->cas_var_titulo;
    }

}
