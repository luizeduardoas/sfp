<?php

/* Configuracao do ambiente local em Docker (lueli-server). Montada no container como
 * /var/www/sfp-config/local.php. Nao guarda segredos: eles vem do docker/.env (fora do Git). */
define('SERVIDOR', 'D');
define('URL_SYS', rtrim(getenv('APP_URL') ?: 'http://lueli-server:8085', '/') . '/');
define('ROOT_VAR', '/var/www/dados/');
define('ROOT_UPLOAD', '/var/www/dados/uploads/');
define('MYSQL_HOST', 'db');
define('MYSQL_USER', 'sfp');
define('MYSQL_PASS', getenv('DB_APP_PASSWORD'));
define('MYSQL_BASE', 'sfp');
define('MYSQL_CHARSET', 'utf8');
// E-mail: tudo cai no Mailpit, nada sai para a internet
define('SYS_USUARIO_SMTP', 'teste');
define('SYS_SENHA_SMTP', 'teste');
define('SYS_HOST_SMTP', 'mailpit');
define('SYS_PORTA_SMTP', '1025');
define('SYS_AUTENTICACAO_SMTP', '');
define('SYS_SANDBOX_SMTP', 'V');
define('CAPTCHA_SITE', (string) getenv('CAPTCHA_SITE'));
define('CAPTCHA_SECRETA', (string) getenv('CAPTCHA_SECRETA'));
define('USERSTACK_KEY', (string) getenv('USERSTACK_KEY'));
