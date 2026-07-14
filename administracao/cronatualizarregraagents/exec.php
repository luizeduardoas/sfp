<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CRONATUALIZARREGRAAGENTS");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Administração >> Cron de Atualização de Regras de Users Agents", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cron de Atualização de Regras de Users Agents", true);
$header->addMenu("CRONATUALIZARREGRAAGENTS", "Cron de Atualização de Regras de Users Agents", "Execute Cron de Atualização de Regras de Users Agents");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

include_once(__DIR__ . "/../../crons/cronAtualizarRegraAgents.php");

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>