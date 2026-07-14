<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("RETORNO");
GF::import(array("retorno"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Retornos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Retornos", true);
$header->addMenu("RETORNO", "Visualização de Retornos", "Visualize as informações desse Retorno do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$retorno = new Retorno();
$retorno->setRet_cha_codigo($_id);
$retornoDao = new RetornoDao();
$retorno = $retornoDao->selectById($retorno);
if (is_null($retorno->getRet_cha_codigo())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Retorno',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "ret_cha_codigo", false, array("value" => $retorno->getRet_cha_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($retorno->getRet_cha_codigo());
    $arr['Descrição'] = formataDadoVazio($retorno->getRet_var_descricao());
    $arr['Vídeo'] = formataIframe($retorno->getRet_var_video());
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("RETORNO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("RETORNO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/'; ?>form/" + jQuery("#ret_cha_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse retorno?", "__calbackExcluir('" + jQuery("#ret_cha_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/'; ?>exec.php", {acao: 'del', ret_cha_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/retorno/'; ?>';", "");
    }
</script>
