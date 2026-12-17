<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICO");
GF::import(array("medico"));

$header = new GHeader("Cadastros >> Médicos", true);
$header->addMenu("MEDICO", "Visualização de Médico", "Visualize as informações desse Médico do sistema");
$header->show(getIframe());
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
        'titulo' => 'Visualização de Médico',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $medico->getMed_int_codigo()));
    $html .= gerarCamposVisualizacao(array(
        'Código' => $medico->getMed_int_codigo(),
        'CRM' => formataNvl2($medico->getMed_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Médico" href="' . URL_SYS . 'cadastros/medico/view/' . $medico->getMed_int_codigo() . getIframe() . '">' . $medico->getMed_var_crm() . '</a>'),
        'UF do CRM' => formataDadoVazio($medico->getMed_cha_uf()),
        'Nome' => $medico->getMed_var_nome()
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
