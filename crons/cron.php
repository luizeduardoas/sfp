<?php

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

$header = new GHeader("Crons", false);
$header->show(true, null);
/* -------------------------------------------------------------------------- */

include_once("cronAgents.php");

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
?>