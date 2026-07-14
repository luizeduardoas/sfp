<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CASO");
GF::import(array("caso", "paciente", "medico"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Casos", true);
$header->addMenu("CASO", "Visualização de Casos", "Visualize as informações desse Caso do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$caso = new Caso();
$caso->setCas_int_codigo($_id);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if (is_null($caso->getCas_var_titulo())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Caso',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "cas_int_codigo", false, array("value" => $caso->getCas_int_codigo()));
    $arr = array();
    $arr['Código'] = formataCodigoCaso($caso->getCas_int_codigo());
    if (GSecurity::verificarPermissao("PACIENTE", false))
        $arr['Paciente'] = '<a data-toggle="tooltip" title="Visualizar Paciente" href="' . URL_SYS . 'cadastros/paciente/view/' . $caso->getPaciente()->getPac_int_codigo() . '">' . $caso->getPaciente()->getDescricao() . '</a>';
    else
        $arr['Paciente'] = $caso->getPaciente()->getDescricao();
    if (GSecurity::verificarPermissao("MEDICO", false))
        $arr['Médico'] = '<a data-toggle="tooltip" title="Visualizar Médico" href="' . URL_SYS . 'cadastros/medico/view/' . $caso->getMedico()->getMed_int_codigo() . '">' . $caso->getMedico()->getDescricao() . '</a>';
    else
        $arr['Médico'] = $caso->getMedico()->getDescricao();
    $arr['Título'] = formataDadoVazio($caso->getCas_var_titulo());
    $arr['Status'] = '<span class="label label-sm label-' . labelStatus($caso->getCas_cha_status()) . '  label-white middle">' . $caso->getCas_cha_status_format() . '</span>';
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("MEDICAMENTOCASO_UPD", false)) {
        $arrayBotoes["btn_medicamentos"] = "Medicamentos";
    }
    if (GSecurity::verificarPermissao("CASO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("CASO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>form/" + jQuery("#cas_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse caso?", "__calbackExcluir('" + jQuery("#cas_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>";
        });
        jQuery("#btn_medicamentos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>" + jQuery("#cas_int_codigo").val();
        });

        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/'; ?>exec.php", {acao: 'del', cas_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'gerenciamento/caso/'; ?>';", "");
    }
</script>
