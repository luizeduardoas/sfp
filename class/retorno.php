<?php

class Retorno {

    private $ret_cha_codigo;
    private $ret_var_descricao;
    private $ret_var_video;

    public function getRet_cha_codigo() {
        return $this->ret_cha_codigo;
    }

    public function setRet_cha_codigo($ret_cha_codigo) {
        $this->ret_cha_codigo = $ret_cha_codigo;
    }

    public function getRet_var_descricao() {
        return $this->ret_var_descricao;
    }

    public function setRet_var_descricao($ret_var_descricao) {
        $this->ret_var_descricao = $ret_var_descricao;
    }

    function getRet_var_video() {
        //return (seNuloOuVazio($this->ret_var_video) ? 'https://player.vimeo.com/video/241416277?h=97d6ebf50c' : $this->ret_var_video);
        return $this->ret_var_video;
    }

    function setRet_var_video($ret_var_video) {
        $this->ret_var_video = $ret_var_video;
    }

    public function getArray() {
        $array = array();
        $array["ret_cha_codigo"] = $this->ret_cha_codigo;
        $array["ret_var_descricao"] = $this->ret_var_descricao;
        $array["ret_var_video"] = $this->ret_var_video;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->ret_cha_codigo;
        $array["Descrição"] = $this->ret_var_descricao;
        $array["Vídeo"] = $this->ret_var_video;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->ret_cha_codigo . ' - ' . $this->ret_var_descricao : '' . $this->ret_cha_codigo;
    }

}
