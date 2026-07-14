<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

$form = new GForm();

if (isset($_GET["term"])) {
    $json = "";
    $mysql = new GDbMysql();
    $mysql->execute("SELECT pac_int_codigo,pac_var_cpf,pac_var_nome FROM paciente pac WHERE LOWER(pac.pac_var_nome) LIKE LOWER(?)", array("s", "%" . str_replace(' ', '%', $_GET["term"]) . "%"));
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $json .= '{"id":"' . $mysql->res["pac_int_codigo"] . '", "value": "' . $mysql->res["pac_var_nome"] . '", "identificador": "' . $mysql->res["pac_var_cpf"] . '"},';
        }
        echo '[' . substr($json, 0, -1) . ']';
    }
    $mysql->close();
} elseif (isset($_POST["id"])) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT pac_int_codigo,pac_var_cpf,pac_var_nome FROM paciente pac WHERE pac_var_cpf = ?", array("s", $_POST["id"]));
    if ($mysql->fetch()) {
        echo '{"id":"' . $mysql->res["pac_int_codigo"] . '", "value": "' . $mysql->res["pac_var_nome"] . '", "identificador": "' . $mysql->res["pac_var_cpf"] . '"}';
    }
    $mysql->close();
} else {

    $header = new GHeader("Pacientes");
    $header->show(true);
    /* -------------------------------------------------------------------------- */

    $campo = $_GET["campo"];

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $html .= gerarCabecalho(array(
        'tipo' => 'frame',
        'titulo' => 'Listagem de Pacientes',
        'id' => 'lista',
        'botaoNovo' => false,
        'botaoAtualizar' => true,
        'export' => false,
        'filtro' => $filtro
    ));
    $colunas = array(
        array("titulo" => "CPF", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Sexo", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "Idade", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "Status", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/paciente/loadLista.php', false, $colunas, false, 10);
    $html .= gerarRodape(array('tipo' => 'full', 'btn_voltar' => false));
    // </editor-fold>
    echo $html;

    /* -------------------------------------------------------------------------- */
    $footer = new GFooter();
    $footer->show(true);

    echo gerarScriptStyleLista($campo);
}
?>