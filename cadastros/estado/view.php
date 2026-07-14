<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("ESTADO");
GF::import(array("estado"));
    
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Estados", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Estados", true);
$header->addMenu("ESTADO", "Visualização de Estados", "Visualize as informações desse Estado do sistema");$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$estado = new Estado();
$estado->setEst_cha_sigla($_id);
$estadoDao = new EstadoDao();
$estado = $estadoDao->selectById($estado);
if (is_null($estado->getEst_cha_sigla())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Estado',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "est_cha_sigla", false, array("value" => $estado->getEst_cha_sigla()));
    $arr = array();
	$arr['Sigla'] = formataDadoVazio($estado->getEst_cha_sigla());
	$arr['Descrição'] = formataDadoVazio($estado->getEst_var_descricao());
	$arr['Status'] = '<span class="label label-sm label-' . labelStatus($estado->getEst_cha_status()) . '  label-white middle">' . $estado->getEst_cha_status_format() . '</span>';
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("ESTADO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("ESTADO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>form/" + jQuery("#est_cha_sigla").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse estado?", "__calbackExcluir('" + jQuery("#est_cha_sigla").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/estado/'; ?>exec.php", {acao: 'del', est_cha_sigla: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/estado/'; ?>';", "");
    }
</script>
