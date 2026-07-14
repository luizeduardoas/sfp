<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("PACIENTE");
GF::import(array("paciente"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Pacientes", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Pacientes", true);
$header->addMenu("PACIENTE", "Visualização de Pacientes", "Visualize as informações desse Paciente do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$paciente = new Paciente();
$paciente->setPac_int_codigo($_id);
$pacienteDao = new PacienteDao();
$paciente = $pacienteDao->selectById($paciente);
if (is_null($paciente->getPac_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Paciente',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "pac_int_codigo", false, array("value" => $paciente->getPac_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($paciente->getPac_int_codigo());
    $arr['Nome'] = formataDadoVazio($paciente->getPac_var_nome());
    $arr['CPF'] = formataDadoVazio($paciente->getPac_var_cpf());
    $arr['Sexo'] = formataDadoVazio($paciente->getPac_cha_sexo_format());
    $arr['Idade'] = formataDadoVazio($paciente->getPac_int_idade());
    $arr['Status'] = '<span class="label label-sm label-' . labelStatus($paciente->getPac_cha_status()) . '  label-white middle">' . $paciente->getPac_cha_status_format() . '</span>';
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("PACIENTE_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("PACIENTE_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>form/" + jQuery("#pac_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse paciente?", "__calbackExcluir('" + jQuery("#pac_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/paciente/'; ?>exec.php", {acao: 'del', pac_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/paciente/'; ?>';", "");
    }
</script>
