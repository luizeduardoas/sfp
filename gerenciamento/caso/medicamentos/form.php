<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("MEDICAMENTOCASO");
GF::import(array("medicamentoCaso", "medicamento", "caso"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", URL_SYS . 'gerenciamento/caso/', 1);
$breadcrumb->add("Medicamentos dos Casos", URL_SYS . 'gerenciamento/caso/medicamento/' . $_id, 2);
$breadcrumb->add("Manutenção", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Gerenciamento >> Casos >> Medicamentos dos Casos", true);
$header->addMenu("CASO", "Manutenção de Medicamentos dos Casos", "Insira, altere e exclua os medicamentos dos Casos do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->addLib(array("maskMoney"));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$caso = new Caso();
$caso->setCas_int_codigo($_id);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if (is_null($caso->getCas_var_titulo())) {
    echo carregarPagina500();
} else {
    $acao = 'ins';
    $med_int_codigo = '';
    $med_var_nome = '';
    $med_var_ean = '';
    $cas_int_codigo = $caso->getCas_int_codigo();
    $mc_int_quantidade = '';
    $mc_var_posologia = '';
    $mc_dec_preco = '';

    global $__array;
    $medicamento = new Medicamento();
    $medicamento->setMed_int_codigo($__array[5] ?? null);

    $medicamentoCaso = new MedicamentoCaso();
    $medicamentoCaso->setCaso($caso);
    $medicamentoCaso->setMedicamento($medicamento);
    $medicamentoCasoDao = new MedicamentoCasoDao();
    $medicamentoCaso = $medicamentoCasoDao->selectById($medicamentoCaso);
    if (!is_null($medicamentoCaso->getMc_var_posologia())) {
        GSecurity::verificarPermissao("CASO_UPD");
        $acao = 'upd';
        $med_int_codigo = $medicamentoCaso->getMedicamento()->getMed_int_codigo();
        $med_var_nome = $medicamentoCaso->getMedicamento()->getMed_var_nome();
        $med_var_ean = $medicamentoCaso->getMedicamento()->getMed_var_ean();
        $cas_int_codigo = $medicamentoCaso->getCaso()->getCas_int_codigo();
        $mc_int_quantidade = $medicamentoCaso->getMc_int_quantidade();
        $mc_var_posologia = $medicamentoCaso->getMc_var_posologia();
        $mc_dec_preco = $medicamentoCaso->getMc_dec_preco();
    } else {
        GSecurity::verificarPermissao("CASO_INS");
    }

    $form = new GForm();
    $html = '';
// <editor-fold desc="formulario">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Manutenção de MedicamentoCaso',
        'id' => 'formulario',
        'col' => 10,
        'fa' => 'edit'
    ));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Caso: <a data-toggle="tooltip" title="Visualizar esse Caso" href="' . URL_SYS . 'gerenciamento/caso/view/' . $caso->getCas_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $caso->getDescricao(true) . '</a>';
    $html .= '</div>';
    $html .= $form->open("form");
    $html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
    $html .= $form->addInput('hidden', 'cas_int_codigo', false, array('value' => $cas_int_codigo));
    $html .= '<fieldset>';

    $html .= '<div class="col-xs-12 no-padding-left">';
    $html .= $form->addLov(array("id" => "med_int_codigo", "titulo" => "Medicamento:", "path" => URL_SYS . 'gerenciamento/medicamento/lista.php', "valueCodigo" => $med_int_codigo, "valueIdentificador" => $med_var_ean, "valueValor" => $med_var_nome, "paramChave" => array(), "paramCodigo" => array("placeholder" => "Código de Barras"), "paramCampo" => array("placeholder" => "Nome", "validate" => "required"), "sizeCodigo" => "col-xs-4", "sizeValue" => "col-xs-8", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'gerenciamento/medicamento/viewLista/'), "templateView" => array('600px', '320px')));
    $html .= '<div class="clearfix"></div>';
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';

    $html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addSpinner("mc_int_quantidade", "Quantidade", array("value" => $mc_int_quantidade, "class" => "form-control max-60-px", "size" => "5", "maxlength" => "3", "validate" => "required", "onkeypress" => "return somenteNumero(event)"), array("class" => "required"), false, 1, 120);
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';

    $html .= '<div class="col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "mc_var_posologia", "Posologia", array("value" => $mc_var_posologia, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';

    $html .= '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "mc_dec_preco", "Preço", array("value" => $mc_dec_preco, "class" => "form-control input", "size" => "10", "maxlength" => "9", "validate" => "required"), array("class" => "required"), array("A" => '<span class="input-group-addon"><i class="ace-icon">R$</i></span>'), true);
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
        jQuery("#mc_dec_preco").maskMoney({thousands: '', decimal: '.'});

        jQuery("#btn_insert").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        var cas_int_codigo = jQuery("#cas_int_codigo").val();
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>" + cas_int_codigo + "/";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
