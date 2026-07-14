<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

$form = new GForm();

if (isset($_GET["term"])) {
    $json = "";
    $mysql = new GDbMysql();
    $mysql->execute("SELECT med_int_codigo,med_var_ean,med_var_nome FROM medicamento med WHERE LOWER(med.med_var_nome) LIKE LOWER(?)", array("s", "%" . str_replace(' ', '%', $_GET["term"]) . "%"));
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $json .= '{"id":"' . $mysql->res["med_int_codigo"] . '", "value": "' . $mysql->res["med_var_nome"] . '", "identificador": "' . $mysql->res["med_var_ean"] . '"},';
        }
        echo '[' . substr($json, 0, -1) . ']';
    }
    $mysql->close();
} elseif (isset($_POST["id"])) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT med_int_codigo,med_var_ean,med_var_nome FROM medicamento med WHERE med_var_ean = ?", array("s", $_POST["id"]));
    if ($mysql->fetch()) {
        echo '{"id":"' . $mysql->res["med_int_codigo"] . '", "value": "' . $mysql->res["med_var_nome"] . '", "identificador": "' . $mysql->res["med_var_ean"] . '"}';
    }
    $mysql->close();
} else {

    $header = new GHeader("Médicamentos");
    $header->show(true);
    /* -------------------------------------------------------------------------- */

    $campo = $_GET["campo"];

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $html .= gerarCabecalho(array(
        'tipo' => 'frame',
        'titulo' => 'Listagem de Médicamentos',
        'id' => 'lista',
        'botaoNovo' => false,
        'botaoAtualizar' => true,
        'export' => false,
        'filtro' => $filtro
    ));
    $colunas = array(
        array("titulo" => "EAN", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Princípio Ativo", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/medicamento/loadLista.php', false, $colunas, false, 10);
    $html .= gerarRodape(array('tipo' => 'full', 'btn_voltar' => false));
    // </editor-fold>
    echo $html;

    /* -------------------------------------------------------------------------- */
    $footer = new GFooter();
    $footer->show(true);

    echo gerarScriptStyleLista($campo);
}
?>