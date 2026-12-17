<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICO");
GF::import(array("medico"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Médicos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Médicos", true);
$header->addMenu("MEDICO", "Visualização de Médicos", "Visualize as informações desse Medico do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$medico = new Medico();
$medico->setMed_int_codigo($_id);
$medicoDao = new MedicoDao();
$medico = $medicoDao->selectById($medico);
if (is_null($medico->getMed_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Medico',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $medico->getMed_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($medico->getMed_int_codigo());
    $arr['Nome'] = formataDadoVazio($medico->getMed_var_nome());
    $arr['CRM'] = formataDadoVazio($medico->getMed_var_crm());
    $arr['UF do CRM'] = formataDadoVazio($medico->getMed_cha_uf());
    $arr['Status'] = '<span class="label label-sm label-' . labelStatus($medico->getMed_cha_status()) . '  label-white middle">' . $medico->getMed_cha_status_format() . '</span>';
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("MEDICO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("MEDICO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/medico/'; ?>form/" + jQuery("#med_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse medico?", "__calbackExcluir('" + jQuery("#med_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/medico/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/medico/'; ?>exec.php", {acao: 'del', med_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/medico/'; ?>';", "");
    }
</script>
