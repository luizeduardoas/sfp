<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

$form = new GForm();

if (isset($_GET["term"])) {
    $json = "";
    $mysql = new GDbMysql();
    $mysql->execute("SELECT cas_int_codigo,cas_var_titulo FROM caso cas WHERE LOWER(cas.cas_var_titulo) LIKE LOWER(?)", array("s", "%" . str_replace(' ', '%', $_GET["term"]) . "%"));
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $json .= '{"id":"' . $mysql->res["cas_int_codigo"] . '", "value": "' . $mysql->res["cas_var_titulo"] . '", "identificador": "' . $mysql->res["cas_int_codigo"] . '"},';
        }
        echo '[' . substr($json, 0, -1) . ']';
    }
    $mysql->close();
} elseif (isset($_POST["id"])) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT cas_int_codigo,cas_var_titulo FROM caso cas WHERE cas_int_codigo = ?", array("i", $_POST["id"]));
    if ($mysql->fetch()) {
        echo '{"id":"' . $mysql->res["cas_int_codigo"] . '", "value": "' . $mysql->res["cas_var_titulo"] . '", "identificador": "' . $mysql->res["cas_int_codigo"] . '"}';
    }
    $mysql->close();
} else {

    $header = new GHeader("Casos");
    $header->show(true);
    /* -------------------------------------------------------------------------- */

    $campo = $_GET["campo"];

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $html .= gerarCabecalho(array(
        'tipo' => 'frame',
        'titulo' => 'Listagem de Casos',
        'id' => 'lista',
        'botaoNovo' => false,
        'botaoAtualizar' => true,
        'export' => false,
        'filtro' => $filtro
    ));
    $colunas = array(
        array("titulo" => "Código", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "Título", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Status", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Prescrição", "largura" => "100px", "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/caso/loadLista.php', false, $colunas, false, 10);
    $html .= gerarRodape(array('tipo' => 'full', 'btn_voltar' => false));
    // </editor-fold>
    echo $html;

    /* -------------------------------------------------------------------------- */
    $footer = new GFooter();
    $footer->show(true);

    echo gerarScriptStyleLista($campo);
}
?>