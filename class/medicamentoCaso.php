<?php

class MedicamentoCaso {
    /* @var $medicamento Medicamento */

    private $medicamento;
    /* @var $caso Caso */
    private $caso;
    private $mc_int_quantidade;
    private $mc_var_posologia;
    private $mc_dec_preco;
    private $mc_dec_preco_format;

    /** @return Medicamento */
    public function getMedicamento() {
        return $this->medicamento;
    }

    /** @param Medicamento $medicamento */
    public function setMedicamento($medicamento) {
        $this->medicamento = $medicamento;
    }

    /** @return Caso */
    public function getCaso() {
        return $this->caso;
    }

    /** @param Caso $caso */
    public function setCaso($caso) {
        $this->caso = $caso;
    }

    public function getMc_int_quantidade() {
        return $this->mc_int_quantidade;
    }

    public function setMc_int_quantidade($mc_int_quantidade) {
        $this->mc_int_quantidade = $mc_int_quantidade;
    }

    public function getMc_var_posologia() {
        return $this->mc_var_posologia;
    }

    public function setMc_var_posologia($mc_var_posologia) {
        $this->mc_var_posologia = $mc_var_posologia;
    }

    public function getMc_dec_preco() {
        return $this->mc_dec_preco;
    }

    public function setMc_dec_preco($mc_dec_preco) {
        $this->mc_dec_preco = $mc_dec_preco;
    }

    public function getMc_dec_preco_format() {
        return $this->mc_dec_preco_format;
    }

    public function setMc_dec_preco_format($mc_dec_preco_format) {
        $this->mc_dec_preco_format = $mc_dec_preco_format;
    }

    public function getArray() {
        $array = array();
        $array["med_int_codigo"] = $this->medicamento->getMed_int_codigo();
        $array["Medicamento"] = $this->medicamento->getDescricao();
        $array["cas_int_codigo"] = $this->caso->getCas_int_codigo();
        $array["Caso"] = $this->caso->getDescricao();
        $array["mc_int_quantidade"] = $this->mc_int_quantidade;
        $array["mc_var_posologia"] = $this->mc_var_posologia;
        $array["mc_dec_preco"] = $this->mc_dec_preco;
        $array["mc_dec_preco_format"] = $this->mc_dec_preco_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Medicamento"] = $this->medicamento->getDescricao();
        $array["Caso"] = $this->caso->getDescricao();
        $array["Quantidade"] = $this->mc_int_quantidade;
        $array["Posologia"] = $this->mc_var_posologia;
        $array["Preço"] = $this->mc_dec_preco;
        $array["Preço"] = $this->mc_dec_preco_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->med_int_codigocas_int_codigo . ' - ' . $this->mc_var_posologia : '' . $this->mc_var_posologia;
    }

}
