<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("MEDICAMENTOCASO");
GF::import(array("medicamentoCaso", "medicamento", "caso"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", URL_SYS . 'gerenciamento/caso/', 1);
$breadcrumb->add("Medicamentos dos Casos", URL_SYS . 'gerenciamento/caso/medicamento/' . $_id, 2);
$breadcrumb->add("Visualização", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Gerenciamento >> Casos >> Medicamentos dos Casos", true);
$header->addMenu("CASO", "Visualização de Medicamentos dos Casos", "Visualize as informações desse Medicamentos dos Casos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$caso = new Caso();
$caso->setCas_int_codigo($_id);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if (is_null($caso->getCas_var_titulo())) {
    echo carregarPagina500();
} else {

    $form = new GForm();
    $html = '';

    global $__array;
    $medicamento = new Medicamento();
    $medicamento->setMed_int_codigo($__array[5]);

    $medicamentoCaso = new MedicamentoCaso();
    $medicamentoCaso->setCaso($caso);
    $medicamentoCaso->setMedicamento($medicamento);
    $medicamentoCasoDao = new MedicamentoCasoDao();
    $medicamentoCaso = $medicamentoCasoDao->selectById($medicamentoCaso);
    if (is_null($medicamentoCaso->getMc_var_posologia())) {
        echo carregarPagina500();
    } else {
        $html .= gerarCabecalho(array(
            'tipo' => 'box',
            'titulo' => 'Visualização de Medicamento do Caso',
            'id' => 'visualizacao',
            'col' => 10,
            'fa' => 'eye'
        ));
        $html .= $form->open("form");
        $html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $medicamentoCaso->getMedicamento()->getMed_int_codigo()));
        $html .= $form->addInput("hidden", "cas_int_codigo", false, array("value" => $medicamentoCaso->getCaso()->getCas_int_codigo()));
        $arr = array();
        if (GSecurity::verificarPermissao("MEDICAMENTO", false))
            $arr['Medicamento'] = '<a data-toggle="tooltip" title="Visualizar Medicamento" href="' . URL_SYS . 'gerenciamento/medicamento/view/' . $medicamentoCaso->getMedicamento()->getMed_int_codigo() . '">' . $medicamentoCaso->getMedicamento()->getDescricao(true) . '</a>';
        else
            $arr['Medicamento'] = $medicamentoCaso->getMedicamento()->getDescricao(true);
        if (GSecurity::verificarPermissao("CASO", false))
            $arr['Caso'] = '<a data-toggle="tooltip" title="Visualizar Caso" href="' . URL_SYS . 'gerenciamento/caso/view/' . $medicamentoCaso->getCaso()->getCas_int_codigo() . '">' . $medicamentoCaso->getCaso()->getDescricao() . '</a>';
        else
            $arr['Caso'] = $medicamentoCaso->getCaso()->getDescricao();
        $arr['Quantidade'] = formataDadoVazio($medicamentoCaso->getMc_int_quantidade());
        $arr['Posologia'] = formataDadoVazio($medicamentoCaso->getMc_var_posologia());
        $arr['Preço'] = formataDadoVazio($medicamentoCaso->getMc_dec_preco_format());
        $html .= gerarCamposVisualizacao($arr);
        $arrayBotoes = array();
        $arrayBotoes["btn_todos"] = "Ver Todos";
        if (GSecurity::verificarPermissao("MEDICAMENTOCASO_UPD", false)) {
            $arrayBotoes["btn_alterar"] = "Alterar";
        }
        if (GSecurity::verificarPermissao("MEDICAMENTOCASO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>form/" + jQuery("#cas_int_codigo").val() + "/" + jQuery("#med_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse medicamentoCaso?", "__calbackExcluir('" + jQuery("#med_int_codigo").val() + "', '" + jQuery("#cas_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>" + jQuery("#cas_int_codigo").val() + "/";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(med_int_codigo, cas_int_codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>exec.php", {acao: 'del', med_int_codigo: med_int_codigo, cas_int_codigo: cas_int_codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>'" + cas_int_codigo + ";", "");
    }
</script>
