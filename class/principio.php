<?php

class Principio {

    private $pri_int_codigo;
    private $pri_var_descricao;
    private $pri_var_identificador;
    private $pri_cha_sexo;
    private $pri_cha_sexo_format;
    private $pri_int_idade_minima;
    private $pri_int_idade_maxima;
    private $pri_int_validade;
    private $pri_int_quantidade_minima;
    private $pri_int_quantidade_maxima;
    private $pri_int_tempo_bloqueio;
    private $pri_dec_taxa;
    private $pri_dec_taxa_format;

    public function getPri_int_codigo() {
        return $this->pri_int_codigo;
    }

    public function setPri_int_codigo($pri_int_codigo) {
        $this->pri_int_codigo = $pri_int_codigo;
    }

    public function getPri_var_descricao() {
        return $this->pri_var_descricao;
    }

    public function setPri_var_descricao($pri_var_descricao) {
        $this->pri_var_descricao = $pri_var_descricao;
    }

    public function getPri_var_identificador() {
        return $this->pri_var_identificador;
    }

    public function setPri_var_identificador($pri_var_identificador) {
        $this->pri_var_identificador = $pri_var_identificador;
    }

    function getPri_cha_sexo() {
        return $this->pri_cha_sexo;
    }

    function getPri_cha_sexo_format() {
        return $this->pri_cha_sexo_format;
    }

    function getPri_int_idade_minima() {
        return $this->pri_int_idade_minima;
    }

    function getPri_int_idade_maxima() {
        return $this->pri_int_idade_maxima;
    }

    function getPri_int_validade() {
        return $this->pri_int_validade;
    }

    function getPri_int_quantidade_minima() {
        return $this->pri_int_quantidade_minima;
    }

    function getPri_int_quantidade_maxima() {
        return $this->pri_int_quantidade_maxima;
    }

    function setPri_cha_sexo($pri_cha_sexo) {
        $this->pri_cha_sexo = $pri_cha_sexo;
    }

    function setPri_cha_sexo_format($pri_cha_sexo_format) {
        $this->pri_cha_sexo_format = $pri_cha_sexo_format;
    }

    function setPri_int_idade_minima($pri_int_idade_minima) {
        $this->pri_int_idade_minima = $pri_int_idade_minima;
    }

    function setPri_int_idade_maxima($pri_int_idade_maxima) {
        $this->pri_int_idade_maxima = $pri_int_idade_maxima;
    }

    function setPri_int_validade($pri_int_validade) {
        $this->pri_int_validade = $pri_int_validade;
    }

    function setPri_int_quantidade_minima($pri_int_quantidade_minima) {
        $this->pri_int_quantidade_minima = $pri_int_quantidade_minima;
    }

    function setPri_int_quantidade_maxima($pri_int_quantidade_maxima) {
        $this->pri_int_quantidade_maxima = $pri_int_quantidade_maxima;
    }

    function getPri_int_tempo_bloqueio() {
        return $this->pri_int_tempo_bloqueio;
    }

    function getPri_dec_taxa() {
        return $this->pri_dec_taxa;
    }

    function getPri_dec_taxa_format() {
        return $this->pri_dec_taxa_format;
    }

    function setPri_int_tempo_bloqueio($pri_int_tempo_bloqueio) {
        $this->pri_int_tempo_bloqueio = $pri_int_tempo_bloqueio;
    }

    function setPri_dec_taxa($pri_dec_taxa) {
        $this->pri_dec_taxa = $pri_dec_taxa;
    }

    function setPri_dec_taxa_format($pri_dec_taxa_format) {
        $this->pri_dec_taxa_format = $pri_dec_taxa_format;
    }

    public function getArray() {
        $array = array();
        $array["pri_int_codigo"] = $this->pri_int_codigo;
        $array["pri_var_descricao"] = $this->pri_var_descricao;
        $array["pri_var_identificador"] = $this->pri_var_identificador;
        $array["pri_cha_sexo"] = $this->pri_cha_sexo;
        $array["pri_cha_sexo_format"] = $this->pri_cha_sexo_format;
        $array["pri_int_idade_minima"] = $this->pri_int_idade_minima;
        $array["pri_int_idade_maxima"] = $this->pri_int_idade_maxima;
        $array["pri_int_validade"] = $this->pri_int_validade;
        $array["pri_int_quantidade_minima"] = $this->pri_int_quantidade_minima;
        $array["pri_int_quantidade_maxima"] = $this->pri_int_quantidade_maxima;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->pri_int_codigo;
        $array["Descrição"] = $this->pri_var_descricao;
        $array["Identificador"] = $this->pri_var_identificador;
        $array["Sexo"] = $this->pri_cha_sexo_format;
        $array["Idade Mínima"] = $this->pri_int_idade_minima;
        $array["Idade Máxima"] = $this->pri_int_idade_maxima;
        $array["Dias de Validade"] = $this->pri_int_validade;
        $array["Quantidade Mínima"] = $this->pri_int_quantidade_minima;
        $array["Quantidade Máxima"] = $this->pri_int_quantidade_maxima;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->pri_var_identificador . ' - ' . $this->pri_var_descricao : '' . $this->pri_var_descricao;
    }

}
