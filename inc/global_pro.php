<?php

/* ==========================================================================
 * Constantes específicas do ambiente de PRODUÇÃO
 * Carregado por inc/global.php quando o host NÃO é localhost/lueli-dell.
 * ========================================================================== */

// <editor-fold desc="Servidor">
/* SERVIDOR char ['D', 'H', 'P'] */
define('SERVIDOR', (isset($_SESSION['debug']) ? 'D' : 'P'));
define('URL_SYS', 'https://simuladorfarmapop.com.br/');
//define('URL_SYS', 'http://51.222.98.208/');
define('ROOT_SYS', '/var/www/html/');
define('ROOT_VAR', '/var/www/');
// </editor-fold>

// <editor-fold desc="Banco de Dados">
//define('MYSQL_HOST', 'sfp.cgabhcdeaaoq.us-east-1.rds.amazonaws.com');
//define('MYSQL_HOST', 'simulador-fp.cgabhcdeaaoq.us-east-1.rds.amazonaws.com');
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'sfp');
define('MYSQL_PASS', 'S1sF4rP0p!');
define('MYSQL_BASE', 'sfp');
define('MYSQL_CHARSET', 'utf8');
// </editor-fold>

// <editor-fold desc="SMTP">
define('SYS_USUARIO_SMTP', 'gn3solutions@outlook.com');
define('SYS_SENHA_SMTP', 'Luiz2308!');
define('SYS_HOST_SMTP', 'smtp-mail.outlook.com');
define('SYS_PORTA_SMTP', '587');
define('SYS_AUTENTICACAO_SMTP', 'tls');
define('SYS_SANDBOX_SMTP', 'F');
// </editor-fold>
