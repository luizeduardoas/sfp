<?php

class Pagina {

    private $pag_int_codigo;
    private $pag_var_titulo;
    private $pag_var_subtitulo;
    private $pag_var_link;
    private $pag_txt_conteudo;
    private $pag_cha_tipo;
    private $pag_cha_tipo_format;

    public function getPag_int_codigo() {
        return $this->pag_int_codigo;
    }

    public function setPag_int_codigo($pag_int_codigo) {
        $this->pag_int_codigo = $pag_int_codigo;
    }

    public function getPag_var_titulo() {
        return $this->pag_var_titulo;
    }

    public function setPag_var_titulo($pag_var_titulo) {
        $this->pag_var_titulo = $pag_var_titulo;
    }

    public function getPag_var_subtitulo() {
        return $this->pag_var_subtitulo;
    }

    public function setPag_var_subtitulo($pag_var_subtitulo) {
        $this->pag_var_subtitulo = $pag_var_subtitulo;
    }

    public function getPag_var_link() {
        return $this->pag_var_link;
    }

    public function setPag_var_link($pag_var_link) {
        $this->pag_var_link = $pag_var_link;
    }

    public function getPag_txt_conteudo() {
        return $this->pag_txt_conteudo;
    }

    public function setPag_txt_conteudo($pag_txt_conteudo) {
        $this->pag_txt_conteudo = $pag_txt_conteudo;
    }

    function getPag_cha_tipo() {
        return $this->pag_cha_tipo;
    }

    function getPag_cha_tipo_format() {
        return $this->pag_cha_tipo_format;
    }

    function setPag_cha_tipo($pag_cha_tipo) {
        $this->pag_cha_tipo = $pag_cha_tipo;
    }

    function setPag_cha_tipo_format($pag_cha_tipo_format) {
        $this->pag_cha_tipo_format = $pag_cha_tipo_format;
    }

    public function getArray() {
        $array = array();
        $array["pag_int_codigo"] = $this->pag_int_codigo;
        $array["pag_var_titulo"] = $this->pag_var_titulo;
        $array["pag_var_subtitulo"] = $this->pag_var_subtitulo;
        $array["pag_var_link"] = $this->pag_var_link;
        $array["pag_txt_conteudo"] = $this->pag_txt_conteudo;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->pag_int_codigo;
        $array["Título"] = $this->pag_var_titulo;
        $array["Subtítulo"] = $this->pag_var_subtitulo;
        $array["Link"] = $this->pag_var_link;
        $array["Conteúdo"] = $this->pag_txt_conteudo;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->pag_int_codigo . ' - ' . $this->pag_var_titulo : '' . $this->pag_var_titulo;
    }

}
