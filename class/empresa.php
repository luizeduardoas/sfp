<?php

class Empresa {

    private $emp_int_codigo;
    private $emp_var_nome;
    private $emp_var_razao_social;
    private $emp_var_marca;
    private $emp_var_cnpj;
    private $est_cha_sigla;
    private $emp_cha_status;
    private $emp_cha_status_format;
    private $emp_int_responsaveis;

    public function getEmp_int_codigo() {
        return $this->emp_int_codigo;
    }

    public function setEmp_int_codigo($emp_int_codigo) {
        $this->emp_int_codigo = $emp_int_codigo;
    }

    public function getEmp_var_nome() {
        return $this->emp_var_nome;
    }

    public function setEmp_var_nome($emp_var_nome) {
        $this->emp_var_nome = $emp_var_nome;
    }

    public function getEmp_var_razao_social() {
        return $this->emp_var_razao_social;
    }

    public function setEmp_var_razao_social($emp_var_razao_social) {
        $this->emp_var_razao_social = $emp_var_razao_social;
    }

    public function getEmp_var_marca() {
        return $this->emp_var_marca;
    }

    public function setEmp_var_marca($emp_var_marca) {
        $this->emp_var_marca = $emp_var_marca;
    }

    public function getEmp_var_cnpj() {
        return $this->emp_var_cnpj;
    }

    public function setEmp_var_cnpj($emp_var_cnpj) {
        $this->emp_var_cnpj = $emp_var_cnpj;
    }

    public function getEst_cha_sigla() {
        return $this->est_cha_sigla;
    }

    public function setEst_cha_sigla($est_cha_sigla) {
        $this->est_cha_sigla = $est_cha_sigla;
    }

    public function getEmp_cha_status() {
        return $this->emp_cha_status;
    }

    public function setEmp_cha_status($emp_cha_status) {
        $this->emp_cha_status = $emp_cha_status;
    }

    public function getEmp_cha_status_format() {
        return $this->emp_cha_status_format;
    }

    public function setEmp_cha_status_format($emp_cha_status_format) {
        $this->emp_cha_status_format = $emp_cha_status_format;
    }

    public function getEmp_int_responsaveis() {
        return $this->emp_int_responsaveis;
    }

    public function setEmp_int_responsaveis($emp_int_responsaveis) {
        $this->emp_int_responsaveis = $emp_int_responsaveis;
    }

    public function getArray() {
        $array = array();
        $array["emp_int_codigo"] = $this->emp_int_codigo;
        $array["emp_var_nome"] = $this->emp_var_nome;
        $array["emp_var_razao_social"] = $this->emp_var_razao_social;
        $array["emp_var_marca"] = $this->emp_var_marca;
        $array["emp_var_cnpj"] = $this->emp_var_cnpj;
        $array["est_cha_sigla"] = $this->est_cha_sigla;
        $array["emp_cha_status"] = $this->emp_cha_status;
        $array["emp_cha_status_format"] = $this->emp_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->emp_int_codigo;
        $array["Nome fantasia"] = $this->emp_var_nome;
        $array["Razão social"] = $this->emp_var_razao_social;
        $array["Marca"] = $this->emp_var_marca;
        $array["CNPJ"] = $this->emp_var_cnpj;
        $array["UF"] = $this->est_cha_sigla;
        $array["Status"] = $this->emp_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->emp_int_codigo . ' - ' . $this->emp_var_nome : $this->emp_var_nome;
    }

}
