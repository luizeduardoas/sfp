<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("ALUNO");
GF::import(array("aluno"));

$header = new GHeader("Cadastros >> Alunos", true);
$header->addMenu("ALUNO", "Visualização de Aluno", "Visualize as informações desse Aluno do sistema");
$header->show(getIframe());
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$aluno = new Aluno();
$aluno->setAlu_int_codigo($_id);
$alunoDao = new AlunoDao();
$aluno = $alunoDao->selectById($aluno);
if (is_null($aluno->getAlu_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Aluno',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "alu_int_codigo", false, array("value" => $aluno->getAlu_int_codigo()));
    $html .= gerarCamposVisualizacao(array(
        'Código' => $aluno->getAlu_int_codigo(),
        'Nome' => $aluno->getAlu_var_nome(),
        'Estado' => formataNvl2($aluno->getEstado()->getEst_var_descricao(), '-', '<a data-toggle="tooltip" title="Visualizar esse Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $aluno->getEstado()->getEst_cha_sigla() . getIframe() . '">' . $aluno->getEstado()->getEst_var_descricao() . '</a>')
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
