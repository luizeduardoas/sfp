<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

$form = new GForm();

if (isset($_GET["term"])) {
    $json = "";
    $mysql = new GDbMysql();
    $mysql->execute("SELECT med_int_codigo,med_var_crm,med_var_nome FROM medico med WHERE LOWER(med.med_var_nome) LIKE LOWER(?)", array("s", "%" . str_replace(' ', '%', $_GET["term"]) . "%"));
    if ($mysql->numRows()) {
        while ($mysql->fetch()) {
            $json .= '{"id":"' . $mysql->res["med_int_codigo"] . '", "value": "' . $mysql->res["med_var_nome"] . '", "identificador": "' . $mysql->res["med_var_crm"] . '"},';
        }
        echo '[' . substr($json, 0, -1) . ']';
    }
    $mysql->close();
} elseif (isset($_POST["id"])) {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT med_int_codigo,med_var_crm,med_var_nome FROM medico med WHERE med_var_crm = ?", array("s", $_POST["id"]));
    if ($mysql->fetch()) {
        echo '{"id":"' . $mysql->res["med_int_codigo"] . '", "value": "' . $mysql->res["med_var_nome"] . '", "identificador": "' . $mysql->res["med_var_crm"] . '"}';
    }
    $mysql->close();
} else {

    $header = new GHeader("Médicos");
    $header->show(true);
    /* -------------------------------------------------------------------------- */

    $campo = $_GET["campo"];

    $html = '';
    // <editor-fold desc="Lista">
    $filtro = '';
    $html .= gerarCabecalho(array(
        'tipo' => 'frame',
        'titulo' => 'Listagem de Médicos',
        'id' => 'lista',
        'botaoNovo' => false,
        'botaoAtualizar' => true,
        'export' => false,
        'filtro' => $filtro
    ));
    $colunas = array(
        array("titulo" => "CRM", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
        array("titulo" => "Status", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/medico/loadLista.php', false, $colunas, false, 10);
    $html .= gerarRodape(array('tipo' => 'full', 'btn_voltar' => false));
    // </editor-fold>
    echo $html;

    /* -------------------------------------------------------------------------- */
    $footer = new GFooter();
    $footer->show(true);

    echo gerarScriptStyleLista($campo);
}
?>