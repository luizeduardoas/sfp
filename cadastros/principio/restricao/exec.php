<?php

require_once("../../../inc/global.php");

try {
    $mysql = new GDbMysql();
    $mysql->autoCommit(false);
    $mysql->execute("DELETE FROM restricao_principio WHERE pri_int_codigo = ?;", array("i", $_POST["pri_int_codigo"]), false);
    if ($_POST["restricoes"] != '') {
        foreach ($_POST["restricoes"] as $restricao) {
            $mysql->execute("INSERT INTO restricao_principio (pri_int_codigo, pri_int_codigo_restrito) VALUES (?, ?);", array("ii", $_POST["pri_int_codigo"], $restricao), false);
        }
    }
    $mysql->commit();

    $return["status"] = true;
    $return["msg"] = 'Restrições de Princípios Ativos atualizadas com sucesso!';
    if ($return["status"]) {
        salvarEvento('S', $return["msg"], json_encode($_POST["restricoes"], JSON_UNESCAPED_UNICODE));
    } else {
        salvarEvento('A', $return["msg"], json_encode($_POST["restricoes"], JSON_UNESCAPED_UNICODE));
    }
} catch (GDbException $e) {
    $mysql->rollback();
    $return["status"] = false;
    $return["msg"] = 'Não foi possível atualizar essas restrições de Princípios Ativos!<div style="display:none;">' . $e->getError() . '</div>';
    salvarEvento('E', $e->getErrorLog(), json_encode($_POST["restricoes"], JSON_UNESCAPED_UNICODE));
}
$mysql->close();
echo json_encode($return);
?>