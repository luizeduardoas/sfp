<?php

class Filtro {

    private $fil_int_codigo;
    /* @var $relatorio Relatorio */
    private $relatorio;
    private $fil_var_identificador;
    private $fil_var_titulo;
    private $fil_cha_tipo;
    private $fil_cha_tipo_format;
    private $fil_int_tamanho;
    private $fil_int_ordem;
    private $fil_txt_valores;
    private $fil_var_default;

    public function getFil_int_codigo() {
        return $this->fil_int_codigo;
    }

    public function setFil_int_codigo($fil_int_codigo) {
        $this->fil_int_codigo = $fil_int_codigo;
    }

    /** @return Relatorio */
    public function getRelatorio() {
        return $this->relatorio;
    }

    /** @param Relatorio $relatorio */
    public function setRelatorio($relatorio) {
        $this->relatorio = $relatorio;
    }

    public function getFil_var_identificador() {
        return $this->fil_var_identificador;
    }

    public function setFil_var_identificador($fil_var_identificador) {
        $this->fil_var_identificador = $fil_var_identificador;
    }

    public function getFil_var_titulo() {
        return $this->fil_var_titulo;
    }

    public function setFil_var_titulo($fil_var_titulo) {
        $this->fil_var_titulo = $fil_var_titulo;
    }

    public function getFil_cha_tipo() {
        return $this->fil_cha_tipo;
    }

    public function setFil_cha_tipo($fil_cha_tipo) {
        $this->fil_cha_tipo = $fil_cha_tipo;
    }

    public function getFil_cha_tipo_format() {
        return $this->fil_cha_tipo_format;
    }

    public function setFil_cha_tipo_format($fil_cha_tipo_format) {
        $this->fil_cha_tipo_format = $fil_cha_tipo_format;
    }

    public function getFil_int_tamanho() {
        return $this->fil_int_tamanho;
    }

    public function setFil_int_tamanho($fil_int_tamanho) {
        $this->fil_int_tamanho = $fil_int_tamanho;
    }

    public function getFil_int_ordem() {
        return $this->fil_int_ordem;
    }

    public function setFil_int_ordem($fil_int_ordem) {
        $this->fil_int_ordem = $fil_int_ordem;
    }

    public function getFil_txt_valores() {
        return $this->fil_txt_valores;
    }

    public function setFil_txt_valores($fil_txt_valores) {
        $this->fil_txt_valores = $fil_txt_valores;
    }

    function getFil_var_default() {
        return $this->fil_var_default;
    }

    function setFil_var_default($fil_var_default) {
        $this->fil_var_default = $fil_var_default;
    }

    public function getArray() {
        $array = array();
        $array["fil_int_codigo"] = $this->fil_int_codigo;
        $array["rel_int_codigo"] = $this->relatorio->getRel_int_codigo();
        $array["Relatório"] = $this->relatorio->getDescricao();
        $array["fil_var_identificador"] = $this->fil_var_identificador;
        $array["fil_var_titulo"] = $this->fil_var_titulo;
        $array["fil_cha_tipo"] = $this->fil_cha_tipo;
        $array["fil_cha_tipo_format"] = $this->fil_cha_tipo_format;
        $array["fil_int_tamanho"] = $this->fil_int_tamanho;
        $array["fil_int_ordem"] = $this->fil_int_ordem;
        $array["fil_txt_valores"] = $this->fil_txt_valores;
        $array["fil_var_default"] = $this->fil_var_default;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->fil_int_codigo;
        $array["Relatório"] = $this->relatorio->getDescricao();
        $array["Identificador"] = $this->fil_var_identificador;
        $array["Título"] = $this->fil_var_titulo;
        $array["Tipo"] = $this->fil_cha_tipo;
        $array["Tipo"] = $this->fil_cha_tipo_format;
        $array["Tamanho"] = $this->fil_int_tamanho;
        $array["Ordem"] = $this->fil_int_ordem;
        $array["Valores"] = $this->fil_txt_valores;
        $array["Default"] = $this->fil_var_default;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->fil_int_codigo . ' - ' . $this->fil_var_identificador : '' . $this->fil_var_identificador;
    }

}
