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
$breadcrumb->add("Manutenção em Lote", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Princípios >> Preços dos Princípios", true);
$header->addMenu("PRINCIPIO", "Manutenção em Lote de Preços dos Princípios", "Insira, altere e exclua os Preços dos Princípios do sistema");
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
    GSecurity::verificarPermissao("PRECO_LOTE");

    $preco = new Preco();
    $precoDao = new PrecoDao();
    $arrPrecos = $precoDao->selectByPrincipio($principio);

    $form = new GForm();
    $html = '';
    // <editor-fold desc="formulario">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Manutenção em Lote de Preços',
        'id' => 'formulario',
        'col' => 12,
        'fa' => 'edit'
    ));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Principio: <a data-toggle="tooltip" title="Visualizar esse Principio" href="' . URL_SYS . 'cadastros/principio/view/' . $principio->getPri_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $principio->getDescricao(true) . '</a>';
    $html .= '</div>';
    $html .= $form->open("form");
    $html .= $form->addInput('hidden', 'acao', false, array('value' => 'lote'));
    $html .= $form->addInput('hidden', 'pri_int_codigo', false, array('value' => $principio->getPri_int_codigo()));
    $html .= '<fieldset class=" no-padding">';

    $html .= '<div class="col-xs-12 no-padding">';
    $html .= '<table id="tabela-est_cha_sigla" class="table table-responsive table-striped table-bordered borda">';
    $html .= '<thead><tr class="tr-center"><th>Estado</th><th width="160">Valor Referência</th></tr></thead>';
    $html .= '<tbody>';
    foreach ($arrPrecos as $preco) {
        $html .= '  <tr class="">';
        $html .= '  <td>' . $preco->getEstado()->getEst_var_descricao() . '</td>';
        $html .= '  <td>' . $form->addInput("text", $preco->getEstado()->getEst_cha_sigla() . "_pre_dec_valor_referencia", "Valor de Referência", array("value" => $preco->getPre_dec_valor_referencia(), "class" => "form-control input maskMoney", "size" => "10", "maxlength" => "10", "validate" => "required"), array("style" => "display: none"), array("A" => '<span class="input-group-addon"><i class="ace-icon">R$</i></span>'), true) . '</td>';
        $html .= '  </tr>';
    }
    $html .= '</tbody>';
    $html .= '</table>';
    $html .= '</div>';

    $html .= '</fieldset>';
    $html .= carregarBotoes("E");
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 12));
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
        jQuery(".maskMoney").maskMoney({thousands: '', decimal: '.'});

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
        jQuery("#btn_salvar").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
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
