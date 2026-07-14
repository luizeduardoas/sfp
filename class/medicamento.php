<?php

class Medicamento {

    private $med_int_codigo;
    /* @var $principio Principio */
    private $principio;
    /* @var $intercambialidade Intercambialidade */
    private $intercambialidade;
    private $med_var_ean;
    private $med_var_nome;
    private $med_var_apresentacao;
    private $med_cha_participa;
    private $med_cha_participa_format;
    private $med_int_quantidade_apresentacao;

    public function getMed_int_codigo() {
        return $this->med_int_codigo;
    }

    public function setMed_int_codigo($med_int_codigo) {
        $this->med_int_codigo = $med_int_codigo;
    }

    /** @return Principio */
    public function getPrincipio() {
        return $this->principio;
    }

    /** @param Principio $principio */
    public function setPrincipio($principio) {
        $this->principio = $principio;
    }

    /** @return Intercambialidade */
    public function getIntercambialidade() {
        return $this->intercambialidade;
    }

    /** @param Intercambialidade $intercambialidade */
    public function setIntercambialidade($intercambialidade) {
        $this->intercambialidade = $intercambialidade;
    }

    public function getMed_var_ean() {
        return $this->med_var_ean;
    }

    public function setMed_var_ean($med_var_ean) {
        $this->med_var_ean = $med_var_ean;
    }

    public function getMed_var_nome() {
        return $this->med_var_nome;
    }

    public function setMed_var_nome($med_var_nome) {
        $this->med_var_nome = $med_var_nome;
    }

    public function getMed_var_apresentacao() {
        return $this->med_var_apresentacao;
    }

    public function setMed_var_apresentacao($med_var_apresentacao) {
        $this->med_var_apresentacao = $med_var_apresentacao;
    }

    function getMed_cha_participa() {
        return $this->med_cha_participa;
    }

    function getMed_cha_participa_format() {
        return $this->med_cha_participa_format;
    }

    function setMed_cha_participa($med_cha_participa) {
        $this->med_cha_participa = $med_cha_participa;
    }

    function setMed_cha_participa_format($med_cha_participa_format) {
        $this->med_cha_participa_format = $med_cha_participa_format;
    }

    public function getMed_int_quantidade_apresentacao() {
        return $this->med_int_quantidade_apresentacao;
    }

    public function setMed_int_quantidade_apresentacao($med_int_quantidade_apresentacao) {
        $this->med_int_quantidade_apresentacao = $med_int_quantidade_apresentacao;
    }

    public function getArray() {
        $array = array();
        $array["med_int_codigo"] = $this->med_int_codigo;
        $array["pri_int_codigo"] = $this->principio->getPri_int_codigo();
        $array["Princípio"] = $this->principio->getDescricao();
        $array["int_int_codigo"] = $this->intercambialidade->getInt_int_codigo();
        $array["Intercambialidade"] = $this->intercambialidade->getDescricao();
        $array["med_var_ean"] = $this->med_var_ean;
        $array["med_var_nome"] = $this->med_var_nome;
        $array["med_var_apresentacao"] = $this->med_var_apresentacao;
        $array["med_cha_participa"] = $this->med_cha_participa;
        $array["med_cha_participa_format"] = $this->med_cha_participa_format;
        $array["med_int_quantidade_apresentacao"] = $this->med_int_quantidade_apresentacao;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->med_int_codigo;
        $array["Princípio"] = $this->principio->getDescricao();
        $array["Intercambialidade"] = $this->intercambialidade->getDescricao();
        $array["EAN"] = $this->med_var_ean;
        $array["Nome"] = $this->med_var_nome;
        $array["Apresentação"] = $this->med_var_apresentacao;
        $array["Participa"] = $this->med_cha_participa_format;
        $array["Quantidade de Apresentação"] = $this->med_int_quantidade_apresentacao;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->med_var_ean . ' - ' . $this->med_var_nome : '' . $this->med_var_nome;
    }

}
