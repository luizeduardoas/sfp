<?php

class EmailForm {

    private $ema_int_codigo;
    private $ema_dti_envio;
    private $ema_dti_envio_format;
    private $ema_var_nome;
    private $ema_var_remetente;
    private $ema_var_assunto;
    private $ema_var_contatos;
    private $ema_txt_mensagem;
    private $ema_cha_status;
    private $ema_cha_status_format;

    public function getEma_int_codigo() {
        return $this->ema_int_codigo;
    }

    public function setEma_int_codigo($ema_int_codigo) {
        $this->ema_int_codigo = $ema_int_codigo;
    }

    public function getEma_dti_envio() {
        return $this->ema_dti_envio;
    }

    public function setEma_dti_envio($ema_dti_envio) {
        $this->ema_dti_envio = $ema_dti_envio;
    }

    public function getEma_dti_envio_format() {
        return $this->ema_dti_envio_format;
    }

    public function setEma_dti_envio_format($ema_dti_envio_format) {
        $this->ema_dti_envio_format = $ema_dti_envio_format;
    }

    public function getEma_var_nome() {
        return $this->ema_var_nome;
    }

    public function setEma_var_nome($ema_var_nome) {
        $this->ema_var_nome = $ema_var_nome;
    }

    public function getEma_var_remetente() {
        return $this->ema_var_remetente;
    }

    public function setEma_var_remetente($ema_var_remetente) {
        $this->ema_var_remetente = $ema_var_remetente;
    }

    public function getEma_var_assunto() {
        return $this->ema_var_assunto;
    }

    public function setEma_var_assunto($ema_var_assunto) {
        $this->ema_var_assunto = $ema_var_assunto;
    }

    public function getEma_var_contatos() {
        return $this->ema_var_contatos;
    }

    public function setEma_var_contatos($ema_var_contatos) {
        $this->ema_var_contatos = $ema_var_contatos;
    }

    public function getEma_txt_mensagem() {
        return $this->ema_txt_mensagem;
    }

    public function setEma_txt_mensagem($ema_txt_mensagem) {
        $this->ema_txt_mensagem = $ema_txt_mensagem;
    }

    public function getEma_cha_status() {
        return $this->ema_cha_status;
    }

    public function setEma_cha_status($ema_cha_status) {
        $this->ema_cha_status = $ema_cha_status;
    }

    public function getEma_cha_status_format() {
        return $this->ema_cha_status_format;
    }

    public function setEma_cha_status_format($ema_cha_status_format) {
        $this->ema_cha_status_format = $ema_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["ema_int_codigo"] = $this->ema_int_codigo;
        $array["ema_dti_envio"] = $this->ema_dti_envio;
        $array["ema_dti_envio_format"] = $this->ema_dti_envio_format;
        $array["ema_var_nome"] = $this->ema_var_nome;
        $array["ema_var_remetente"] = $this->ema_var_remetente;
        $array["ema_var_assunto"] = $this->ema_var_assunto;
        $array["ema_var_contatos"] = $this->ema_var_contatos;
        $array["ema_txt_mensagem"] = $this->ema_txt_mensagem;
        $array["ema_cha_status"] = $this->ema_cha_status;
        $array["ema_cha_status_format"] = $this->ema_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->ema_int_codigo;
        $array["Data de Envio"] = $this->ema_dti_envio;
        $array["Data de Envio"] = $this->ema_dti_envio_format;
        $array["Nome"] = $this->ema_var_nome;
        $array["Email"] = $this->ema_var_remetente;
        $array["Assunto"] = $this->ema_var_assunto;
        $array["Contatos"] = $this->ema_var_contatos;
        $array["Mensagem"] = $this->ema_txt_mensagem;
        $array["Status"] = $this->ema_cha_status;
        $array["Status"] = $this->ema_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->ema_int_codigo . ' - ' . $this->ema_var_nome : '' . $this->ema_var_nome;
    }

}
