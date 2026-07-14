<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("COMENTARIO");
GF::import(array("comentario", "retorno"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Retornos", URL_SYS . 'cadastros/retorno/', 1);
$breadcrumb->add("Comentários", URL_SYS . 'cadastros/retorno/comentario/' . $_id, 2);
$breadcrumb->add("Visualização", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Retornos >> Comentários", true);
$header->addMenu("RETORNO", "Visualização de Comentários dos Retornos", "Visualize as informações desse Comentário do Retorno do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$retorno = new Retorno();
$retorno->setRet_cha_codigo($_id);
$retornoDao = new RetornoDao();
$retorno = $retornoDao->selectById($retorno);
if (is_null($retorno->getRet_var_descricao())) {
    echo carregarPagina500();
} else {

    $form = new GForm();
    $html = '';

    global $__array;
    $comentario = new Comentario();
    $comentario->setCom_int_codigo($__array[5]);
    $comentarioDao = new ComentarioDao();
    $comentario = $comentarioDao->selectById($comentario);
    if (is_null($comentario->getCom_var_descricao())) {
        echo carregarPagina500();
    } else {
        $html .= gerarCabecalho(array(
            'tipo' => 'box',
            'titulo' => 'Visualização de Comentário',
            'id' => 'visualizacao',
            'col' => 10,
            'fa' => 'eye'
        ));
        $html .= $form->open("form");
        $html .= $form->addInput("hidden", "com_int_codigo", false, array("value" => $comentario->getCom_int_codigo()));
        $html .= $form->addInput("hidden", "ret_cha_codigo", false, array("value" => $retorno->getRet_cha_codigo()));
        $arr = array();
//        $arr['Código'] = formataDadoVazio($comentario->getCom_int_codigo());
        if (GSecurity::verificarPermissao("RETORNO", false))
            $arr['Retorno'] = '<a data-toggle="tooltip" title="Visualizar Retorno" href="' . URL_SYS . 'cadastros/retorno/view/' . $comentario->getRetorno()->getRet_cha_codigo() . '">' . $comentario->getRetorno()->getDescricao(true) . '</a>';
        else
            $arr['Retorno'] = $comentario->getRetorno()->getDescricao(true);
        $arr['Descrição'] = formataDadoVazio($comentario->getCom_var_descricao());

        $arr['Vídeo'] = formataIframe($comentario->getCom_var_video());
        $html .= gerarCamposVisualizacao($arr);
        $arrayBotoes = array();
        $arrayBotoes["btn_todos"] = "Ver Todos";
        if (GSecurity::verificarPermissao("COMENTARIO_UPD", false)) {
            $arrayBotoes["btn_alterar"] = "Alterar";
        }
        if (GSecurity::verificarPermissao("COMENTARIO_DEL", false)) {
            $arrayBotoes["btn_excluir"] = "Excluir";
        }
        $arrayBotoes["btn_voltar"] = "Voltar";

        $html .= carregarBotoes($arrayBotoes);
        $html .= $form->close();
        $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

        echo $html;
    }
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_alterar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            var ret_cha_codigo = jQuery("#ret_cha_codigo").val();
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>form/" + ret_cha_codigo + "/" + jQuery("#com_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse comentario?", "__calbackExcluir('" + jQuery("#com_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/retorno/comentario/' . $retorno->getRet_cha_codigo() . '/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/retorno/comentario/'; ?>exec.php", {acao: 'del', com_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/retorno/comentario/' . $retorno->getRet_cha_codigo() . '/'; ?>';", "");
    }
</script>
