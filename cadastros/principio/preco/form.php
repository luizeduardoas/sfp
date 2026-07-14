<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("PRECO");
GF::import(array("preco", "principio", "principio"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Princípios", URL_SYS . 'cadastros/principio/', 1);
$breadcrumb->add("Preços dos Princípios", URL_SYS . 'cadastros/principio/preco/' . $_id, 2);
$breadcrumb->add("Manutenção", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Princípios >> Preços dos Princípios", true);
$header->addMenu("PRINCIPIO", "Manutenção de Preços dos Princípios", "Insira, altere e exclua os Preços dos Princípios do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->addLib(array("maskMoney"));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");

$principio = new Principio();
$principio->setPri_int_codigo($_id);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (is_null($principio->getPri_var_identificador())) {
    echo carregarPagina500();
} else {
    $acao = 'ins';
    $pre_int_codigo = '';
    $est_cha_sigla = '-1';
    $pri_int_codigo = $principio->getPri_int_codigo();
    $pre_dec_valor_referencia = '';

    global $__array;
    $preco = new Preco();
    $preco->setPre_int_codigo($__array[5]);
    $precoDao = new PrecoDao();
    $preco = $precoDao->selectById($preco);
    if (!is_null($preco->getPre_dec_valor_referencia())) {
        GSecurity::verificarPermissao("PRECO_UPD");
        $acao = 'upd';
        $pre_int_codigo = $preco->getPre_int_codigo();
        $pri_int_codigo = $preco->getPrincipio()->getPri_int_codigo();
        $est_cha_sigla = $preco->getEstado()->getEst_cha_sigla();
        $pre_dec_valor_referencia = $preco->getPre_dec_valor_referencia();
    } else {
        GSecurity::verificarPermissao("PRECO_INS");
    }

    $form = new GForm();
    $html = '';
// <editor-fold desc="formulario">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Manutenção de Preço',
        'id' => 'formulario',
        'col' => 10,
        'fa' => 'edit'
    ));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Principio: <a data-toggle="tooltip" title="Visualizar esse Princípio" href="' . URL_SYS . 'cadastros/principio/view/' . $principio->getPri_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $principio->getDescricao(true) . '</a>';
    $html .= '</div>';
    $html .= $form->open("form");
    $html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
    $html .= $form->addInput('hidden', 'pre_int_codigo', false, array('value' => $pre_int_codigo));
    $html .= $form->addInput('hidden', 'pri_int_codigo', false, array('value' => $pri_int_codigo));
    $html .= '<fieldset>';

    $html .= '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addSelect("est_cha_sigla", $opt_est_var_descricao, $est_cha_sigla, "Estado", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';

    $html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "pre_dec_valor_referencia", "Valor de Referência", array("value" => $pre_dec_valor_referencia, "class" => "form-control input", "size" => "10", "maxlength" => "10", "validate" => "required"), array("class" => "required"), array("A" => '<span class="input-group-addon"><i class="ace-icon">R$</i></span>'), true);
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
        jQuery("#pre_dec_valor_referencia").maskMoney({thousands: '', decimal: '.'});

        jQuery("#btn_insert").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        var pri_int_codigo = jQuery("#pri_int_codigo").val();
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>" + pri_int_codigo + "/";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
