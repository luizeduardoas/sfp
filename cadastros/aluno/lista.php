<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

$form = new GForm();

if (isset($_GET["term"])) {
    $json = "";
    $mysql = new GDbMysql();
    $mysql->execute("SELECT alu_int_codigo,alu_var_nome FROM aluno alu WHERE LOWER(alu.alu_var_nome) LIKE LOWER(?) ", array("s", "%" . str_replace(' ', '%', $_GET["term"]) . "%"));
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $json .= '{"id":"' . $mysql->res["alu_int_codigo"] . '", "value": "' . $mysql->res["alu_var_nome"] . '", "identificador": "' . $mysql->res["alu_int_codigo"] . '"},';
        }
        echo '[' . substr($json, 0, -1) . ']';
    }
    $mysql->close();
} elseif (isset($_POST["id"])) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT alu_int_codigo,alu_var_nome FROM aluno alu WHERE alu_int_codigo = ? ", array("s", $_POST["id"]));
    if ($mysql->fetch()) {
        echo '{"id":"' . $mysql->res["alu_int_codigo"] . '", "value": "' . $mysql->res["alu_var_nome"] . '", "identificador": "' . $mysql->res["alu_int_codigo"] . '"}';
    }
    $mysql->close();
} else {

    $header = new GHeader("Alunos");
    $header->show(true);
    /* -------------------------------------------------------------------------- */

    $campo = $_GET["campo"];

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $html .= gerarCabecalho(array(
        'tipo' => 'frame',
        'titulo' => 'Listagem de Alunos',
        'id' => 'lista',
        'botaoNovo' => false,
        'botaoAtualizar' => true,
        'export' => false,
        'filtro' => $filtro
    ));
    $colunas = array(
        array("titulo" => "Código", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Estado", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/aluno/loadLista.php', false, $colunas, false, 10);
    $html .= gerarRodape(array('tipo' => 'full', 'btn_voltar' => false));
    // </editor-fold>
    echo $html;

    /* -------------------------------------------------------------------------- */
    $footer = new GFooter();
    $footer->show(true);

    echo gerarScriptStyleLista($campo);
}
?>