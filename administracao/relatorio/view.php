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
$header->addMenu("RELATORIO", "Visualização de Relatórios", "Visualize as informações desse Relatorio do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$relatorio = new Relatorio();
$relatorio->setRel_int_codigo($_id);
$relatorioDao = new RelatorioDao();
$relatorio = $relatorioDao->selectById($relatorio);
if (is_null($relatorio->getRel_var_titulo())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Relatório',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "rel_int_codigo", false, array("value" => $relatorio->getRel_int_codigo()));
    $arrayCampos = array();
    $arrayCampos['Código'] = $relatorio->getRel_int_codigo();
    $arrayCampos['Título'] = $relatorio->getRel_var_titulo();
    $arrayCampos['Query'] = $relatorio->getRel_txt_query();
    $arrayCampos['Permissão'] = $relatorio->getRel_var_permissao();
    $arrayCampos['Projeções'] = $relatorio->getRel_txt_projecoes();
    $arrayCampos['Status'] = $relatorio->getRel_cha_status_format();
    $html .= gerarCamposVisualizacao($arrayCampos);

    $arrayBotoes = array();
    if (GSecurity::verificarPermissao("RELATORIO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("RELATORIO_DEL", false)) {
        $arrayBotoes["btn_excluir"] = "Excluir";
    }
    $arrayBotoes["btn_voltar"] = "Voltar";

    $html .= carregarBotoes($arrayBotoes);
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_alterar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>form/" + jQuery("#rel_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse relatorio?", "__calbackExcluir('" + jQuery("#rel_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/'; ?>exec.php", {acao: 'del', rel_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'administracao/relatorio/'; ?>';", "");
    }
</script>
