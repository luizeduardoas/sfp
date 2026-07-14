<?php

class Noticia {

    private $not_int_codigo;
    private $not_var_titulo;
    private $not_var_permalink;
    private $not_txt_texto;
    private $not_dti_publicacao;
    private $not_dti_publicacao_format;
    private $not_var_autor;
    private $not_int_visualizacoes;
    private $not_var_thumb;

    public function getNot_int_codigo() {
        return $this->not_int_codigo;
    }

    public function setNot_int_codigo($not_int_codigo) {
        $this->not_int_codigo = $not_int_codigo;
    }

    public function getNot_var_titulo() {
        return $this->not_var_titulo;
    }

    public function setNot_var_titulo($not_var_titulo) {
        $this->not_var_titulo = $not_var_titulo;
    }

    public function getNot_var_permalink() {
        return $this->not_var_permalink;
    }

    public function setNot_var_permalink($not_var_permalink) {
        $this->not_var_permalink = $not_var_permalink;
    }

    public function getNot_txt_texto() {
        return $this->not_txt_texto;
    }

    public function setNot_txt_texto($not_txt_texto) {
        $this->not_txt_texto = $not_txt_texto;
    }

    public function getNot_dti_publicacao() {
        return $this->not_dti_publicacao;
    }

    public function setNot_dti_publicacao($not_dti_publicacao) {
        $this->not_dti_publicacao = $not_dti_publicacao;
    }

    public function getNot_dti_publicacao_format() {
        return $this->not_dti_publicacao_format;
    }

    public function setNot_dti_publicacao_format($not_dti_publicacao_format) {
        $this->not_dti_publicacao_format = $not_dti_publicacao_format;
    }

    public function getNot_var_autor() {
        return $this->not_var_autor;
    }

    public function setNot_var_autor($not_var_autor) {
        $this->not_var_autor = $not_var_autor;
    }

    public function getNot_int_visualizacoes() {
        return $this->not_int_visualizacoes;
    }

    public function setNot_int_visualizacoes($not_int_visualizacoes) {
        $this->not_int_visualizacoes = $not_int_visualizacoes;
    }

    public function getNot_var_thumb() {
        return $this->not_var_thumb;
    }

    public function setNot_var_thumb($not_var_thumb) {
        $this->not_var_thumb = $not_var_thumb;
    }

    public function getArray() {
        $array = array();
        $array["not_int_codigo"] = $this->not_int_codigo;
        $array["not_var_titulo"] = $this->not_var_titulo;
        $array["not_var_permalink"] = $this->not_var_permalink;
        $array["not_txt_texto"] = $this->not_txt_texto;
        $array["not_dti_publicacao"] = $this->not_dti_publicacao;
        $array["not_dti_publicacao_format"] = $this->not_dti_publicacao_format;
        $array["not_var_autor"] = $this->not_var_autor;
        $array["not_int_visualizacoes"] = $this->not_int_visualizacoes;
        $array["not_var_thumb"] = $this->not_var_thumb;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->not_int_codigo;
        $array["Título"] = $this->not_var_titulo;
        $array["Permalink"] = $this->not_var_permalink;
        $array["Texto"] = $this->not_txt_texto;
        $array["Data de Publicação"] = $this->not_dti_publicacao;
        $array["Data de Publicação"] = $this->not_dti_publicacao_format;
        $array["Autor"] = $this->not_var_autor;
        $array["Visualizacoes"] = $this->not_int_visualizacoes;
        $array["Thumb"] = $this->not_var_thumb;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->not_int_codigo . ' - ' . $this->not_var_titulo : '' . $this->not_var_titulo;
    }

}
