<?php

class GFooter extends GFooterParent {

    function __construct() {
        parent::__construct();
    }

    /**
     * 
     * @param bool $isIframe
     * @param string $fundoEscuro
     * @param bool $loadFunction
     */
    function show($isIframe = false, $fundoEscuro = false, $loadFunction = true) {
        $html = '';
        if (!$isIframe) {
            $html .= '              </div><!-- /.row -->';
            $html .= '          </div><!-- /.page-content -->';
            $html .= '      </div>';
            $html .= '  </div><!-- /.main-content -->';
            $html .= '</div><!-- /.main-container -->';
            $html .= '<div class="footer">';
            $html .= '  <div class="footer-inner">';
            $html .= '      <div class="footer-content" ' . (($fundoEscuro) ? 'style="color: #fff;"' : '') . '>';
            $html .= '          <span class="bigger-120">';
            $html .= '              &copy; ' . (((int) date('Y') > (int) SYS_ANO_INICIO) ? (int) SYS_ANO_INICIO . '&ndash;' . date('Y') : (int) SYS_ANO_INICIO) . ' ' . SYS_NOME . ' - todos os direitos reservados';
            $html .= '              &nbsp; <small>v' . SYS_VERSAO . (SYS_VERSAO_DATA != '' ? ' &middot; ' . SYS_VERSAO_DATA : '') . '</small>';
            $html .= '          </span>';
            $html .= '          &nbsp; &nbsp;';
            $html .= '          <span class="action-buttons">';
//            $urlTwitter = SYS_TWITTER;
//            if ($urlTwitter != '') {
//                $html .= '<a href="' . $urlTwitter . '" target="_blank"><i class="ace-icon fa fa-twitter light-blue bigger-150"></i></a>';
//            }
            $urlFacebook = SYS_FACEBOOK;
            if ($urlFacebook != '') {
                $html .= '<a href="' . $urlFacebook . '" target="_blank"><i class="ace-icon fa fa-facebook text-primary bigger-150"></i></a>';
            }
            $urlInstagram = SYS_INSTAGRAM;
            if ($urlInstagram != '') {
                $html .= '<a href="' . $urlInstagram . '" target="_blank"><i class="ace-icon fa fa-instagram text-primary bigger-150"></i></a>';
            }
            $html .= '          </span>';
            $html .= '          <span class="pull-right">';
            $html .= '              Desenvolvido por <a href="http://gn3solutions.com/" target="_blank" class="green bolder">Gn3 Solutions</a>';
            $html .= '          </span>';
            $html .= '      </div>';
            $html .= '  </div>';
            $html .= '</div>';
            $html .= '<a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse"><i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i></a>';
        } else {
            $html .= '</div>'; //__corpoFrame
        }
        echo trim($html);
        if ($loadFunction) {
            parent::addScript(URL_SYS_TEMA . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA . 'js/functions.js'));
        }
        parent::show($isIframe);
        echo '<script>jQuery(document).ready(function () { jQuery.gDisplay.loadStop("HTML"); });</script>';
    }

}

?>