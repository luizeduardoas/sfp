<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("ESTADO");
GF::import(array("estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Estados", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Estados", true);
$header->addMenu("ESTADO", "Manutenção de Estados", "Insira, altere e exclua os estados do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$est_cha_sigla = '';
$est_var_descricao = '';
$est_cha_status = 'A';

global $_id;
$estado = new Estado();
$estado->setEst_cha_sigla($_id);
$estadoDao = new EstadoDao();
$estado = $estadoDao->selectById($estado);
if (!is_null($estado->getEst_cha_sigla())) {
    GSecurity::verificarPermissao("ESTADO_UPD");
    $acao = 'upd';
	$est_cha_sigla = $estado->getEst_cha_sigla();
	$est_var_descricao = $estado->getEst_var_descricao();
	$est_cha_status = $estado->getEst_cha_status();
} else {
    GSecurity::verificarPermissao("ESTADO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Estado',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "est_cha_sigla", false, array("value" => $est_cha_sigla));
$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "est_var_descricao", "Descrição", array("value" => $est_var_descricao, "class" => "form-control input", "size" => "80", "maxlength" => "100","validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSelect("est_cha_status", array("A" => "Ativo", "I" => "Inativo"), $est_cha_status, "Status", array("class" => "form-control chosen-select","validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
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
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/estado/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/estado/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
