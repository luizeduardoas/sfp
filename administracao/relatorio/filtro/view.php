<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("FILTRO");
GF::import(array("filtro", "relatorio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Administracao >> Filtros dos Relatórios", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Administracao >> Filtros dos Relatórios", true);
$header->addMenu("FILTRO", "Visualização de Filtros dos Relatórios", "Visualize as informações desse Filtro do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$filtro = new Filtro();
$filtro->setFil_int_codigo($_id);
$filtroDao = new FiltroDao();
$filtro = $filtroDao->selectById($filtro);
if (is_null($filtro->getFil_var_identificador())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Filtro',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "fil_int_codigo", false, array("value" => $filtro->getFil_int_codigo()));
    $arrayCampos = array();
    $arrayCampos['Código'] = $filtro->getFil_int_codigo();
    if (GSecurity::verificarPermissao("RELATORIO", false))
        $arrayCampos['Relatório'] = '<a data-toggle="tooltip" title="Visualizar relatório" href="' . URL_SYS . 'cadastros/relatorio/view/' . $filtro->getRelatorio()->getRel_int_codigo() . '">' . $filtro->getRelatorio()->getDescricao() . '</a>';
    else
        $arrayCampos['Relatório'] = $filtro->getRelatorio()->getDescricao();
    $arrayCampos['Identificador'] = $filtro->getFil_var_identificador();
    $arrayCampos['Título'] = $filtro->getFil_var_titulo();
    $arrayCampos['Tipo'] = $filtro->getFil_cha_tipo_format();
    $arrayCampos['Tamanho'] = $filtro->getFil_int_tamanho();
    $arrayCampos['Ordem'] = $filtro->getFil_int_ordem();
    $arrayCampos['Valores'] = $filtro->getFil_txt_valores();
    $arrayCampos['Default'] = $filtro->getFil_var_default();
    $html .= gerarCamposVisualizacao($arrayCampos);

    $arrayBotoes = array();
    if (GSecurity::verificarPermissao("FILTRO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("FILTRO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>form/" + jQuery("#fil_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse filtro?", "__calbackExcluir('" + jQuery("#fil_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'administracao/relatorio/filtro/'; ?>exec.php", {acao: 'del', fil_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'administracao/filtro/'; ?>';", "");
    }
</script>
