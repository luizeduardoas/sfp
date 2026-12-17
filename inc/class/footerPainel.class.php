<?php

/**
 * Rodapé da área do Operador e do Responsável (tema "simulador").
 */
class GFooterPainel {

    var $_scripts = array();
    var $_css = array();
    var $_texts = array();

    function __construct() {
        require_once(ROOT_SYS_TEMA_SIMULADOR . 'theme.php');
        $tema = new Theme();
        $arquivos = $tema->getFiles('footer');
        if (isset($arquivos["text"])) {
            foreach ($arquivos["text"] as $text) {
                $this->_texts[] = $text;
            }
        }
    }

    function addScript($script) {
        $this->_scripts[] = $script;
    }

    function addCSS($css) {
        $this->_css[] = $css;
    }

    function addText($text) {
        $this->_texts[] = $text;
    }

    /**
     * @param bool $isIframe
     */
    function show($isIframe = false) {
        $html = '';
        if (!$isIframe) {
            $html .= '</main>';
            $menu = GHeaderPainel::menu();
            $link = function ($item) {
                return '<a href="' . URL_SYS . $item[2] . '"><i class="uil ' . $item[3] . '"></i> ' . $item[1] . '</a>';
            };
            $esq = '';
            foreach ($menu["principal"] as $item) {
                $esq .= $link($item);
            }
            foreach ($menu["simuladores"] as $item) {
                $esq .= $link($item);
            }
            $dir = '';
            if (!is_null($menu["gestao"])) {
                foreach ($menu["gestao"][1] as $item) {
                    $dir .= $link($item);
                }
            }
            $dir .= $link($menu["conta"]) . $link($menu["ajuda"]);
            $ano = (int) SYS_ANO_INICIO;
            $anoAtual = (int) date('Y');
            $periodo = ($anoAtual > $ano) ? $ano . '–' . $anoAtual : (string) $ano;
            $nome = htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8');
            $versao = 'Versão <b>' . htmlspecialchars(SYS_VERSAO, ENT_QUOTES, 'UTF-8') . '</b>' . (SYS_VERSAO_DATA != '' ? ' · ' . SYS_VERSAO_DATA : '');
            $html .= '<footer class="painel-rodape">';
            $html .= '<div class="rodape-corpo">';
            $html .= '   <div class="rodape-marca"><a href="' . URL_SYS . 'painel/"><img src="' . LOGO_HORIZONTAL . '" alt="' . $nome . '"></a></div>';
            $html .= '   <div class="rodape-colunas"><nav class="rodape-links">' . $esq . '</nav><nav class="rodape-links">' . $dir . '</nav></div>';
            $html .= '</div>';
            $html .= '<div class="rodape-base"><span>© ' . $periodo . ' <b>' . $nome . '</b>. Todos os direitos reservados.</span><span>' . $versao . '</span></div>';
            $html .= '</footer>';
        }
        $html .= '</div>'; // .painel
        foreach ($this->_texts as $text) {
            $html .= $text;
        }
        foreach ($this->_css as $style) {
            $html .= '<link href="' . $style . '" rel="stylesheet" type="text/css" />';
        }
        foreach ($this->_scripts as $js) {
            $html .= '<script src="' . $js . '" type="text/javascript" charset="utf-8"></script>';
        }
        $html .= '<script>jQuery(document).ready(function () { jQuery.gDisplay.loadStop("HTML"); });</script>';
        $html .= '</body></html>';
        echo $html;
    }

}

?>
