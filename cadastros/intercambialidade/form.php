<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("INTERCAMBIALIDADE");
GF::import(array("intercambialidade"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Intercambialidades", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Intercambialidades", true);
$header->addMenu("INTERCAMBIALIDADE", "Manutenção de Intercambialidades", "Insira, altere e exclua as intercambialidades do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$int_int_codigo = '';
$int_var_descricao = '';

global $_id;
$intercambialidade = new Intercambialidade();
$intercambialidade->setInt_int_codigo($_id);
$intercambialidadeDao = new IntercambialidadeDao();
$intercambialidade = $intercambialidadeDao->selectById($intercambialidade);
if (!is_null($intercambialidade->getInt_var_descricao())) {
    GSecurity::verificarPermissao("INTERCAMBIALIDADE_UPD");
    $acao = 'upd';
    $int_int_codigo = $intercambialidade->getInt_int_codigo();
    $int_var_descricao = $intercambialidade->getInt_var_descricao();
} else {
    GSecurity::verificarPermissao("INTERCAMBIALIDADE_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Intercambialidade',
    'id' => 'formulario',
    'col' => 6,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "int_int_codigo", false, array("value" => $int_int_codigo));
$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "int_var_descricao", "Descrição", array("value" => $int_var_descricao, "class" => "form-control input", "size" => "20", "maxlength" => "50", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '</fieldset>';
if ($acao == 'ins')
    $html .= carregarBotoes("N");
else
    $html .= carregarBotoes("I");
$html .= $form->close();
$html .= gerarRodape(array('tipo' => 'box', 'col' => 6));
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
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
