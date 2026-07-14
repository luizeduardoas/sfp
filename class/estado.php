<?php

class Estado {

    private $est_cha_sigla;
    private $est_var_descricao;
    private $est_cha_status;
    private $est_cha_status_format;

    public function getEst_cha_sigla() {
        return $this->est_cha_sigla;
    }

    public function setEst_cha_sigla($est_cha_sigla) {
        $this->est_cha_sigla = $est_cha_sigla;
    }

    public function getEst_var_descricao() {
        return $this->est_var_descricao;
    }

    public function setEst_var_descricao($est_var_descricao) {
        $this->est_var_descricao = $est_var_descricao;
    }

    public function getEst_cha_status() {
        return $this->est_cha_status;
    }

    public function setEst_cha_status($est_cha_status) {
        $this->est_cha_status = $est_cha_status;
    }

    public function getEst_cha_status_format() {
        return $this->est_cha_status_format;
    }

    public function setEst_cha_status_format($est_cha_status_format) {
        $this->est_cha_status_format = $est_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["est_cha_sigla"] = $this->est_cha_sigla;
        $array["est_var_descricao"] = $this->est_var_descricao;
        $array["est_cha_status"] = $this->est_cha_status;
        $array["est_cha_status_format"] = $this->est_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Sigla"] = $this->est_cha_sigla;
        $array["Descrição"] = $this->est_var_descricao;
        $array["Status"] = $this->est_cha_status;
        $array["Status"] = $this->est_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->est_cha_sigla . ' - ' . $this->est_var_descricao : '' . $this->est_var_descricao;
    }

}
