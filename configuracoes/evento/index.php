<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("EVENTO");
GF::import(array("evento"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Configurações >> Eventos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Configurações >> Eventos", true);
$header->addMenu("EVENTO", "Configuração de Eventos", "Visualize todos eventos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$form = new GForm();

$html = '';

// <editor-fold desc="Lista">
$filtro = '';
global $__arrayTipoEvento;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_tipo", array("-1" => "Todos") + $__arrayTipoEvento, buscarCookie("filtro_tipo", "-1"), "Tipo:", array("class" => "chosen-select"), false, false, false) . '</div>';
$filtro .= '<div class="filtroInline">' . $form->addDateRange("filtro_periodo", "Período", false, array("value" => buscarCookie("filtro_periodo", date("d/m/Y") . ' - ' . date("d/m/Y")), "class" => "form-control campo", "placeholder" => "Período de Avaliação", "style" => "width: 180px;"), array("'maxDate'" => "'" . buscarDataAmanha() . "'")) . '</div>';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Eventos',
    'id' => 'lista',
    'botaoNovo' => false,
    'filtro' => $filtro,
    'botaoAtualizar' => true
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "Data e Hora", "largura" => "130px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Título", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Tipo", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Dados", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Usuário", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    "filtro_tipo", "filtro_periodo"
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'configuracoes/evento/load.php', $filtros, $colunas, false, 25);
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>

echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(false);
?>
<script>
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosenInline);
        jQuery(".formFiltros select").change(function () {
            setParametroCookie("filtro_tipo", jQuery("#filtro_tipo").val());
            setParametroCookie("filtro_periodo", jQuery("#filtro_periodo").val());
            dt_dados.ajax.reload();
        });
        jQuery('#filtro_periodo').on('apply.daterangepicker', function (ev, picker) {
            setParametroCookie("filtro_tipo", jQuery("#filtro_tipo").val());
            setParametroCookie("filtro_periodo", jQuery("#filtro_periodo").val());
            dt_dados.ajax.reload();
        });
        jQuery("#btn_atualizar").click(function () {
            dt_dados.ajax.reload();
        });
    });
    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'configuracoes/evento/'; ?>view/" + codigo + "/";
    }
</script>