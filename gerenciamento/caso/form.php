<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CASO");
GF::import(array("caso", "paciente", "medico"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Casos", true);
$header->addMenu("CASO", "Manutenção de Casos", "Insira, altere e exclua os casos do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$acao = 'ins';
$cas_int_codigo = '';
$pac_int_codigo = '';
$pac_var_cpf = '';
$pac_var_nome = '';
$med_int_codigo = '';
$med_var_crm = '';
$med_var_nome = '';
$cas_var_titulo = '';
$cas_cha_status = 'A';
$cas_dat_prescricao = '';

global $_id;
$caso = new Caso();
$caso->setCas_int_codigo($_id);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if (!is_null($caso->getCas_var_titulo())) {
    GSecurity::verificarPermissao("CASO_UPD");
    $acao = 'upd';
    $cas_int_codigo = $caso->getCas_int_codigo();
    $pac_int_codigo = $caso->getPaciente()->getPac_int_codigo();
    $pac_var_cpf = $caso->getPaciente()->getPac_var_cpf();
    $pac_var_nome = $caso->getPaciente()->getPac_var_nome();
    $med_int_codigo = $caso->getMedico()->getMed_int_codigo();
    $med_var_crm = $caso->getMedico()->getMed_var_crm();
    $med_var_nome = $caso->getMedico()->getMed_var_nome();
    $cas_var_titulo = $caso->getCas_var_titulo();
    $cas_cha_status = $caso->getCas_cha_status();
    $cas_dat_prescricao = $caso->getCas_dat_prescricao_format();
} else {
    GSecurity::verificarPermissao("CASO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Caso',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "cas_int_codigo", false, array("value" => $cas_int_codigo));

$html .= '<div class="col-sm-8 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "cas_var_titulo", "Título", array("value" => $cas_var_titulo, "class" => "form-control input", "size" => "60", "maxlength" => "500", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-sm-2 col-xs-12 no-padding-left">';
$html .= $form->addDatePicker("cas_dat_prescricao", "Prescrição", false, array("value" => $cas_dat_prescricao, "size" => "22", "class" => "form-control max-100-px", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-sm-2 no-padding-left">';
$html .= $form->addSwitch("cas_cha_status", "Status", (($cas_cha_status == 'A') ? array("checked" => "checked") : false));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addLov(array("id" => "pac_int_codigo", "titulo" => "Paciente:", "path" => URL_SYS . 'cadastros/paciente/lista.php', "valueCodigo" => $pac_int_codigo, "valueIdentificador" => $pac_var_cpf, "valueValor" => $pac_var_nome, "paramChave" => array(), "paramCodigo" => array("placeholder" => "CPF"), "paramCampo" => array("placeholder" => "Nome", "validate" => "required"), "sizeCodigo" => "col-xs-4", "sizeValue" => "col-xs-8", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'cadastros/paciente/viewLista/'), "templateView" => array('600px', '320px')));
$html .= '<div class="clearfix"></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addLov(array("id" => "med_int_codigo", "titulo" => "Médico:", "path" => URL_SYS . 'cadastros/medico/lista.php', "valueCodigo" => $med_int_codigo, "valueIdentificador" => $med_var_crm, "valueValor" => $med_var_nome, "paramChave" => array(), "paramCodigo" => array("placeholder" => "CRM", "class" => "__upper"), "paramCampo" => array("placeholder" => "Nome", "validate" => "required"), "sizeCodigo" => "col-xs-4", "sizeValue" => "col-xs-8", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'cadastros/medico/viewLista/'), "templateView" => array('600px', '250px')));
$html .= '<div class="clearfix"></div>';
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
        jQuery("#txt_cod_pac_int_codigo").mask("999.999.999-99");
        jQuery("#txt_cod_med_int_codigo").mask("9999999-AA");

        jQuery("#btn_insert").click(function () {
            jQuery("#cas_cha_status").val(jQuery("#cas_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#cas_cha_status").val(jQuery("#cas_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
