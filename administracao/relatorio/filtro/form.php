<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("FILTRO");
GF::import(array("relatorio", "filtro"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Administração >> Relatórios", URL_SYS . 'administracao/relatorio/', 1);
$breadcrumb->add("Manutenção de Filtros", URL_SYS . 'administracao/relatorio/filtro/form/' . $_id, 2);

$header = new GHeader("Administração >> Manutenção de Filtros dos Relatórios", true);
$header->addMenu("FILTRO", "Manutenção de Filtros dos Relatórios", "Insira, altere e exclua os filtros dos Relatórios do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_id);
$relatorioDao = new RelatorioDao();
$relatorio = $relatorioDao->selectById($relatorio);
if (is_null($relatorio->getRel_var_titulo())) {
    echo carregarPagina500();
} else {

    $acao = 'ins';
    $fil_int_codigo = '';
    $rel_int_codigo = '-1';
    $fil_var_identificador = '';
    $fil_var_titulo = '';
    $fil_cha_tipo = '-1';
    $fil_int_tamanho = '';
    $fil_int_ordem = '';
    $fil_txt_valores = '';
    $fil_var_default = '';

    global $_id;
    $filtro = new Filtro();
    $filtro->setFil_int_codigo($_id);
    $filtroDao = new FiltroDao();
    $filtro = $filtroDao->selectById($filtro);
    if (!is_null($filtro->getFil_var_identificador())) {
        GSecurity::verificarPermissao("FILTRO_UPD");
        $acao = 'upd';
        $fil_int_codigo = $filtro->getFil_int_codigo();
        $rel_int_codigo = $filtro->getRelatorio()->getRel_int_codigo();
        $fil_var_identificador = $filtro->getFil_var_identificador();
        $fil_var_titulo = $filtro->getFil_var_titulo();
        $fil_cha_tipo = $filtro->getFil_cha_tipo();
        $fil_int_tamanho = $filtro->getFil_int_tamanho();
        $fil_int_ordem = $filtro->getFil_int_ordem();
        $fil_txt_valores = $filtro->getFil_txt_valores();
        $fil_var_default = $filtro->getFil_var_default();
    } else {
        GSecurity::verificarPermissao("FILTRO_INS");
    }

    $form = new GForm();
    $html = '';
    // <editor-fold desc="formulario">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Manutenção de Filtro',
        'id' => 'formulario',
        'col' => 10,
        'fa' => 'edit'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
    $html .= '<fieldset>';
    $html .= $form->addInput("hidden", "rel_int_codigo", false, array("value" => $relatorio->getRel_int_codigo()));
    $html .= $form->addInput("hidden", "fil_int_codigo", false, array("value" => $fil_int_codigo));
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "fil_var_identificador", "Identificador", array("value" => $fil_var_identificador, "class" => "form-control input", "size" => "20", "maxlength" => "20", "validate" => "required"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "fil_var_titulo", "Título", array("value" => $fil_var_titulo, "class" => "form-control input", "size" => "60", "maxlength" => "50", "validate" => "required"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addSelect("fil_cha_tipo", array("VAR" => "Varchar", "CHA" => "Char", "TXT" => "Text", "DTI" => "Datetime", "DAT" => "Date", "INT" => "Integer"), $fil_cha_tipo, "Tipo", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "fil_int_tamanho", "Tamanho", array("value" => $fil_int_tamanho, "class" => "form-control input", "size" => "20", "maxlength" => "11"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-sm-3 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "fil_int_ordem", "Ordem", array("value" => $fil_int_ordem, "class" => "form-control input", "size" => "20", "maxlength" => "11", "validate" => "required"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-lg-12 no-padding">';
    $html .= $form->addTextarea("fil_txt_valores", $fil_txt_valores, "Valores", array("class" => "form-control textarea", "cols" => "10", "rows" => "3"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "fil_var_default", "Default", array("value" => $fil_var_default, "class" => "form-control input", "size" => "20", "maxlength" => "200"));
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

        jQuery("#btn_insert").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>exec.php", jQuery("#form").serializeArray(), "resetForm('form');$('.chosen-select').val('-1').trigger('chosen:updated');", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>" + jQuery("#rel_int_codigo").val();
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
