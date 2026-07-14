<?php

class Relatorio {

    private $rel_int_codigo;
    private $rel_var_titulo;
    private $rel_txt_query;
    private $rel_var_permissao;
    private $rel_txt_projecoes;
    private $rel_cha_status;
    private $rel_cha_status_format;

    public function getRel_int_codigo() {
        return $this->rel_int_codigo;
    }

    public function setRel_int_codigo($rel_int_codigo) {
        $this->rel_int_codigo = $rel_int_codigo;
    }

    public function getRel_var_titulo() {
        return $this->rel_var_titulo;
    }

    public function setRel_var_titulo($rel_var_titulo) {
        $this->rel_var_titulo = $rel_var_titulo;
    }

    public function getRel_txt_query() {
        return $this->rel_txt_query;
    }

    public function setRel_txt_query($rel_txt_query) {
        $this->rel_txt_query = $rel_txt_query;
    }

    public function getRel_var_permissao() {
        return $this->rel_var_permissao;
    }

    public function setRel_var_permissao($rel_var_permissao) {
        $this->rel_var_permissao = $rel_var_permissao;
    }

    public function getRel_txt_projecoes() {
        return $this->rel_txt_projecoes;
    }

    public function setRel_txt_projecoes($rel_txt_projecoes) {
        $this->rel_txt_projecoes = $rel_txt_projecoes;
    }

    function getRel_cha_status() {
        return $this->rel_cha_status;
    }

    function getRel_cha_status_format() {
        return $this->rel_cha_status_format;
    }

    function setRel_cha_status($rel_cha_status) {
        $this->rel_cha_status = $rel_cha_status;
    }

    function setRel_cha_status_format($rel_cha_status_format) {
        $this->rel_cha_status_format = $rel_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["rel_int_codigo"] = $this->rel_int_codigo;
        $array["rel_var_titulo"] = $this->rel_var_titulo;
        $array["rel_txt_query"] = $this->rel_txt_query;
        $array["rel_var_permissao"] = $this->rel_var_permissao;
        $array["rel_txt_projecoes"] = $this->rel_txt_projecoes;
        $array["rel_cha_status"] = $this->rel_cha_status;
        $array["rel_cha_status_format"] = $this->rel_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->rel_int_codigo;
        $array["Título"] = $this->rel_var_titulo;
        $array["Query"] = $this->rel_txt_query;
        $array["Permissão"] = $this->rel_var_permissao;
        $array["Projeções"] = $this->rel_txt_projecoes;
        $array["Status"] = $this->rel_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->rel_int_codigo . ' - ' . $this->rel_var_titulo : '' . $this->rel_var_titulo;
    }

}
