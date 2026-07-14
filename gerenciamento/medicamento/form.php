<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICAMENTO");
GF::import(array("medicamento", "principio", "intercambialidade"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamentos >> Medicamentos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamentos >> Medicamentos", true);
$header->addMenu("MEDICAMENTO", "Manutenção de Medicamentos", "Insira, altere e exclua os medicamentos do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->addLib(array("maskMoney"));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_pri_var_descricao = $mysql->executeCombo("SELECT pri_int_codigo, pri_var_descricao FROM principio ORDER BY pri_var_descricao;");
$opt_int_var_descricao = $mysql->executeCombo("SELECT int_int_codigo, int_var_descricao FROM intercambialidade ORDER BY int_var_descricao;");

$acao = 'ins';
$med_int_codigo = '';
$pri_int_codigo = '-1';
$int_int_codigo = '-1';
$med_var_ean = '';
$med_var_nome = '';
$med_var_apresentacao = '';
$med_cha_participa = 'S';
$med_int_quantidade_apresentacao = '';

global $_id;
$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_id);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectById($medicamento);
if (!is_null($medicamento->getMed_var_ean())) {
    GSecurity::verificarPermissao("MEDICAMENTO_UPD");
    $acao = 'upd';
    $med_int_codigo = $medicamento->getMed_int_codigo();
    $pri_int_codigo = $medicamento->getPrincipio()->getPri_int_codigo();
    $int_int_codigo = $medicamento->getIntercambialidade()->getInt_int_codigo();
    $med_var_ean = $medicamento->getMed_var_ean();
    $med_var_nome = $medicamento->getMed_var_nome();
    $med_var_apresentacao = $medicamento->getMed_var_apresentacao();
    $med_cha_participa = $medicamento->getMed_cha_participa();
    $med_int_quantidade_apresentacao = $medicamento->getMed_int_quantidade_apresentacao();
} else {
    GSecurity::verificarPermissao("MEDICAMENTO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Medicamento',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $med_int_codigo));
$html .= '<div class="col-lg-9 col-md-8 col-sm-8 col-xs-12 no-padding-left">';
$html .= $form->addSelect("pri_int_codigo", $opt_pri_var_descricao, $pri_int_codigo, "Princípio Ativo", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addSelect("int_int_codigo", $opt_int_var_descricao, $int_int_codigo, "Intercambialidade", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "med_var_ean", "EAN", array("value" => $med_var_ean, "class" => "form-control input", "size" => "20", "maxlength" => "13", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "med_var_nome", "Nome", array("value" => $med_var_nome, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "med_var_apresentacao", "Apresentação", array("value" => $med_var_apresentacao, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("med_int_quantidade_apresentacao", "Contém", array("value" => $med_int_quantidade_apresentacao, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "onkeypress" => "return somenteNumero(event)"), false, false, 1, 999);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-md-2 no-padding-left">';
$html .= $form->addSwitch("med_cha_participa", "Participa", (($med_cha_participa == 'S') ? array("checked" => "checked") : false), false, 'sim-nao');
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
        jQuery("#med_dec_valor_referencia").maskMoney({thousands: '', decimal: '.'});

        jQuery("#btn_insert").click(function () {
            jQuery("#med_cha_participa").val(jQuery("#med_cha_participa_switch").is(":checked") ? 'S' : 'N');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#med_cha_participa").val(jQuery("#med_cha_participa_switch").is(":checked") ? 'S' : 'N');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
