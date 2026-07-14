<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("PACIENTE");
GF::import(array("paciente"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Pacientes", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Pacientes", true);
$header->addMenu("PACIENTE", "Manutenção de Pacientes", "Insira, altere e exclua os pacientes do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$pac_int_codigo = '';
$pac_var_nome = '';
$pac_var_cpf = '';
$pac_cha_sexo = '-1';
$pac_int_idade = '1';
$pac_cha_status = 'A';

global $_id;
$paciente = new Paciente();
$paciente->setPac_int_codigo($_id);
$pacienteDao = new PacienteDao();
$paciente = $pacienteDao->selectById($paciente);
if (!is_null($paciente->getPac_var_nome())) {
    GSecurity::verificarPermissao("PACIENTE_UPD");
    $acao = 'upd';
    $pac_int_codigo = $paciente->getPac_int_codigo();
    $pac_var_nome = $paciente->getPac_var_nome();
    $pac_var_cpf = $paciente->getPac_var_cpf();
    $pac_cha_sexo = $paciente->getPac_cha_sexo();
    $pac_int_idade = $paciente->getPac_int_idade();
    $pac_cha_status = $paciente->getPac_cha_status();
} else {
    GSecurity::verificarPermissao("PACIENTE_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Paciente',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "pac_int_codigo", false, array("value" => $pac_int_codigo));
$html .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "pac_var_nome", "Nome", array("value" => $pac_var_nome, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "pac_var_cpf", "CPF", array("value" => $pac_var_cpf, "class" => "form-control input", "size" => "20", "maxlength" => "13", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 no-padding-left">';
global $__arraySexo;
$html .= $form->addSelect("pac_cha_sexo", $__arraySexo, $pac_cha_sexo, "Sexo", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-1 col-md-2 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pac_int_idade", "Idade", array("value" => $pac_int_idade, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 120);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-md-4 no-padding-left">';
$html .= $form->addSwitch("pac_cha_status", "Status", (($pac_cha_status == 'A') ? array("checked" => "checked") : false));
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
        jQuery("#pac_var_cpf").mask("999.999.999-99");

        jQuery("#btn_insert").click(function () {
            jQuery("#pac_cha_status").val(jQuery("#pac_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/paciente/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#pac_cha_status").val(jQuery("#pac_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/paciente/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
