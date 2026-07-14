<?php

global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

echo '<pre>';
var_dump(date_default_timezone_get());
echo '</pre>';
echo '<pre>';
var_dump(ini_get("date.timezone"));
echo '</pre>';

echo '<pre>';
var_dump(date("d/m/Y H:i"));
echo '</pre>';
$_SESSION['debug'] = true;

echo '<pre>';
var_dump(ini_get("session.gc_maxlifetime"));
echo '</pre>';

phpinfo();
?>