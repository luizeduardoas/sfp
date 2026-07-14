<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("RESTRICAOPRINCIPIO");
GF::import(array("principio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Cadastros >> Princípio Ativo", URL_SYS . 'cadastros/principio/', 1);
$breadcrumb->add("Restrições", $_SERVER["REQUEST_URI"], 2);

$header = new GHeader("Restrições de Princípio Ativo", true);
$header->addMenu("PRINCIPIO", "Restrições de Princípio Ativo", "Atribua e retire as restrições das princípios ativos no sistema");
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap-duallistbox.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-duallistbox.min.css'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js'));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

global $__array;
$principio = new Principio();
$principio->setPri_int_codigo($__array[3]);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (is_null($principio->getPri_var_descricao())) {
    echo carregarPagina500();
} else {
    $form = new GForm();

    $html = '';
    // <editor-fold desc="Formulário">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Restrições de Princípio Ativo',
        'col' => 12,
        'id' => 'formulario',
        'fa' => 'key'
    ));
    $html .= $form->addInput("hidden", "pri_int_codigo", false, array("value" => $principio->getPri_int_codigo(), "validate" => "required"));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Principio: <a data-toggle="tooltip" title="Visualizar essa Princípio Ativo" href="' . URL_SYS . 'cadastros/principio/view/' . $principio->getPri_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $principio->getDescricao(true) . '</a>';
    $html .= '</div>';
    $html .= $form->openClass("form");
    $html .= '<fieldset>';
    $html .= '<div class="space space-8 col-xs-12"></div>';
    $html .= '<select multiple="multiple" size="20" name="restricoes[]" id="duallist"></select>';
    $html .= '</fieldset>';
    $html .= carregarBotoes("I");
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 12));
    // </editor-fold>
    echo $html;
}

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script>
    var $list;
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosen);
        $list = jQuery('select[name="restricoes[]"]').bootstrapDualListbox({
            infoTextFiltered: '<span class="label label-purple label-lg">Filtrado</span>',
            nonSelectedListLabel: 'Disponíveis',
            selectedListLabel: 'Atribuídas',
            preserveSelectionOnMove: 'moved',
            filterTextClear: 'Exibir Todos',
            filterPlaceHolder: 'Filtrar',
            moveAllLabel: 'Mover Todos',
            infoText: 'Exibir Todos: ',
            infoTextEmpty: 'Lista Vazia',
            moveOnSelect: false
        });
        carregarListas();
        jQuery("#btn_insert").click(function () {
            if (jQuery("#form").gValidate()) {
                var pri_int_codigo = jQuery("#pri_int_codigo").val();
                var restricoes = jQuery("#duallist").val();
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/restricao/'; ?>exec.php", {pri_int_codigo: pri_int_codigo, restricoes: restricoes}, "calbackCancelar();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });
    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>";
    }
    function carregarListas() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'cadastros/principio/restricao/'; ?>load.php", {pri_int_codigo: jQuery("#pri_int_codigo").val()}, "#duallist", undefined, false);
        $list.bootstrapDualListbox('refresh');
    }
</script>