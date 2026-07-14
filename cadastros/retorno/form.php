<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("RETORNO");
GF::import(array("retorno"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Retornos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Retornos", true);
$header->addMenu("RETORNO", "Manutenção de Retornos", "Insira, altere e exclua os retornos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$ret_cha_codigo = '';
$ret_var_descricao = '';
$ret_var_video = '';

global $_id;
$retorno = new Retorno();
$retorno->setRet_cha_codigo($_id);
$retornoDao = new RetornoDao();
$retorno = $retornoDao->selectById($retorno);
if (!is_null($retorno->getRet_cha_codigo())) {
    GSecurity::verificarPermissao("RETORNO_UPD");
    $acao = 'upd';
    $ret_cha_codigo = $retorno->getRet_cha_codigo();
    $ret_var_descricao = $retorno->getRet_var_descricao();
    $ret_var_video = $retorno->getRet_var_video();
} else {
    GSecurity::verificarPermissao("RETORNO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Retorno',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= '<div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "ret_cha_codigo", "Descrição", array("value" => $ret_cha_codigo, "class" => "form-control input __upper", "size" => "80", "maxlength" => "4", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-10 col-md-9 col-sm-8 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "ret_var_descricao", "Descrição", array("value" => $ret_var_descricao, "class" => "form-control input", "size" => "80", "maxlength" => "1000", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-xs-12 no-padding">';
$html .= $form->addTextarea("ret_var_video", $ret_var_video, "Vídeo", array("class" => "form-control textarea", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-xs-12 no-padding" id="divVideo">';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '</fieldset>';
if ($acao == 'ins')
    $html .= carregarBotoes("N");
else
    $html .= carregarBotoes("I");
$html .= $form->close();
$html .= gerarRodape(array('tipo' => 'box', 'col' => 10));
// </editor-fold>
echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('#form').attr('autocomplete', 'off');
        jQuery(":input:visible:enabled:not([readonly='readonly']):not('.nav-search-input'):first").focus();
        jQuery('.chosen-select').chosen(paramChosen);

        jQuery("#btn_insert").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
        jQuery("#ret_var_video").blur(function () {
            if (jQuery("#ret_var_video").val() != '') {
                carregarVideo(jQuery("#ret_var_video").val());
            } else {
                jQuery("#divVideo").html('');
            }
        });
        jQuery("#ret_var_video").blur();
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }

    function carregarVideo(url) {
        jQuery("#divVideo").html('<div style="padding: 56.25% 0px 0px; position: relative;"><iframe src="' + url + '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen="allowfullscreen" frameborder="0" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%;"></iframe></div>');
    }
</script>
