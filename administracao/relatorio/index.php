<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("RELATORIO");
GF::import(array("relatorio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Administracao >> Relatórios", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Administracao >> Relatórios", true);
$header->addMenu("RELATORIO", "Listagem de Relatórios", "Visualize, insira, altere e exclua os Relatórios do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Relatórios',
    'id' => 'lista',
    'botaoNovo' => true,
    'botaoNovoPermissao' => 'RELATORIO_INS',
    'filtro' => $filtro,
    'botaoAtualizar' => true
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "Título", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Query", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Permissão", "largura" => false, "ordem" => true, "visivel" => false, "classe" => "left"),
    array("titulo" => "Projeções", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Status", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "", "largura" => "110px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'administracao/relatorio/load.php', $filtros, $colunas, false, 25, false, true, false);
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>
echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>

<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosenInline);
        jQuery("#btn_novo").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            dt_dados.ajax.reload();
        });
        jQuery("#btn_atualizar").click(function () {
            dt_dados.ajax.reload();
        });
    });

    function __filtros(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>filtro/" + codigo + "/";
    }

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Relatório?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/'; ?>exec.php", {acao: 'del', rel_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
