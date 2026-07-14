<?php

class Intercambialidade {

    private $int_int_codigo;
    private $int_var_descricao;

    public function getInt_int_codigo() {
        return $this->int_int_codigo;
    }

    public function setInt_int_codigo($int_int_codigo) {
        $this->int_int_codigo = $int_int_codigo;
    }

    public function getInt_var_descricao() {
        return $this->int_var_descricao;
    }

    public function setInt_var_descricao($int_var_descricao) {
        $this->int_var_descricao = $int_var_descricao;
    }

    public function getArray() {
        $array = array();
        $array["int_int_codigo"] = $this->int_int_codigo;
        $array["int_var_descricao"] = $this->int_var_descricao;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->int_int_codigo;
        $array["Descrição"] = $this->int_var_descricao;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->int_int_codigo . ' - ' . $this->int_var_descricao : '' . $this->int_var_descricao;
    }

}
