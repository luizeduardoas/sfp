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