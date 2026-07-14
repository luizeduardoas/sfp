<?php

class MedicamentoSimulacao {
    /* @var $medicamento Medicamento */

    private $medicamento;
    /* @var $simulacao Simulacao */
    private $simulacao;
    private $ms_int_quantidade;
    private $ms_int_posologia;
    private $ms_dec_valor_referencia;
    private $ms_dec_valor_referencia_format;
    private $ms_dec_valor_venda;
    private $ms_dec_valor_venda_format;
    private $ms_dec_taxa;
    private $ms_dec_taxa_format;
    private $ms_dec_valor_maximo;
    private $ms_dec_valor_maximo_format;
    private $ms_cha_status;
    private $ms_cha_status_format;
    private $ms_dec_valor_ms;
    private $ms_dec_valor_ms_format;
    private $ms_dec_valor_cliente;
    private $ms_dec_valor_cliente_format;
    private $ms_var_autorizacao;
    /* @var $retorno Retorno */
    private $retorno;

    /** @return Medicamento */
    public function getMedicamento() {
        return $this->medicamento;
    }

    /** @param Medicamento $medicamento */
    public function setMedicamento($medicamento) {
        $this->medicamento = $medicamento;
    }

    /** @return Simulacao */
    public function getSimulacao() {
        return $this->simulacao;
    }

    /** @param Simulacao $simulacao */
    public function setSimulacao($simulacao) {
        $this->simulacao = $simulacao;
    }

    public function getMs_int_quantidade() {
        return $this->ms_int_quantidade;
    }

    public function setMs_int_quantidade($ms_int_quantidade) {
        $this->ms_int_quantidade = $ms_int_quantidade;
    }

    public function getMs_int_posologia() {
        return $this->ms_int_posologia;
    }

    public function setMs_int_posologia($ms_int_posologia) {
        $this->ms_int_posologia = $ms_int_posologia;
    }

    public function getMs_dec_valor_referencia() {
        return $this->ms_dec_valor_referencia;
    }

    public function setMs_dec_valor_referencia($ms_dec_valor_referencia) {
        $this->ms_dec_valor_referencia = $ms_dec_valor_referencia;
    }

    public function getMs_dec_valor_referencia_format() {
        return $this->ms_dec_valor_referencia_format;
    }

    public function setMs_dec_valor_referencia_format($ms_dec_valor_referencia_format) {
        $this->ms_dec_valor_referencia_format = $ms_dec_valor_referencia_format;
    }

    public function getMs_dec_valor_venda() {
        return $this->ms_dec_valor_venda;
    }

    public function setMs_dec_valor_venda($ms_dec_valor_venda) {
        $this->ms_dec_valor_venda = $ms_dec_valor_venda;
    }

    public function getMs_dec_valor_venda_format() {
        return $this->ms_dec_valor_venda_format;
    }

    public function setMs_dec_valor_venda_format($ms_dec_valor_venda_format) {
        $this->ms_dec_valor_venda_format = $ms_dec_valor_venda_format;
    }

    public function getMs_dec_taxa() {
        return $this->ms_dec_taxa;
    }

    public function setMs_dec_taxa($ms_dec_taxa) {
        $this->ms_dec_taxa = $ms_dec_taxa;
    }

    public function getMs_dec_taxa_format() {
        return $this->ms_dec_taxa_format;
    }

    public function setMs_dec_taxa_format($ms_dec_taxa_format) {
        $this->ms_dec_taxa_format = $ms_dec_taxa_format;
    }

    public function getMs_dec_valor_maximo() {
        return $this->ms_dec_valor_maximo;
    }

    public function setMs_dec_valor_maximo($ms_dec_valor_maximo) {
        $this->ms_dec_valor_maximo = $ms_dec_valor_maximo;
    }

    public function getMs_dec_valor_maximo_format() {
        return $this->ms_dec_valor_maximo_format;
    }

    public function setMs_dec_valor_maximo_format($ms_dec_valor_maximo_format) {
        $this->ms_dec_valor_maximo_format = $ms_dec_valor_maximo_format;
    }

    public function getMs_cha_status() {
        return $this->ms_cha_status;
    }

    public function setMs_cha_status($ms_cha_status) {
        $this->ms_cha_status = $ms_cha_status;
    }

    public function getMs_cha_status_format() {
        return $this->ms_cha_status_format;
    }

    public function setMs_cha_status_format($ms_cha_status_format) {
        $this->ms_cha_status_format = $ms_cha_status_format;
    }

    public function getMs_dec_valor_ms() {
        return $this->ms_dec_valor_ms;
    }

    public function setMs_dec_valor_ms($ms_dec_valor_ms) {
        $this->ms_dec_valor_ms = $ms_dec_valor_ms;
    }

