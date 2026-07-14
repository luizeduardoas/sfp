<?php

class Aluno {

    private $alu_int_codigo;
    /* @var $usuario Usuario */
    private $usuario;
    private $use_int_codigo;
    private $alu_var_nome;
    /* @var $estado Estado */
    private $estado;

    public function getAlu_int_codigo() {
        return $this->alu_int_codigo;
    }

    public function setAlu_int_codigo($alu_int_codigo) {
        $this->alu_int_codigo = $alu_int_codigo;
    }

    /** @return Usuario */
    public function getUsuario() {
        return $this->usuario;
    }

    /** @param Usuario $usuario */
    public function setUsuario($usuario) {
        $this->usuario = $usuario;
    }

    public function getUse_int_codigo() {
        return $this->use_int_codigo;
    }

    public function setUse_int_codigo($use_int_codigo) {
        $this->use_int_codigo = $use_int_codigo;
    }

    public function getAlu_var_nome() {
        return $this->alu_var_nome;
    }

    public function setAlu_var_nome($alu_var_nome) {
        $this->alu_var_nome = $alu_var_nome;
    }

    /** @return Estado */
    public function getEstado() {
        return $this->estado;
    }

    /** @param Estado $estado */
    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function getArray() {
        $array = array();
        $array["alu_int_codigo"] = $this->alu_int_codigo;
        $array["usu_int_codigo"] = $this->usuario->getUsu_int_codigo();
        $array["Usuário"] = $this->usuario->getDescricao();
        $array["use_int_codigo"] = $this->use_int_codigo;
        $array["alu_var_nome"] = $this->alu_var_nome;
        $array["est_cha_sigla"] = $this->estado->getEst_cha_sigla();
        $array["Estado"] = $this->estado->getDescricao();

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->alu_int_codigo;
        $array["Usuário"] = $this->usuario->getDescricao();
        $array["Usuário AVA"] = $this->use_int_codigo;
        $array["Nome"] = $this->alu_var_nome;
        $array["Estado"] = $this->estado->getDescricao();

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->alu_int_codigo . ' - ' . $this->alu_var_nome : '' . $this->alu_var_nome;
    }

}
