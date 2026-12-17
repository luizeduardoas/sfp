<?php

class Theme {

    var $info = array();

    function __construct() {
        $this->info['tema'] = 'simulador';
        $this->info['desc'] = 'Simulador (Operador e Responsável)';
        $this->info['cor'] = SYS_COLOR;
        $this->info['autor'] = 'GN3 Solutions';
        $this->info['arquivos-header'] = array(
            'css' => array(
                URL_SYS_TEMA_GLOBAL . 'css/style' . getMinify() . '.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style' . getMinify() . '.css'),
                URL_SYS_TEMA_SIMULADOR . 'css/painel.css?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'css/painel.css')
            ),
            'js' => array(
                URL_SYS_TEMA_GLOBAL . 'js/functions' . getMinify() . '.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions' . getMinify() . '.js'),
                URL_SYS_TEMA_SIMULADOR . 'js/painel.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/painel.js')
            ),
            'text' => array(
                '<link rel="preconnect" href="https://fonts.googleapis.com" />',
                '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/css/bootstrap.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/confirm/css/jquery-confirm.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/confirm/css/jquery-confirm.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/toast/jquery.toast.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/toast/jquery.toast.min.css') . '" />',
                '<link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/font-awesome/font-awesome.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/font-awesome/font-awesome.css') . '" />',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery/jquery-3.6.0.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery/jquery-3.6.0.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/popperjs/popper.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/popperjs/popper.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/js/bootstrap.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/js/bootstrap.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/wow/wow.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/wow/wow.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jqueryMask/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jqueryMask/jquery.mask.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/validation/jquery.validate.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/validation/jquery.validate.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/validation/additional-methods.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/validation/additional-methods.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/validation/jquery.form.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/validation/jquery.form.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/confirm/js/jquery-confirm.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/confirm/js/jquery-confirm.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/nicescroll/jquery.nicescroll.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/nicescroll/jquery.nicescroll.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/clipboard/clipboard.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/clipboard/clipboard.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/toast/jquery.toast.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/toast/jquery.toast.min.js') . '"></script>'
            )
        );
        $this->info['arquivos-footer'] = array(
            'text' => array(
                '<script src="' . URL_SYS_TEMA_SIMULADOR . 'js/footer.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/footer.js') . '"></script>'
            )
        );
    }

    function getFiles($tipo = 'header') {
        return $this->info['arquivos-' . $tipo];
    }

    static function addLib($libs) {
        $return = array();
        if (count($libs)) {
            $return['text'] = array();
            foreach ($libs as $lib) {
                switch ($lib) {
                    case "formulario":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css') . '" />'
                        ));
                        break;
                    case "datepicker":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-datepicker3.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-datepicker3.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-timepicker.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-timepicker.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/daterangepicker.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/daterangepicker.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-datetimepicker.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-datetimepicker.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-datepicker.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-datepicker.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-timepicker.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-timepicker.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/moment.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/moment.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/daterangepicker.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/daterangepicker.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-datetimepicker.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-datetimepicker.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-datepicker.pt-br.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-datepicker.pt-br.min.js') . '"></script>'
                        ));
                        break;
                    case "countdown":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/countdown/css/jquery.countdown.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/countdown/css/jquery.countdown.css') . '" />',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.plugin.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.plugin.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.countdown.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.countdown.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.countdown-pt-BR.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/countdown/js/jquery.countdown-pt-BR.js') . '"></script>'));
                        break;
                    case "jquery-ui":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/css/jquery-ui.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/css/jquery-ui.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/css/theme.jquery-ui.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/css/theme.jquery-ui.css') . '" />',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery-ui.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery-ui.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery-migrate-3.0.0.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery-migrate-3.0.0.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery.ui.touch-punch.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery-ui/js/jquery.ui.touch-punch.min.js') . '"></script>'
                        ));
                        break;
                    case "mask":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js') . '"></script>'
                        ));
                        break;
                    case "lightGallery":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/css/lightgallery.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/css/lightgallery.css') . '" />',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/js/lightgallery.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/js/lightgallery.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/js/jquery.mousewheel.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/js/jquery.mousewheel.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-autoplay.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-autoplay.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-hash.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-hash.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-zoom.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-zoom.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-thumbnail.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/lightGallery/modules/lg-thumbnail.min.js') . '"></script>',
                        ));
                        break;
                    case "multiselect":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-multiselect.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-multiselect.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/select2.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/select2.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-multiselect.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-multiselect.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/select2.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/select2.min.js') . '"></script>'
                        ));
                        break;
                    case "tree":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/tree.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/tree.min.js') . '"></script>'
                        ));
                        break;
                    case "inputlimiter":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.inputlimiter.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.inputlimiter.min.js') . '"></script>'
                        ));
                        break;
                    case "countTo":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/countTo/jquery.countTo.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/countTo/jquery.countTo.js') . '"></script>'
                        ));
                        break;
                    case "editable":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/jquery.gritter.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/jquery.gritter.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-editable.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-editable.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-editable.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-editable.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/ace-editable.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/ace-editable.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.gritter.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.gritter.min.js') . '"></script>'
                        ));
                        break;
                    case "colorbox":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/colorbox/colorbox.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/colorbox/colorbox.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/colorbox/jquery.colorbox.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/colorbox/jquery.colorbox.min.js') . '"></script>'
                        ));
                        break;
                    case "printThis":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/printThis/printThis.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/printThis/printThis.js') . '"></script>'
                        ));
                        break;
                }
            }
        }
        return $return;
    }

}

?>