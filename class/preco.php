<?php

class Preco {

    private $pre_int_codigo;
    /* @var $principio Principio */
    private $principio;
    /* @var $estado Estado */
    private $estado;
    private $pre_dec_valor_referencia;
    private $pre_dec_valor_referencia_format;
    private $pre_dec_taxa;
    private $pre_dec_taxa_format;

    public function getPre_int_codigo() {
        return $this->pre_int_codigo;
    }

    public function setPre_int_codigo($pre_int_codigo) {
        $this->pre_int_codigo = $pre_int_codigo;
    }

    /** @return Principio */
    public function getPrincipio() {
        return $this->principio;
    }

    /** @param Principio $principio */
    public function setPrincipio($principio) {
        $this->principio = $principio;
    }

    /** @return Estado */
    public function getEstado() {
        return $this->estado;
    }

    /** @param Estado $estado */
    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function getPre_dec_valor_referencia() {
        return $this->pre_dec_valor_referencia;
    }

    public function setPre_dec_valor_referencia($pre_dec_valor_referencia) {
        $this->pre_dec_valor_referencia = $pre_dec_valor_referencia;
    }

    public function getPre_dec_valor_referencia_format() {
        return $this->pre_dec_valor_referencia_format;
    }

    public function setPre_dec_valor_referencia_format($pre_dec_valor_referencia_format) {
        $this->pre_dec_valor_referencia_format = $pre_dec_valor_referencia_format;
    }

    public function getPre_dec_taxa() {
        return $this->pre_dec_taxa;
    }

    public function setPre_dec_taxa($pre_dec_taxa) {
        $this->pre_dec_taxa = $pre_dec_taxa;
    }

    public function getPre_dec_taxa_format() {
        return $this->pre_dec_taxa_format;
    }

    public function setPre_dec_taxa_format($pre_dec_taxa_format) {
        $this->pre_dec_taxa_format = $pre_dec_taxa_format;
    }

    public function getArray() {
        $array = array();
        $array["pre_int_codigo"] = $this->pre_int_codigo;
        $array["pri_int_codigo"] = $this->principio->getPri_int_codigo();
        $array["Principio"] = $this->principio->getDescricao();
        $array["est_cha_sigla"] = $this->estado->getEst_cha_sigla();
        $array["Estado"] = $this->estado->getDescricao();
        $array["pre_dec_valor_referencia"] = $this->pre_dec_valor_referencia;
        $array["pre_dec_valor_referencia_format"] = $this->pre_dec_valor_referencia_format;
        $array["pre_dec_taxa"] = $this->pre_dec_taxa;
        $array["pre_dec_taxa_format"] = $this->pre_dec_taxa_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->pre_int_codigo;
        $array["Principio"] = $this->principio->getDescricao();
        $array["Estado"] = $this->estado->getDescricao();
        $array["Valor de Referência"] = $this->pre_dec_valor_referencia_format;
        $array["Taxa"] = $this->pre_dec_taxa_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->pre_int_codigo . ' - ' . $this->est_cha_sigla : '' . $this->est_cha_sigla;
    }

}
