<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("MEDICAMENTOCASO");
GF::import(array("medicamentoCaso"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", URL_SYS . 'gerenciamento/caso/', 1);
$breadcrumb->add("Medicamentos dos Casos", URL_SYS . 'gerenciamento/caso/medicamento/' . $_id, 2);
$breadcrumb->add("Listagem", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Gerenciamento >> Casos >> Medicamentos dos Casos", true);
$header->addMenu("CASO", "Listagem de Medicamentos dos Casos", "Visualize, insira, altere e exclua os Medicamentos dos Casos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$caso = new Caso();
$caso->setCas_int_codigo($_id);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if (is_null($caso->getCas_var_titulo())) {
    echo carregarPagina500();
} else {
    $mysql = new GDbMysql();
    $opt_med_var_ean = $mysql->executeCombo("SELECT med_int_codigo, med_var_ean FROM medicamento ORDER BY med_var_ean;");

    $form = new GForm();

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_medicamento", array("-1" => "Todos") + $opt_med_var_ean, buscarCookie("filtro_medicamento", "-1"), "Medicamento:", array("class" => "chosen-select"), false, false, false) . '</div>';
    $html .= gerarCabecalho(array(
        'tipo' => 'full',
        'titulo' => 'Listagem de Medicamentos dos Casos',
        'id' => 'lista',
        'botaoNovo' => true,
        'filtro' => $filtro,
        'botaoNovoPermissao' => 'MEDICAMENTOCASO_INS',
    ));
    $html .= $form->addInput("hidden", "filtro_caso", false, array("value" => $caso->getCas_int_codigo(), "validate" => "required"));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Caso: <a data-toggle="tooltip" title="Visualizar esse Retorno" href="' . URL_SYS . 'gerenciamento/caso/view/' . $caso->getCas_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $caso->getDescricao(true) . '</a>';
    $html .= '</div>';
    $colunas = array(
        array("titulo" => "Medicamento", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
        array("titulo" => "Quantidade", "largura" => "100px", "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "Posologia", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Preço", "largura" => "100px", "ordem" => true, "visivel" => true, "classe" => "right"),
        array("titulo" => "", "largura" => "110px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $filtros = array(
        'filtro_medicamento', 'filtro_caso'
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/caso/medicamentos/load.php', $filtros, $colunas, false, 25, false, true, false);
    $html .= gerarRodape(array('tipo' => 'full', 'link_voltar' => "window.location='" . URL_SYS . "gerenciamento/caso/'"));
    // </editor-fold>
    echo $html;
}
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>

<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosenInline);
        jQuery("#btn_novo").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            var cas_int_codigo = jQuery("#filtro_caso").val();
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>form/" + cas_int_codigo;
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_medicamento', jQuery('#filtro_medicamento').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(cas_int_codigo, med_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>form/" + cas_int_codigo + "/" + med_int_codigo + "/";
    }

    function __visualizar(cas_int_codigo, med_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>view/" + cas_int_codigo + "/" + med_int_codigo + "/";
    }

    function __medicamentos(cas_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>" + cas_int_codigo + "/";
    }

    function __excluir(cas_int_codigo, med_int_codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Medicamento do Caso?", "__calbackExcluir('" + cas_int_codigo + "', '" + med_int_codigo + "');");
    }
    function __calbackExcluir(cas_int_codigo, med_int_codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>exec.php", {acao: 'del', med_int_codigo: med_int_codigo, cas_int_codigo: cas_int_codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
