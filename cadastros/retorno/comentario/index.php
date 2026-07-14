<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("COMENTARIO");
GF::import(array("comentario"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Retornos", URL_SYS . 'cadastros/retorno/', 1);
$breadcrumb->add("Comentários", $_SERVER["REQUEST_URI"], 2);

$header = new GHeader("Cadastros >> Retornos >> Comentários", true);
$header->addMenu("RETORNO", "Listagem de Comentários dos Retornos", "Visualize, insira, altere e exclua os Comentários dos Retornos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

global $__array;
$retorno = new Retorno();
$retorno->setRet_cha_codigo($__array[3]);
$retornoDao = new RetornoDao();
$retorno = $retornoDao->selectById($retorno);
if (is_null($retorno->getRet_var_descricao())) {
    echo carregarPagina500();
} else {

    $form = new GForm();

    $html = '';
    // <editor-fold desc="Lista">
    $html .= gerarCabecalho(array(
        'tipo' => 'full',
        'titulo' => 'Listagem de Comentários',
        'id' => 'lista',
        'botaoNovo' => true,
        'filtro' => $filtro,
        'botaoNovoPermissao' => 'COMENTARIO_INS',
    ));
    $html .= $form->addInput("hidden", "filtro_retorno", false, array("value" => $retorno->getRet_cha_codigo(), "validate" => "required"));
    $html .= '<div class="well well-form no-margin">';
    $html .= 'Retorno: <a data-toggle="tooltip" title="Visualizar esse Retorno" href="' . URL_SYS . 'cadastros/retorno/view/' . $retorno->getRet_cha_codigo() . '"><i class="ace-icon fa fa-search-plus bigger-110 ocutar_800"></i> ' . $retorno->getDescricao(true) . '</a>';
    $html .= '</div>';
    $colunas = array(
        array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
        array("titulo" => "Descrição", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Vídeo", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $filtros = array(
        'filtro_retorno'
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/retorno/comentario/load.php', $filtros, $colunas, false, 25, false, true, false);
    $html .= gerarRodape(array('tipo' => 'full', 'link_voltar' => "window.location='" . URL_SYS . "cadastros/retorno/'"));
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
            var filtro_retorno = jQuery("#filtro_retorno").val();
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>form/" + filtro_retorno + "/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_retorno', jQuery('#filtro_retorno').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        var filtro_retorno = jQuery("#filtro_retorno").val();
        window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>form/" + filtro_retorno + "/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        var filtro_retorno = jQuery("#filtro_retorno").val();
        window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>view/" + filtro_retorno + "/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Comentário?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>exec.php", {acao: 'del', com_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
