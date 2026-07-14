<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("EMAIL");
GF::import(array("emailForm"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Comunicação >> Emails", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Comunicação >> Emails", true);
$header->addMenu("EMAIL", "Visualização de Emails", "Visualize as informações desse Email do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$email = new EmailForm();
$email->setEma_int_codigo($_id);
$emailDao = new EmailFormDao();
$email = $emailDao->selectById($email);
if (is_null($email->getEma_var_nome())) {
    echo carregarPagina500();
} else {

    $email->setEma_cha_status('L');
    $emailDao->marcar($email);

    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Email',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "ema_int_codigo", false, array("value" => $email->getEma_int_codigo()));
    $arrayCampos = array();
    $arrayCampos['Código'] = $email->getEma_int_codigo();
    $arrayCampos['Data de Envio'] = $email->getEma_dti_envio_format();
    $arrayCampos['Nome'] = $email->getEma_var_nome();
    $arrayCampos['Email'] = $email->getEma_var_remetente();
    $arrayCampos['Assunto'] = $email->getEma_var_assunto();
    $arrayCampos['Contatos'] = $email->getEma_var_contatos();
    $arrayCampos['Mensagem'] = $email->getEma_txt_mensagem();
    $html .= gerarCamposVisualizacao($arrayCampos);

    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("EMAIL_DEL", false)) {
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
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse email?", "__calbackExcluir('" + jQuery("#ema_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'comunicacao/email/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'comunicacao/email/'; ?>exec.php", {acao: 'del', ema_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'comunicacao/email/'; ?>';", "");
    }
</script>
