<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CASO");
GF::import(array("caso"));

$header = new GHeader("Cadastros >> Casos", true);
$header->addMenu("CASO", "Visualização de Caso", "Visualize as informações desse Caso do sistema");
$header->show(getIframe());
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
    $html .= gerarCamposVisualizacao(array(
        'Código' => formataCodigoCaso($caso->getCas_int_codigo()),
        'Paciente' => formataNvl2($caso->getPaciente()->getPac_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Paciente" href="' . URL_SYS . 'cadastros/paciente/view/' . $caso->getPaciente()->getPac_int_codigo() . getIframe() . '">' . $caso->getPaciente()->getDescricao(true) . '</a>'),
        'Médico' => formataNvl2($caso->getMedico()->getMed_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Médico" href="' . URL_SYS . 'cadastros/medico/view/' . $caso->getMedico()->getMed_int_codigo() . getIframe() . '">' . $caso->getMedico()->getDescricao(true) . '</a>'),
        'Título' => $caso->getCas_var_titulo(),
        'Status' => '<span class="label label-sm label-' . labelStatus($caso->getCas_cha_status()) . ' label-white middle"> ' . $caso->getCas_cha_status_format() . '</span>',
        'Data Prescrição' => $caso->getCas_dat_prescricao_format()
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
