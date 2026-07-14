<?php

/* ==========================================================================
 * Constantes específicas do ambiente de DESENVOLVIMENTO
 * Carregado por inc/global.php quando o host é localhost/lueli-dell.
 * ========================================================================== */

// <editor-fold desc="Servidor">
/* SERVIDOR char ['D', 'H', 'P'] */
define('SERVIDOR', 'D');
define('URL_SYS', 'http://lueli-dell/sfp/');
define('ROOT_SYS', 'C:/xampp/htdocs/sfp/');
define('ROOT_VAR', 'C:/xampp/htdocs/');
// </editor-fold>

// <editor-fold desc="Banco de Dados">
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'root');
define('MYSQL_PASS', '');
define('MYSQL_BASE', 'sfp');
define('MYSQL_CHARSET', 'utf8');
// </editor-fold>

// <editor-fold desc="SMTP">
define('SYS_USUARIO_SMTP', 'gn3solutions@outlook.com');
define('SYS_SENHA_SMTP', 'Luiz2308!');
define('SYS_HOST_SMTP', 'smtp-mail.outlook.com');
define('SYS_PORTA_SMTP', '587');
define('SYS_AUTENTICACAO_SMTP', 'tls');
define('SYS_SANDBOX_SMTP', 'V');
// </editor-fold>
