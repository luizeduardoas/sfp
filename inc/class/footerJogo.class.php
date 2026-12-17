<?php

class GFooterJogo extends GFooterJogoParent {

    function __construct() {
        parent::__construct();
    }

    /**
     * 
     * @param bool $isIframe
     * @param bool $loadFunction
     */
    function show($isIframe = false, $loadFunction = true) {
        $html = '';
        if (!$isIframe) {
            $html .= '</main>';
            // <editor-fold desc="rodape">
            $html .= '<footer>';
            $html .= '<div style="text-align:center;font-size:12px;color:#7a8a8f;padding:14px 8px">&copy; ' . (((int) date('Y') > (int) SYS_ANO_INICIO) ? (int) SYS_ANO_INICIO . '&ndash;' . date('Y') : (int) SYS_ANO_INICIO) . ' ' . htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8') . ' &middot; Vers&atilde;o ' . htmlspecialchars(SYS_VERSAO, ENT_QUOTES, 'UTF-8') . (SYS_VERSAO_DATA != '' ? ' &middot; ' . SYS_VERSAO_DATA : '') . '</div>';
            $html .= '</footer>';
            // </editor-fold>
        } else {
            $html .= '</div>'; //__corpoFrame
        }
        echo trim($html); 
        if ($loadFunction) {
            parent::addScript(URL_SYS_TEMA_JOGO . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA_JOGO . 'js/functions.js'));
        }
        parent::show($isIframe);
        echo '<script>jQuery(document).ready(function () { jQuery.gDisplay.loadStop("HTML"); });</script>';
    }

}

?>