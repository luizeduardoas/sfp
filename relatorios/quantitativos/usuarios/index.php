<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("QUANTITATIVOSUSUARIOS");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Relatórios >> Quantitativos", URL_SYS . 'relatorios/quantitativos/', 1);
$breadcrumb->add("Usuários", URL_SYS . 'relatorios/quantitativos/usuarios/', 2);

$header = new GHeader("Relatório de Quantitativo de Usuários", true);
$header->addMenu("QUANTITATIVOSUSUARIOS", "Relatório de Quantitativo de Usuários", "Visualize os Quantitativo das Usuários do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$html = '';

// <editor-fold desc="Lista">
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Relatório de Quantitativos de Usuários',
    'id' => 'lista',
    'botaoNovo' => false,
    'export' => false,
    'botaoExcel' => true,
    'botaoAtualizar' => true,
    'filtro' => $filtro,
    'botaoAtualizar' => true,
    'botaoExcel' => true
        ));
$html .= '<div id="dt_dados_limpa" class="dataTables_wrapper"></div>';
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>

echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_atualizar").click(function () {
            atualizar();
        });
        atualizar();
        jQuery("#btn_excel").click(function () {
            window.open("<?php echo URL_SYS . 'relatorios/quantitativos/'; ?>usuarios/excel/");
        });
    });
    function atualizar() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'relatorios/quantitativos/usuarios/load.php'; ?>", false, "#dt_dados_limpa");
    }
</script>