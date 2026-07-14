<?php

/**
 * função que carrega as bibliotecas
 *
 * @return array bibliotecas
 */
function getLibs() {
    return array(
        'php.js' => array('js/php.min.js?' . filemtime(ROOT_GENESIS . 'js/php.min.js')),
        'gFunctions' => array('js/gFunctions.js?' . filemtime(ROOT_GENESIS . 'js/gFunctions.js')),
        'gDisplay' => array('js/gDisplay.js?' . filemtime(ROOT_GENESIS . 'js/gDisplay.js')),
        'gAjax' => array('js/gAjax.js?' . filemtime(ROOT_GENESIS . 'js/gAjax.js')),
        'gValidate' => array('js/gValidate.js?' . filemtime(ROOT_GENESIS . 'js/gValidate.js')),
        'genesis' => array('js/gFunctions.js?' . filemtime(ROOT_GENESIS . 'js/gFunctions.js'), 'js/gDisplay.js?' . filemtime(ROOT_GENESIS . 'js/gDisplay.js'), 'js/gAjax.js?' . filemtime(ROOT_GENESIS . 'js/gAjax.js'), 'js/gValidate.js?' . filemtime(ROOT_GENESIS . 'js/gValidate.js')),
        'jalert' => array('css/jquery.alerts.min.css?' . filemtime(ROOT_GENESIS . 'css/jquery.alerts.min.css'), 'js/jquery.alerts.js?' . filemtime(ROOT_GENESIS . 'js/jquery.alerts.js')),
        //'jalert-site' => array('css/jquery.alerts-site.min.css?' . filemtime(ROOT_GENESIS . 'css/jquery.alerts-site.min.css'), 'js/jquery.alerts.js?' . filemtime(ROOT_GENESIS . 'js/jquery.alerts.js')),
        'jalert-jogo' => array('css/jquery.alerts-jogo.min.css?' . filemtime(ROOT_GENESIS . 'css/jquery.alerts-jogo.min.css'), 'js/jquery.alerts.js?' . filemtime(ROOT_GENESIS . 'js/jquery.alerts.js')),
        'croppic' => array('css/croppic.css?' . filemtime(ROOT_GENESIS . 'css/croppic.css'), 'js/croppic.min.js?' . filemtime(ROOT_GENESIS . 'js/croppic.min.js')),
        'jcrop' => array('js/jquery.Jcrop.min.js?' . filemtime(ROOT_GENESIS . 'js/jquery.Jcrop.min.js'), 'css/jquery.Jcrop.css?' . filemtime(ROOT_GENESIS . 'css/jquery.Jcrop.css')),
        'ckeditor' => array('js/ckeditor/ckeditor.js?' . filemtime(ROOT_GENESIS . 'js/ckeditor/ckeditor.js'), 'js/ckeditor/adapters/jquery.js?' . filemtime(ROOT_GENESIS . 'js/ckeditor/adapters/jquery.js')),
        'maskMoney' => array('js/jquery.maskMoney.js?' . filemtime(ROOT_GENESIS . 'js/jquery.maskMoney.js')),
        'cookie' => array('js/jquery.cookie.js?' . filemtime(ROOT_GENESIS . 'js/jquery.cookie.js')),
        'imagem' => array('imagem.class.php'),
        'pdfToImage' => array('pdfToImage/Pdf.php'),
        'jqprint' => array('js/jquery.jqprint.0.3.js?' . filemtime(ROOT_GENESIS . 'js/jquery.jqprint.0.3.js')),
        'json' => array('js/jquery.json.js?' . filemtime(ROOT_GENESIS . 'js/jquery.json.js')),
        'animate' => array('css/animate.css?' . filemtime(ROOT_GENESIS . 'css/animate.css')),
        'gfileuploader' => array('js/gFileUploader.com.js?' . filemtime(ROOT_GENESIS . 'js/gFileUploader.com.js'), 'css/gFileUploader.css?' . filemtime(ROOT_GENESIS . 'css/gFileUploader.css')),
        'colorbox' => array('js/jquery.colorbox.min.js?' . filemtime(ROOT_GENESIS . 'js/jquery.colorbox.min.js'), 'css/colorbox.css?' . filemtime(ROOT_GENESIS . 'css/colorbox.css')),
        'html2canvas' => array('js/html2canvas.min.js?' . filemtime(ROOT_GENESIS . 'js/html2canvas.min.js')),
        'jquery-ui' => array('js/jquery-ui.min.js?' . filemtime(ROOT_GENESIS . 'js/jquery-ui.min.js')),
        'touch-punch' => array('js/jquery.ui.touch-punch.min.js?' . filemtime(ROOT_GENESIS . 'js/jquery.ui.touch-punch.min.js'))
    );
}

?>