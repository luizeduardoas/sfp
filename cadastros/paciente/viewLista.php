<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("PACIENTE");
GF::import(array("paciente"));

$header = new GHeader("Cadastros >> Pacientes", true);
$header->addMenu("PACIENTE", "Visualização de Paciente", "Visualize as informações desse Paciente do sistema");
$header->show(getIframe());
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
    $html .= gerarCamposVisualizacao(array(
        'Código' => $paciente->getPac_int_codigo(),
        'CPF' => formataNvl2($paciente->getPac_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Paciente" href="' . URL_SYS . 'cadastros/paciente/view/' . $paciente->getPac_int_codigo() . getIframe() . '">' . $paciente->getPac_var_cpf() . '</a>'),
        'Nome' => $paciente->getPac_var_nome(),
        'Sexo' => formataDadoVazio($paciente->getPac_cha_sexo_format()),
        'Idade' => formataDadoVazio($paciente->getPac_int_idade())
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
