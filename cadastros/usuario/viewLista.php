<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("USUARIO");
GF::import(array("usuario", "usuario"));

$header = new GHeader("Cadastros >> Usuários", true);
$header->addMenu("USUARIO", "Visualização de Usuário", "Visualize as informações desse Usuário do sistema");
$header->show(getIframe());
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$usuario = new Usuario();
$usuario->setUsu_int_codigo($_id);
$usuarioDao = new UsuarioDao();
$usuario = $usuarioDao->selectById($usuario);
if (is_null($usuario->getUsu_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Usuário',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "usu_int_codigo", false, array("value" => $usuario->getUsu_int_codigo()));
    $html .= gerarCamposVisualizacao(array(
        'Código' => $usuario->getUsu_int_codigo(),
        'Usuário' => formataNvl2($usuario->getUsu_int_codigo(), '-', '<a data-toggle="tooltip" title="Visualizar esse Usuário" href="' . URL_SYS . 'cadastros/usuario/view/' . $usuario->getUsu_int_codigo() . getIframe() . '">' . $usuario->getUsu_var_identificador() . '</a>'),
        'Nome' => $usuario->getUsu_var_nome(),
        'Email' => formataDadoVazio($usuario->getUsu_var_email())
    ));

    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(getIframe());
?>
