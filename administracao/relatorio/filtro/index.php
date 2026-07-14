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
$breadcrumb->add("Filtros", URL_SYS . 'administracao/relatorio/filtro/' . $_id, 2);

$header = new GHeader("Administração >> Filtros dos Relatórios", true);
$header->addMenu("FILTRO", "Listagem de Filtros dos Relatórios", "Visualize, insira, altere e exclua os Filtros dos Relatórios do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
global $__arrayTipoFiltros;
$form = new GForm();

$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_id);
$relatorioDao = new RelatorioDao();
$relatorio = $relatorioDao->selectById($relatorio);
if (is_null($relatorio->getRel_var_titulo())) {
    echo carregarPagina500();
} else {

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_tipo", array("-1" => "Todos") + $__arrayTipoFiltros, buscarCookie("filtro_tipo", "-1"), "Tipo:", array("class" => "chosen-select"), false, false, false) . '</div>';
    $filtro .= $form->addInput("hidden", "filtro_relatorio", false, array("value" => $relatorio->getRel_int_codigo()));
    $html .= gerarCabecalho(array(
        'tipo' => 'full',
        'titulo' => 'Listagem de Filtros dos Relatórios',
        'id' => 'lista',
        'botaoNovo' => true,
        'botaoNovoPermissao' => 'FILTRO_INS',
        'botaoAtualizar' => true,
        'filtro' => $filtro
    ));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Relatório: <a data-toggle="tooltip" title="Visualizar esse Relatório" href="' . URL_SYS . 'administracao/relatorio/view/' . $relatorio->getRel_int_codigo() . '">' . $relatorio->getDescricao() . '</a>';
    $html .= '</div>';
    $html .= '<input type="hidden" id="rel_int_codigo" name="rel_int_codigo" value="' . $relatorio->getRel_int_codigo() . '" />';
    $colunas = array(
        array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
        array("titulo" => "Relatório", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Identificador", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Título", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Tipo", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Tamanho", "largura" => false, "ordem" => true, "visivel" => false, "classe" => "left"),
        array("titulo" => "Ordem", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Valores", "largura" => false, "ordem" => true, "visivel" => false, "classe" => "left"),
        array("titulo" => "Default", "largura" => false, "ordem" => true, "visivel" => false, "classe" => "left"),
        array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $filtros = array(
        'filtro_relatorio', 'filtro_tipo'
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'administracao/relatorio/filtro/load.php', $filtros, $colunas, false, 25, false, true, false);
    $html .= gerarRodape(array('tipo' => 'full'));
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
            var filtro_relatorio = jQuery("#filtro_relatorio").val();
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>form/" + filtro_relatorio + "/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_relatorio', jQuery('#filtro_relatorio').val());
            setParametroCookie('filtro_tipo', jQuery('#filtro_tipo').val());
            dt_dados.ajax.reload();
        });
        jQuery("#btn_atualizar").click(function () {
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Filtro?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>exec.php", {acao: 'del', fil_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
