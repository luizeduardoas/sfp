<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("PRINCIPIO");
GF::import(array("principio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Princípios Ativos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Princípios Ativos", true);
$header->addMenu("PRINCIPIO", "Manutenção de Princípios Ativos", "Insira, altere e exclua os princípios Ativos do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->addLib(array("maskMoney"));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$pri_int_codigo = '';
$pri_var_descricao = '';
$pri_var_identificador = '';
$pri_cha_sexo = 'A';
$pri_int_idade_minima = '';
$pri_int_idade_maxima = '';
$pri_int_validade = '';
$pri_int_quantidade_minima = '';
$pri_int_quantidade_maxima = '';
$pri_int_tempo_bloqueio = '0';
$pri_dec_taxa = '90';

global $_id;
$principio = new Principio();
$principio->setPri_int_codigo($_id);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (!is_null($principio->getPri_var_descricao())) {
    GSecurity::verificarPermissao("PRINCIPIO_UPD");
    $acao = 'upd';
    $pri_int_codigo = $principio->getPri_int_codigo();
    $pri_var_descricao = $principio->getPri_var_descricao();
    $pri_var_identificador = $principio->getPri_var_identificador();
    $pri_cha_sexo = $principio->getPri_cha_sexo();
    $pri_int_idade_minima = $principio->getPri_int_idade_minima();
    $pri_int_idade_maxima = $principio->getPri_int_idade_maxima();
    $pri_int_validade = $principio->getPri_int_validade();
    $pri_int_quantidade_minima = $principio->getPri_int_quantidade_minima();
    $pri_int_quantidade_maxima = $principio->getPri_int_quantidade_maxima();
    $pri_int_tempo_bloqueio = $principio->getPri_int_tempo_bloqueio();
    $pri_dec_taxa = $principio->getPri_dec_taxa();
} else {
    GSecurity::verificarPermissao("PRINCIPIO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Princípio Ativo',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "pri_int_codigo", false, array("value" => $pri_int_codigo));
$html .= '<div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "pri_var_identificador", "Identificador", array("value" => $pri_var_identificador, "class" => "form-control input", "size" => "10", "maxlength" => "10", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-6 col-md-6 col-sm-8 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "pri_var_descricao", "Descrição", array("value" => $pri_var_descricao, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 no-padding-left">';
global $__arraySexoAmbos;
$html .= $form->addSelect("pri_cha_sexo", $__arraySexoAmbos, $pri_cha_sexo, "Sexo", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "pri_dec_taxa", "Taxa", array("value" => $pri_dec_taxa, "class" => "form-control input", "size" => "80", "maxlength" => "6", "validate" => "required"), array("class" => "required"), array("D" => '<span class="input-group-addon"><i class="ace-icon">%</i></span>'), true);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_idade_minima", "Idade Mínima", array("value" => $pri_int_idade_minima, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 120);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_idade_maxima", "Idade Máxima", array("value" => $pri_int_idade_maxima, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 120);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_validade", "Dias de Validade", array("value" => $pri_int_validade, "class" => "form-control max-80-px", "size" => "5", "maxlength" => "5", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 99999);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_quantidade_minima", "Quantidade Mínima", array("value" => $pri_int_quantidade_minima, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 0, 999);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_quantidade_maxima", "Quantidade Máxima", array("value" => $pri_int_quantidade_maxima, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 999);
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSpinner("pri_int_tempo_bloqueio", "Tempo Bloqueio", array("value" => $pri_int_tempo_bloqueio, "class" => "form-control max-80-px", "size" => "5", "maxlength" => "5", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 99999);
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
        jQuery("#pre_dec_taxa").maskMoney({thousands: '', decimal: '.'});

        jQuery("#btn_insert").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
