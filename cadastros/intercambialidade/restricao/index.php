<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("RESTRICAOINTERCAMBIALIDADE");
GF::import(array("intercambialidade"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Cadastros >> Intercambialidade", URL_SYS . 'cadastros/intercambialidade/', 1);
$breadcrumb->add("Restrições", $_SERVER["REQUEST_URI"], 2);

$header = new GHeader("Restrições de Intercambialidade", true);
$header->addMenu("INTERCAMBIALIDADE", "Restrições de Intercambialidade", "Atribua e retire as restrições das intercambialidades no sistema");
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap-duallistbox.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap-duallistbox.min.css'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.bootstrap-duallistbox.min.js'));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

global $__array;
$intercambialidade = new Intercambialidade();
$intercambialidade->setInt_int_codigo($__array[3]);
$intercambialidadeDao = new IntercambialidadeDao();
$intercambialidade = $intercambialidadeDao->selectById($intercambialidade);
if (is_null($intercambialidade->getInt_var_descricao())) {
    echo carregarPagina500();
} else {
    $form = new GForm();

    $html = '';
    // <editor-fold desc="Formulário">
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Restrições de Intercambialidade',
        'col' => 12,
        'id' => 'formulario',
        'fa' => 'key'
    ));
    $html .= $form->addInput("hidden", "int_int_codigo", false, array("value" => $intercambialidade->getInt_int_codigo(), "validate" => "required"));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Intercambialidade: <a data-toggle="tooltip" title="Visualizar essa Intercambialidade" href="' . URL_SYS . 'cadastros/intercambialidade/view/' . $intercambialidade->getInt_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $intercambialidade->getDescricao(true) . '</a>';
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
                var int_int_codigo = jQuery("#int_int_codigo").val();
                var restricoes = jQuery("#duallist").val();
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/intercambialidade/restricao/'; ?>exec.php", {int_int_codigo: int_int_codigo, restricoes: restricoes}, "calbackCancelar();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });
    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>";
    }
    function carregarListas() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'cadastros/intercambialidade/restricao/'; ?>load.php", {int_int_codigo: jQuery("#int_int_codigo").val()}, "#duallist", undefined, false);
        $list.bootstrapDualListbox('refresh');
    }
</script>