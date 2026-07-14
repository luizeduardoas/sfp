<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICAMENTO");
GF::import(array("medicamento"));

$header = new GHeader("Cadastros >> Medicamentos", true);
$header->addMenu("MEDICAMENTO", "Visualização de Medicamento", "Visualize as informações desse Medicamento do sistema");
$header->show(getIframe());
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_id);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectById($medicamento);
if (is_null($medicamento->getMed_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Medicamento',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $medicamento->getMed_int_codigo()));
    $html .= gerarCamposVisualizacao(array(
        'Código' => $medicamento->getMed_int_codigo(),
        'EAN' => formataNvl2($medicamento->getMed_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Medicamento" href="' . URL_SYS . 'cadastros/medicamento/view/' . $medicamento->getMed_int_codigo() . getIframe() . '">' . $medicamento->getMed_var_ean() . '</a>'),
        'Nome' => $medicamento->getMed_var_nome(),
        'Princípio Ativo' => $medicamento->getPrincipio()->getPri_var_descricao()
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
