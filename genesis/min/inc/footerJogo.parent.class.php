<?php

/**
 * Classe para exibição do rodapé da página
 * 
 */
class GFooterJogoParent {

    var $_scripts;
    var $_css = array();
    var $_texts = array();

    function __construct() {
        require_once (ROOT_SYS_TEMA_JOGO . 'theme.php');
        $theme = new Theme();
        $this->addTheme($theme->getFiles('footer'));
    }

    /**
     * Adiciona os arquivos do tema
     *
     * @param array $arquivos
     */
    function addTheme($arquivos) {
        if (is_array($arquivos)) {
            foreach ($arquivos as $tipo => $arquivo) {
                switch ($tipo) {
                    case "css":
                        foreach ($arquivo as $arq) {
                            $this->addCSS(URL_SYS_TEMA_JOGO . $arq);
                        }
                        break;
                    case "js":
                        foreach ($arquivo as $arq) {
                            $this->addScript(URL_SYS_TEMA_JOGO . $arq);
                        }
                        break;
                    case "text":
                        foreach ($arquivo as $arq) {
                            $this->addText($arq);
                        }
                        break;
                    case "php":
                        foreach ($arquivo as $arq) {
                            require_once(ROOT_SYS_TEMA_JOGO . $arq);
                        }
                        break;
                }
            }
        }
    }

    /**
     * Adicionar um script no array de scripts js
     *
     * @param String $script
     */
    function addScript($script) {
        $this->_scripts[] = $script;
    }

    /**
     * Adicionarc style no array de css
     *
     * @param String $scripts
     */
    function addCSS($css) {
        $this->_css[] = $css;
    }

    /**
     * Adicionar um script no array de scripts js
     *
     * @param String $script
     */
    function addText($text) {
        $this->_texts[] = $text;
    }

    function show($isIframe = false) {
        // gerar scripts montados
        $echo = '';

        // gerar texts montados
        if ($this->_texts != "") {
            foreach ($this->_texts as $text) {
                $echo .= $text;
            }
        }

        // gerar css montado
        if ($this->_css != "") {
            foreach ($this->_css as $style) {
                $echo .= '<link href="' . $style . '" rel="stylesheet" type="text/css" />';
            }
        }

        if ($this->_scripts != "") {
            foreach ($this->_scripts as $js) {
                $echo .= '<script src="' . $js . '" type="text/javascript" charset="utf-8"></script>';
            }
        }
        $echo .= '</body>';
        $echo .= '</html>';
        echo $echo;
    }

    public function setScripts($_scripts) {
        $this->_scripts = $_scripts;
    }

    public function getScripts() {
        return $this->_scripts;
    }

}

?>