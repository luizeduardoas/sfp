<?php

class Faq {

    private $faq_int_codigo;
    private $faq_var_pergunta;
    private $faq_txt_resposta;
    private $faq_int_ordem;
    private $faq_cha_status;
    private $faq_cha_status_format;

    public function getFaq_int_codigo() {
        return $this->faq_int_codigo;
    }

    public function setFaq_int_codigo($faq_int_codigo) {
        $this->faq_int_codigo = $faq_int_codigo;
    }

    public function getFaq_var_pergunta() {
        return $this->faq_var_pergunta;
    }

    public function setFaq_var_pergunta($faq_var_pergunta) {
        $this->faq_var_pergunta = $faq_var_pergunta;
    }

    public function getFaq_txt_resposta() {
        return $this->faq_txt_resposta;
    }

    public function setFaq_txt_resposta($faq_txt_resposta) {
        $this->faq_txt_resposta = $faq_txt_resposta;
    }

    public function getFaq_int_ordem() {
        return $this->faq_int_ordem;
    }

    public function setFaq_int_ordem($faq_int_ordem) {
        $this->faq_int_ordem = $faq_int_ordem;
    }

    public function getFaq_cha_status() {
        return $this->faq_cha_status;
    }

    public function setFaq_cha_status($faq_cha_status) {
        $this->faq_cha_status = $faq_cha_status;
    }

    public function getFaq_cha_status_format() {
        return $this->faq_cha_status_format;
    }

    public function setFaq_cha_status_format($faq_cha_status_format) {
        $this->faq_cha_status_format = $faq_cha_status_format;
    }

    public function getArray() {
        $array = array();
        $array["faq_int_codigo"] = $this->faq_int_codigo;
        $array["faq_var_pergunta"] = $this->faq_var_pergunta;
        $array["faq_txt_resposta"] = $this->faq_txt_resposta;
        $array["faq_int_ordem"] = $this->faq_int_ordem;
        $array["faq_cha_status"] = $this->faq_cha_status;
        $array["faq_cha_status_format"] = $this->faq_cha_status_format;

        return $array;
    }

    public function getExport() {
        $array = array();
        $array["Código"] = $this->faq_int_codigo;
        $array["Pergunta"] = $this->faq_var_pergunta;
        $array["Resposta"] = $this->faq_txt_resposta;
        $array["Ordem"] = $this->faq_int_ordem;
        $array["Status"] = $this->faq_cha_status;
        $array["Status"] = $this->faq_cha_status_format;

        return $array;
    }

    public function getDescricao($codigo = false) {
        return ($codigo) ? $this->faq_int_codigo . ' - ' . $this->faq_var_pergunta : '' . $this->faq_var_pergunta;
    }

}