    public function getMs_dec_valor_ms_format() {
        return $this->ms_dec_valor_ms_format;
    }

    public function setMs_dec_valor_ms_format($ms_dec_valor_ms_format) {
        $this->ms_dec_valor_ms_format = $ms_dec_valor_ms_format;
    }

    public function getMs_dec_valor_cliente() {
        return $this->ms_dec_valor_cliente;
    }

    public function setMs_dec_valor_cliente($ms_dec_valor_cliente) {
        $this->ms_dec_valor_cliente = $ms_dec_valor_cliente;
    }

    public function getMs_dec_valor_cliente_format() {
        return $this->ms_dec_valor_cliente_format;
    }

    public function setMs_dec_valor_cliente_format($ms_dec_valor_cliente_format) {
        $this->ms_dec_valor_cliente_format = $ms_dec_valor_cliente_format;
    }

    public function getMs_var_autorizacao() {
        return $this->ms_var_autorizacao;
    }

    public function setMs_var_autorizacao($ms_var_autorizacao) {
        $this->ms_var_autorizacao = $ms_var_autorizacao;
    }

    /** @return Retorno */
    public function getRetorno() {
        return $this->retorno;
    }

    /** @param Retorno $retorno */
    public function setRetorno($retorno) {
        $this->retorno = $retorno;
    }

    public function getArray() {
        $array = array();
        $array["med_int_codigo"] = $this->medicamento->getMed_int_codigo();
        $array["Medicamento"] = $this->medicamento->getDescricao();
        $array["sim_int_codigo"] = $this->simulacao->getSim_int_codigo();
        $array["Simulação"] = $this->simulacao->getDescricao();
        $array["ms_int_quantidade"] = $this->ms_int_quantidade;
        $array["ms_int_posologia"] = $this->ms_int_posologia;
        $array["ms_dec_valor_referencia"] = $this->ms_dec_valor_referencia;
        $array["ms_dec_valor_referencia_format"] = $this->ms_dec_valor_referencia_format;
        $array["ms_dec_valor_venda"] = $this->ms_dec_valor_venda;
        $array["ms_dec_valor_venda_format"] = $this->ms_dec_valor_venda_format;
        $array["ms_dec_taxa"] = $this->ms_dec_taxa;
        $array["ms_dec_taxa_format"] = $this->ms_dec_taxa_format;
        $array["ms_dec_valor_maximo"] = $this->ms_dec_valor_maximo;
        $array["ms_dec_valor_maximo_format"] = $this->ms_dec_valor_maximo_format;
        $array["ms_cha_status"] = $this->ms_cha_status;
        $array["ms_cha_status_format"] = $this->ms_cha_status_format;
        $array["ms_dec_valor_ms"] = $this->ms_dec_valor_ms;
        $array["ms_dec_valor_ms_format"] = $this->ms_dec_valor_ms_format;
        $array["ms_dec_valor_cliente"] = $this->ms_dec_valor_cliente;
        $array["ms_dec_valor_cliente_format"] = $this->ms_dec_valor_cliente_format;
        $array["ms_var_autorizacao"] = $this->ms_var_autorizacao;
        $array["ret_cha_codigo"] = $this->retorno->getRet_cha_codigo();
        $array["Retorno"] = $this->retorno->getDescricao();

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Medicamento"] = $this->medicamento->getDescricao();
        $array["Simulação"] = $this->simulacao->getDescricao();
        $array["Quantidade"] = $this->ms_int_quantidade;
        $array["Posologia"] = $this->ms_int_posologia;
        $array["Valor Referência"] = $this->ms_dec_valor_referencia;
        $array["Valor Referência"] = $this->ms_dec_valor_referencia_format;
        $array["Valor de Venda"] = $this->ms_dec_valor_venda;
        $array["Valor de Venda"] = $this->ms_dec_valor_venda_format;
        $array["Taxa"] = $this->ms_dec_taxa;
        $array["Taxa"] = $this->ms_dec_taxa_format;
        $array["Valor Máximo"] = $this->ms_dec_valor_maximo;
        $array["Valor Máximo"] = $this->ms_dec_valor_maximo_format;
        $array["Status"] = $this->ms_cha_status;
        $array["Status"] = $this->ms_cha_status_format;
        $array["Valor MS"] = $this->ms_dec_valor_ms;
        $array["Valor MS"] = $this->ms_dec_valor_ms_format;
        $array["Valor Cliente"] = $this->ms_dec_valor_cliente;
        $array["Valor Cliente"] = $this->ms_dec_valor_cliente_format;
        $array["Autorização"] = $this->ms_var_autorizacao;
        $array["Retorno"] = $this->retorno->getDescricao();

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->med_int_codigos . ' - ' . $this->sim_int_codigo : '' . $this->ms_cha_status;
    }

}
