<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("RELATORIO");
GF::import(array("relatorio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Administracao >> Relatórios", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Administracao >> Relatórios", true);
$header->addMenu("RELATORIO", "Manutenção de Relatórios", "Insira, altere e exclua os relatórios do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$rel_int_codigo = '';
$rel_var_titulo = '';
$rel_txt_query = '';
$rel_var_permissao = '';
$rel_txt_projecoes = '';
$rel_cha_status = 'A';

global $_id;
$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_id);
$relatorioDao = new RelatorioDao();
$relatorio = $relatorioDao->selectById($relatorio);
if (!is_null($relatorio->getRel_var_titulo())) {
    GSecurity::verificarPermissao("RELATORIO_UPD");
    $acao = 'upd';
    $rel_int_codigo = $relatorio->getRel_int_codigo();
    $rel_var_titulo = $relatorio->getRel_var_titulo();
    $rel_txt_query = $relatorio->getRel_txt_query();
    $rel_var_permissao = $relatorio->getRel_var_permissao();
    $rel_txt_projecoes = $relatorio->getRel_txt_projecoes();
    $rel_cha_status = $relatorio->getRel_cha_status();
} else {
    GSecurity::verificarPermissao("RELATORIO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Relatório',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "rel_int_codigo", false, array("value" => $rel_int_codigo));
$html .= '<div class="col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "rel_var_titulo", "Título", array("value" => $rel_var_titulo, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "rel_var_permissao", "Permissão", array("value" => $rel_var_permissao, "class" => "form-control input __upper", "size" => "60", "maxlength" => "50", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-12 no-padding">';
$html .= $form->addTextarea("rel_txt_query", $rel_txt_query, "Query", array("class" => "form-control textarea", "cols" => "10", "rows" => "3", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-12 no-padding">';
$html .= $form->addTextarea("rel_txt_projecoes", $rel_txt_projecoes, "Projeções", array("class" => "form-control textarea", "cols" => "10", "rows" => "3", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-xs-8 no-padding-left">';
$html .= $form->addSwitch("rel_cha_status", "Status", (($rel_cha_status == 'A') ? array("checked" => "checked") : false));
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
            jQuery("#rel_cha_status").val(jQuery("#rel_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#rel_cha_status").val(jQuery("#rel_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/'; ?>exec.php", jQuery("#form").serializeArray(), "resetForm('form');$('.chosen-select').val('-1').trigger('chosen:updated');", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
