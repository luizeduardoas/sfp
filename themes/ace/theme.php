<?php

class Theme {

    var $info = array();

    function __construct() {
        $this->info['tema'] = 'ace';
        $this->info['desc'] = 'Ace Master';
        $this->info['cor'] = SYS_COLOR;
        $this->info['autor'] = '';
        $this->info['arquivos-header'] = array(
            'css' => array(
                URL_SYS_TEMA_GLOBAL . 'css/style' . getMinify() . '.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style' . getMinify() . '.css'),
                URL_SYS_TEMA . 'css/style' . getMinify() . '.css?' . filemtime(ROOT_SYS_TEMA . 'css/style' . getMinify() . '.css'),
                URL_SYS_TEMA . 'css/cores' . getMinify() . '.css?' . filemtime(ROOT_SYS_TEMA . 'css/cores' . getMinify() . '.css')
            ),
            'js' => array(
                URL_SYS_TEMA_GLOBAL . 'js/functions' . getMinify() . '.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions' . getMinify() . '.js')
            ),
            'text' => array(
                //'<link rel="stylesheet" href="' . URL_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/css/bootstrap.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/chosen.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/chosen.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css?' . filemtime(ROOT_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/colorbox.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/colorbox.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/fonts.googleapis.com.css?' . filemtime(ROOT_SYS_TEMA . 'css/fonts.googleapis.com.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/jquery-ui.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/jquery-ui.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace.min.css') . '" class="ace-main-stylesheet" id="main-ace-style" />',
                '<!--[if lte IE 9]>
                    <link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace-part2.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace-part2.min.css') . '" class="ace-main-stylesheet" />
		<![endif]-->',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace-skins.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace-skins.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace-rtl.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace-rtl.min.css') . '" />',
                '<!--[if lte IE 9]>
                    <link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace-ie.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace-ie.min.css') . '" />
		<![endif]-->',
//                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/ace-extra.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/ace-extra.min.css') . '" />',
                '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/daterangepicker.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/daterangepicker.min.css') . '" />',
                '<!--[if lte IE 8]>
                    <script src="' . URL_SYS_TEMA . 'js/html5shiv.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/html5shiv.min.js') . '"></script>
                    <script src="' . URL_SYS_TEMA . 'js/respond.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/respond.min.js') . '"></script>
		<![endif]-->',
//                '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js') . '"></script>',
                '<!--[if !IE]> -->
                    <script src="' . URL_SYS_TEMA . 'js/jquery-2.1.4.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery-2.1.4.min.js') . '"></script>
		<!-- <![endif]-->',
                '<!--[if IE]>
                    <script src="' . URL_SYS_TEMA . 'js/jquery-1.11.3.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery-1.11.3.min.js') . '"></script>
                <![endif]-->',
                '<script src="' . URL_SYS_TEMA . 'js/jquery-ui.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery-ui.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/jquery.ui.touch-punch.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.ui.touch-punch.min.js') . '"></script>',
                '<script type="text/javascript">
			if(\'ontouchstart\' in document.documentElement) document.write("<script src=\'' . URL_SYS_TEMA . '/js/jquery.mobile.custom.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.mobile.custom.min.js') . '\'>"+"<"+"/script>");
		</script>',
                //'<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/js/bootstrap.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/bootstrap4/js/bootstrap.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/bootstrap.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/jquery.colorbox.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.colorbox.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/chosen.jquery.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/chosen.jquery.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/ace-elements.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/ace-elements.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/ace.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/ace.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/query-string.js?' . filemtime(ROOT_SYS_TEMA . 'js/query-string.js') . '"></script>',
                '<!-- ace settings handler -->
		<script src="' . URL_SYS_TEMA . 'js/ace-extra.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/ace-extra.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/moment.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/moment.min.js') . '"></script>',
                '<script src="' . URL_SYS_TEMA . 'js/daterangepicker.js?' . filemtime(ROOT_SYS_TEMA . 'js/daterangepicker.js') . '"></script>'
            )
        );
    }

    function getFiles($tipo = 'header') {
        return isset($this->info['arquivos-' . $tipo]) ? $this->info['arquivos-' . $tipo] : array();
    }

    static function addLib($libs) {
        $return = array();
        if (count($libs)) {
            $return['text'] = array();
            foreach ($libs as $lib) {
                switch ($lib) {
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
                    case "colorpicker":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-colorpicker.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-colorpicker.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-colorpicker.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-colorpicker.min.js') . '"></script>'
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
                    case "wysiwyg":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/jquery-ui.custom.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/jquery-ui.custom.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery-ui.custom.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery-ui.custom.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/markdown.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/markdown.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-markdown.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-markdown.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.hotkeys.index.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.hotkeys.index.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-wysiwyg.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-wysiwyg.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootbox.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootbox.js') . '"></script>'
                        ));
                    case "multiselect":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/bootstrap-multiselect.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-multiselect.min.css') . '" />',
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/select2.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/select2.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-multiselect.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-multiselect.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/select2.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/select2.min.js') . '"></script>'
                        ));
                        break;
                    case "raty":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.raty.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.raty.min.js') . '"></script>'
                        ));
                        break;
                    case "tag":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/bootstrap-tag.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/bootstrap-tag.min.js') . '"></script>'
                        ));
                        break;
                    case "tree":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/tree.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/tree.min.js') . '"></script>'
                        ));
                        break;
                    case "graficos":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.easypiechart.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.easypiechart.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.sparkline.index.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.sparkline.index.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.flot.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.flot.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.flot.pie.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.flot.pie.min.js') . '"></script>',
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.flot.resize.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.flot.resize.min.js') . '"></script>'
                        ));
                        break;
                    case "autosize":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/autosize.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/autosize.min.js') . '"></script>'
                        ));
                        break;
                    case "inputlimiter":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.inputlimiter.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.inputlimiter.min.js') . '"></script>'
                        ));
                        break;
                    case "nestable":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery.nestable.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.nestable.min.js') . '"></script>'
                        ));
                        break;
                    case "typeahead":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA . 'js/jquery-typeahead.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery-typeahead.js') . '"></script>'
                        ));
                        break;
                    case "dropzone":
                        $return['text'] = array_merge($return['text'], array(
                            '<link rel="stylesheet" href="' . URL_SYS_TEMA . 'css/dropzone.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/dropzone.min.css') . '" />',
                            '<script src="' . URL_SYS_TEMA . 'js/dropzone.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/dropzone.min.js') . '"></script>'
                        ));
                        break;
                    case "mask":
                        $return['text'] = array_merge($return['text'], array(
                            '<script src="' . URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js') . '"></script>'
                        ));
                        break;
                }
            }
        }
        return $return;
    }

}

?>