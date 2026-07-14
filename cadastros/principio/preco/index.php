<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("PRECO");
GF::import(array("principio"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Principio", URL_SYS . 'cadastros/principio/', 1);
$breadcrumb->add("Preços dos Princípios", URL_SYS . 'cadastros/principio/preco/' . $_id, 2);
$breadcrumb->add("Listagem", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Principio >> Preços do Principio", true);
$header->addMenu("PRINCIPIO", "Listagem de Preços do Principio", "Visualize, insira, altere e exclua os Preços dos Princípios do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$principio = new Principio();
$principio->setPri_int_codigo($_id);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (is_null($principio->getPri_var_identificador())) {
    echo carregarPagina500();
} else {
    $mysql = new GDbMysql();
    $opt_est_cha_sigla = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");

    $form = new GForm();

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_estado", array("-1" => "Todos") + $opt_est_cha_sigla, buscarCookie("filtro_estado", "-1"), "Estado:", array("class" => "chosen-select"), false, false, false) . '</div>';
    $html .= gerarCabecalho(array(
        'tipo' => 'full',
        'titulo' => 'Listagem de Preços dos Princípios',
        'id' => 'lista',
        'botaoNovo' => true,
        'filtro' => $filtro,
        'botaoNovoPermissao' => 'PRECO_INS',
        'botaoLoteManut' => true,
        'botaoLoteManutPermissao' => 'PRECO_LOTE'
    ));
    $html .= $form->addInput("hidden", "filtro_principio", false, array("value" => $principio->getPri_int_codigo(), "validate" => "required"));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Principio: <a data-toggle="tooltip" title="Visualizar esse Principio" href="' . URL_SYS . 'cadastros/principio/view/' . $principio->getPri_int_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $principio->getDescricao(true) . '</a>';
    $html .= '</div>';
    $colunas = array(
        array("titulo" => "Estado", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Valor Referência", "largura" => "140px", "ordem" => true, "visivel" => true, "classe" => "right"),
        array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $filtros = array(
        'filtro_principio', 'filtro_estado'
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/principio/preco/load.php', $filtros, $colunas, false, 50, false, true, false, false);
    $html .= gerarRodape(array('tipo' => 'full', 'link_voltar' => "window.location='" . URL_SYS . "cadastros/principio/'"));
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
            var pri_int_codigo = jQuery("#filtro_principio").val();
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>form/" + pri_int_codigo;
        });
        jQuery("#btn_lote_manut").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            var pri_int_codigo = jQuery("#filtro_principio").val();
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>lote/" + pri_int_codigo;
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_estado', jQuery('#filtro_estado').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(pri_int_codigo, pre_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>form/" + pri_int_codigo + "/" + pre_int_codigo + "/";
    }

    function __visualizar(pri_int_codigo, pre_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>view/" + pri_int_codigo + "/" + pre_int_codigo + "/";
    }

    function __excluir(pri_int_codigo, pre_int_codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Preço do Princípio?", "__calbackExcluir('" + pre_int_codigo + "');");
    }
    function __calbackExcluir(pre_int_codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>exec.php", {acao: 'del', pre_int_codigo: pre_int_codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
