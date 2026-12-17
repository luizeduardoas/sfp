<?php

class Paciente {

    private $pac_int_codigo;
    private $pac_var_nome;
    private $pac_var_cpf;
    private $pac_cha_sexo;
    private $pac_cha_sexo_format;
    private $pac_int_idade;
    private $pac_dat_nascimento;
    private $emp_int_codigo;
    private $pac_cha_status;
    private $pac_cha_status_format;

    public function getPac_dat_nascimento() {
        return $this->pac_dat_nascimento;
    }

    public function setPac_dat_nascimento($pac_dat_nascimento) {
        $this->pac_dat_nascimento = $pac_dat_nascimento;
    }

    public function getPac_dat_nascimento_format() {
        return (empty($this->pac_dat_nascimento)) ? '' : date('d/m/Y', strtotime($this->pac_dat_nascimento));
    }

    public function getEmp_int_codigo() {
        return $this->emp_int_codigo;
    }

    public function setEmp_int_codigo($emp_int_codigo) {
        $this->emp_int_codigo = $emp_int_codigo;
    }

    public function getPac_int_codigo() {
        return $this->pac_int_codigo;
    }

    public function setPac_int_codigo($pac_int_codigo) {
        $this->pac_int_codigo = $pac_int_codigo;
    }

    public function getPac_var_nome() {
        return $this->pac_var_nome;
    }

    public function setPac_var_nome($pac_var_nome) {
        $this->pac_var_nome = $pac_var_nome;
    }

    public function getPac_var_cpf() {
        return $this->pac_var_cpf;
    }

    public function setPac_var_cpf($pac_var_cpf) {
        $this->pac_var_cpf = $pac_var_cpf;
    }

    public function getPac_cha_sexo() {
        return $this->pac_cha_sexo;
    }

    public function setPac_cha_sexo($pac_cha_sexo) {
        $this->pac_cha_sexo = $pac_cha_sexo;
    }

    public function getPac_cha_sexo_format() {
        return $this->pac_cha_sexo_format;
    }

    public function setPac_cha_sexo_format($pac_cha_sexo_format) {
        $this->pac_cha_sexo_format = $pac_cha_sexo_format;
    }

    public function getPac_int_idade() {
        return $this->pac_int_idade;
    }

    public function setPac_int_idade($pac_int_idade) {
        $this->pac_int_idade = $pac_int_idade;
    }

    public function getPac_cha_status() {
        return $this->pac_cha_status;
    }

    public function setPac_cha_status($pac_cha_status) {
        $this->pac_cha_status = $pac_cha_status;
    }

    public function getPac_cha_status_format() {
        return $this->pac_cha_status_format;
    }

    public function setPac_cha_status_format($pac_cha_status_format) {
        $this->pac_cha_status_format = $pac_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["pac_int_codigo"] = $this->pac_int_codigo;
        $array["pac_var_nome"] = $this->pac_var_nome;
        $array["pac_var_cpf"] = $this->pac_var_cpf;
        $array["pac_cha_sexo"] = $this->pac_cha_sexo;
        $array["pac_cha_sexo_format"] = $this->pac_cha_sexo_format;
        $array["pac_int_idade"] = $this->pac_int_idade;
        $array["pac_dat_nascimento"] = $this->pac_dat_nascimento;
        $array["emp_int_codigo"] = $this->emp_int_codigo;
        $array["pac_cha_status"] = $this->pac_cha_status;
        $array["pac_cha_status_format"] = $this->pac_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->pac_int_codigo;
        $array["Nome"] = $this->pac_var_nome;
        $array["CPF"] = $this->pac_var_cpf;
        $array["Sexo"] = $this->pac_cha_sexo;
        $array["Sexo"] = $this->pac_cha_sexo_format;
        $array["Idade"] = $this->pac_int_idade;
        $array["Status"] = $this->pac_cha_status;
        $array["Status"] = $this->pac_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->pac_int_codigo . ' - ' . $this->pac_var_cpf . ' - ' . $this->pac_var_nome : '' . $this->pac_var_cpf . ' - ' . $this->pac_var_nome;
    }

}
