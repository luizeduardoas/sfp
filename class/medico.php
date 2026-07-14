<?php

class Medico {

    private $med_int_codigo;
    private $med_var_nome;
    private $med_var_crm;
    private $med_cha_status;
    private $med_cha_status_format;

    public function getMed_int_codigo() {
        return $this->med_int_codigo;
    }

    public function setMed_int_codigo($med_int_codigo) {
        $this->med_int_codigo = $med_int_codigo;
    }

    public function getMed_var_nome() {
        return $this->med_var_nome;
    }

    public function setMed_var_nome($med_var_nome) {
        $this->med_var_nome = $med_var_nome;
    }

    public function getMed_var_crm() {
        return $this->med_var_crm;
    }

    public function setMed_var_crm($med_var_crm) {
        $this->med_var_crm = $med_var_crm;
    }

    public function getMed_cha_status() {
        return $this->med_cha_status;
    }

    public function setMed_cha_status($med_cha_status) {
        $this->med_cha_status = $med_cha_status;
    }

    public function getMed_cha_status_format() {
        return $this->med_cha_status_format;
    }

    public function setMed_cha_status_format($med_cha_status_format) {
        $this->med_cha_status_format = $med_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["med_int_codigo"] = $this->med_int_codigo;
        $array["med_var_nome"] = $this->med_var_nome;
        $array["med_var_crm"] = $this->med_var_crm;
        $array["med_cha_status"] = $this->med_cha_status;
        $array["med_cha_status_format"] = $this->med_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->med_int_codigo;
        $array["Nome"] = $this->med_var_nome;
        $array["CRM"] = $this->med_var_crm;
        $array["Status"] = $this->med_cha_status;
        $array["Status"] = $this->med_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->med_int_codigo . ' - ' . $this->med_var_crm . ' - ' . $this->med_var_nome : '' . $this->med_var_crm . ' - ' . $this->med_var_nome;
    }

}
