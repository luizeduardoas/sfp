<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CRONAGENTS");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Administração >>Cron de Atualização com Inserção de Users Agents", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cron de Atualização com Inserção de Users Agents", true);
$header->addMenu("CRONAGENTS", "Cron de Atualização com Inserção de Users Agents", "Execute Cron de Atualização com Inserção de Users Agents");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

include_once(__DIR__ . "/../../crons/cronAgents.php");

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>