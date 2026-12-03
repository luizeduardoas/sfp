<?php

/* ==========================================================================
 * MODELO da configuração de um ambiente (SEM segredos reais).
 *
 * Copie para <pasta-irmã-do-app>/sfp-config/<ambiente>.php (ou para a pasta
 * indicada por SFP_CONFIG_DIR), onde <ambiente> = local | homolog | prod,
 * e preencha os valores. Esse arquivo fica FORA do Git.
 * O ambiente é escolhido por SetEnv SFP_ENV <ambiente> no VirtualHost do Apache
 * (sem a variável, localhost/lueli-dell = local).
 * Ver Documentos/Publicação via Git.md.
 * ========================================================================== */

// <editor-fold desc="Servidor">
/* SERVIDOR char ['D' = desenvolvimento, 'H' = homologação, 'P' = produção] */
define('SERVIDOR', 'D');
define('URL_SYS', 'https://exemplo.com.br/');   // com barra final
define('ROOT_VAR', '/var/www/dados/ambiente/'); // pasta de dados (logs em ROOT_VAR . 'log/'), com barra final
// Opcional: uploads fora do repositório (o Apache serve /uploads/ por Alias). Padrão: <app>/uploads/
// define('ROOT_UPLOAD', '/var/www/dados/ambiente/uploads/');
// </editor-fold>

// <editor-fold desc="Banco de Dados">
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'usuario');
define('MYSQL_PASS', 'senha');
define('MYSQL_BASE', 'base');
define('MYSQL_CHARSET', 'utf8');
// </editor-fold>

// <editor-fold desc="SMTP">
define('SYS_USUARIO_SMTP', 'conta@exemplo.com.br');
define('SYS_SENHA_SMTP', 'senha');
define('SYS_HOST_SMTP', 'smtp.exemplo.com.br');
define('SYS_PORTA_SMTP', '587');
define('SYS_AUTENTICACAO_SMTP', 'tls');
define('SYS_SANDBOX_SMTP', 'V'); // 'V' = sandbox (não envia e-mail real) | 'F' = envia
// </editor-fold>

// <editor-fold desc="Chaves">
define('CAPTCHA_SITE', 'chave-publica');
define('CAPTCHA_SECRETA', 'chave-secreta');
define('USERSTACK_KEY', 'chave');
// </editor-fold>
