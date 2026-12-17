<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICO");
GF::import(array("medico", "estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Médicos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Médicos", true);
$header->addMenu("MEDICO", "Manutenção de Médicos", "Insira, altere e exclua os médicos do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$med_int_codigo = '';
$med_var_nome = '';
$med_var_crm = '';
$med_cha_uf = '';
$med_cha_status = 'A';

global $_id;
$medico = new Medico();
$medico->setMed_int_codigo($_id);
$medicoDao = new MedicoDao();
$medico = $medicoDao->selectById($medico);
if (!is_null($medico->getMed_var_nome())) {
    GSecurity::verificarPermissao("MEDICO_UPD");
    $acao = 'upd';
    $med_int_codigo = $medico->getMed_int_codigo();
    $med_var_nome = $medico->getMed_var_nome();
    $med_var_crm = $medico->getMed_var_crm();
    $med_cha_uf = $medico->getMed_cha_uf();
    $med_cha_status = $medico->getMed_cha_status();
} else {
    GSecurity::verificarPermissao("MEDICO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Medico',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $med_int_codigo));
$html .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "med_var_nome", "Nome", array("value" => $med_var_nome, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "med_var_crm", "CRM (número)", array("value" => $med_var_crm, "class" => "form-control input", "size" => "10", "maxlength" => "10", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$optUf = '<option value=""></option>';
foreach ((new EstadoDao())->select("WHERE est_cha_status = 'A' ORDER BY est_cha_sigla") as $est) {
    $optUf .= '<option value="' . $est->getEst_cha_sigla() . '"' . (($med_cha_uf == $est->getEst_cha_sigla()) ? ' selected' : '') . '>' . $est->getEst_cha_sigla() . '</option>';
}
$html .= '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 no-padding-left">';
$html .= '<label for="med_cha_uf" class="required">UF do CRM</label><select id="med_cha_uf" name="med_cha_uf" class="form-control" validate="required">' . $optUf . '</select>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-3 no-padding-left">';
$html .= $form->addSwitch("med_cha_status", "Status", (($med_cha_status == 'A') ? array("checked" => "checked") : false));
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
        jQuery("#med_var_crm").mask("9999999999");

        jQuery("#btn_insert").click(function () {
            jQuery("#med_cha_status").val(jQuery("#med_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/medico/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#med_cha_status").val(jQuery("#med_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/medico/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/medico/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
