<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("COMENTARIO");
GF::import(array("comentario", "retorno"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Retornos", $_SERVER["REQUEST_URI"], 1);
$breadcrumb->add("Comentários", URL_SYS . 'cadastros/retorno/comentario/' . $_id, 2);
$breadcrumb->add("Manutenção", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Retornos >> Comentários", true);
$header->addMenu("RETORNO", "Manutenção de Comentários", "Insira, altere e exclua os comentários do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$retorno = new Retorno();
$retorno->setRet_cha_codigo($_id);
$retornoDao = new RetornoDao();
$retorno = $retornoDao->selectById($retorno);
if (!is_null($retorno->getRet_var_descricao())) {

    $acao = 'ins';
    $com_int_codigo = '';
    $com_var_descricao = '';
    $com_var_video = '';

    global $__array;
    $comentario = new Comentario();
    $comentario->setCom_int_codigo($__array[5]);
    $comentarioDao = new ComentarioDao();
    $comentario = $comentarioDao->selectById($comentario);
    if (!is_null($comentario->getCom_var_descricao())) {
        GSecurity::verificarPermissao("COMENTARIO_UPD");
        $acao = 'upd';
        $com_int_codigo = $comentario->getCom_int_codigo();
        $com_var_descricao = $comentario->getCom_var_descricao();
        $com_var_video = $comentario->getCom_var_video();
    } else {
        GSecurity::verificarPermissao("COMENTARIO_INS");
    }

    $form = new GForm();
    $html = '';
    // <editor-fold desc="formulario">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Manutenção de Comentário',
        'id' => 'formulario',
        'col' => 10,
        'fa' => 'edit'
    ));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Retorno: <a data-toggle="tooltip" title="Visualizar esse Retorno" href="' . URL_SYS . 'cadastros/retorno/view/' . $retorno->getRet_cha_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $retorno->getDescricao(true) . '</a>';
    $html .= '</div>';
    $html .= $form->open("form");
    $html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
    $html .= $form->addInput("hidden", "ret_cha_codigo", false, array("value" => $retorno->getRet_cha_codigo()));
    $html .= '<fieldset>';
    $html .= $form->addInput("hidden", "com_int_codigo", false, array("value" => $com_int_codigo));
    $html .= '<div class="col-xs-12 no-padding">';
    $html .= $form->addTextarea("com_var_descricao", $com_var_descricao, "Descrição", array("class" => "form-control textarea", "validate" => "required"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-xs-12 no-padding">';
    $html .= $form->addTextarea("com_var_video", $com_var_video, "Vídeo", array("class" => "form-control textarea", "validate" => "required"), array("class" => "required"));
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
} else {
    echo carregarPagina500();
}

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
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        var ret_cha_codigo = jQuery("#ret_cha_codigo").val();
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>" + ret_cha_codigo + "/";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
