<?php

class Banner {

    private $ban_int_codigo;
    private $ban_var_titulo;
    private $ban_var_arquivo;
    private $ban_var_link;
    private $ban_var_local;
    private $ban_var_local_format;
    private $ban_dti_inicio;
    private $ban_dti_inicio_format;
    private $ban_dti_termino;
    private $ban_dti_termino_format;
    private $ban_var_target;

    public function getBan_int_codigo() {
        return $this->ban_int_codigo;
    }

    public function setBan_int_codigo($ban_int_codigo) {
        $this->ban_int_codigo = $ban_int_codigo;
    }

    public function getBan_var_titulo() {
        return $this->ban_var_titulo;
    }

    public function setBan_var_titulo($ban_var_titulo) {
        $this->ban_var_titulo = $ban_var_titulo;
    }

    public function getBan_var_arquivo() {
        return $this->ban_var_arquivo;
    }

    public function setBan_var_arquivo($ban_var_arquivo) {
        $this->ban_var_arquivo = $ban_var_arquivo;
    }

    public function getBan_var_link() {
        return $this->ban_var_link;
    }

    public function setBan_var_link($ban_var_link) {
        $this->ban_var_link = $ban_var_link;
    }

    public function getBan_var_local() {
        return $this->ban_var_local;
    }

    public function setBan_var_local($ban_var_local) {
        $this->ban_var_local = $ban_var_local;
    }

    function getBan_var_local_format() {
        return $this->ban_var_local_format;
    }

    function setBan_var_local_format($ban_var_local_format) {
        $this->ban_var_local_format = $ban_var_local_format;
    }

    public function getBan_dti_inicio() {
        return $this->ban_dti_inicio;
    }

    public function setBan_dti_inicio($ban_dti_inicio) {
        $this->ban_dti_inicio = $ban_dti_inicio;
    }

    public function getBan_dti_inicio_format() {
        return $this->ban_dti_inicio_format;
    }

    public function setBan_dti_inicio_format($ban_dti_inicio_format) {
        $this->ban_dti_inicio_format = $ban_dti_inicio_format;
    }

    public function getBan_dti_termino() {
        return $this->ban_dti_termino;
    }

    public function setBan_dti_termino($ban_dti_termino) {
        $this->ban_dti_termino = $ban_dti_termino;
    }

    public function getBan_dti_termino_format() {
        return $this->ban_dti_termino_format;
    }

    public function setBan_dti_termino_format($ban_dti_termino_format) {
        $this->ban_dti_termino_format = $ban_dti_termino_format;
    }

    public function getBan_var_target() {
        return $this->ban_var_target;
    }

    public function setBan_var_target($ban_var_target) {
        $this->ban_var_target = $ban_var_target;
    }

    public function getArray() {
        $array = array();
        $array["ban_int_codigo"] = $this->ban_int_codigo;
        $array["ban_var_titulo"] = $this->ban_var_titulo;
        $array["ban_var_arquivo"] = $this->ban_var_arquivo;
        $array["ban_var_link"] = $this->ban_var_link;
        $array["ban_var_local"] = $this->ban_var_local;
        $array["ban_var_local_format"] = $this->ban_var_local_format;
        $array["ban_dti_inicio"] = $this->ban_dti_inicio;
        $array["ban_dti_inicio_format"] = $this->ban_dti_inicio_format;
        $array["ban_dti_termino"] = $this->ban_dti_termino;
        $array["ban_dti_termino_format"] = $this->ban_dti_termino_format;
        $array["ban_var_target"] = $this->ban_var_target;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->ban_int_codigo;
        $array["Título"] = $this->ban_var_titulo;
        $array["Link"] = $this->ban_var_link;
        $array["Início"] = $this->ban_dti_inicio_format;
        $array["Término"] = $this->ban_dti_termino_format;
        $array["Local"] = $this->ban_var_local_format;
        $array["Target"] = $this->ban_var_target;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->ban_int_codigo . ' - ' . $this->ban_var_titulo : '' . $this->ban_var_titulo;
    }

}
