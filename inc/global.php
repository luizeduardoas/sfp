<?php

ini_set('display_errors', 'On');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_cache_expire(60);
    session_start();
}

if ((strpos($_SERVER['HTTP_HOST'], 'www') === 0) || (strpos($_SERVER['HTTP_HOST'], '52.6.164.162') === 0)) {
    header('Location: https://simuladorfarmapop.com.br' . $_SERVER['REQUEST_URI']);
}
// <editor-fold desc="Ambiente (Servidor / Banco de Dados / SMTP)">
/* Detecta o ambiente e carrega as constantes específicas:
 * localhost/lueli-dell -> global_dev.php | demais hosts -> global_pro.php */
if ((strpos($_SERVER['HTTP_HOST'], 'localhost') === false) && (strpos($_SERVER['HTTP_HOST'], 'lueli-dell') === false)) {
    require_once(__DIR__ . '/global_pro.php');
} else {
    require_once(__DIR__ . '/global_dev.php');
}
//</editor-fold>
// <editor-fold desc="Constantes do Sistema">
define('SYS_MODULO', 'sfp');
define('SYS_NOME', 'Simulador Farmácia Popular');
define('SYS_SLOGAN', 'Simulador Farmácia Popular');
define('SYS_KEYWORDS', 'Simulador, Farmácia Popular');
define('SYS_VERSAO', trim((string) @file_get_contents(__DIR__ . '/../VERSION')) ?: '1.0.0');
define('SYS_TEMA', 'ace');
define('SYS_TEMA_JOGO', 'jogo');
define('SYS_TEMA_GLOBAL', 'global');
define('SYS_MINIFY_TEMA', false);
define('SYS_GENESIS', 'min');
define('SYS_LIB_DEFAULT', 'php.js,genesis,jalert,cookie');
define('SYS_LIB_DEFAULT_JOGO', 'php.js,genesis,jalert-jogo,cookie,json,touch-punch');//jquery-ui,
define('SYS_LIB_DEFAULT_ERROR', 'php.js,genesis,jalert-jogo,cookie');
define('SYS_CHARSET', 'utf-8');
define('SYS_COLOR', '#4e4e4e');
// </editor-fold>
// <editor-fold desc="Constantes Contatos">	
define('CONTATO', 'gn3solutions@outlook.com');
define('SYS_CONTATO', SYS_NOME . '<' . CONTATO . '>');
define('ENDERECO', 'Rua: Luis Carlos de Aguiar Machado, 32 - Jabutiana | Aracaju-SE');
define('ENDERECO_1', 'Rua: Luis Carlos de Aguiar Machado, 32');
define('ENDERECO_2', 'Conj: Santa Lúcia, Bairro: Jabutiana | Aracaju-SE');
define('CEP', '49095-480');
define('TELEFONE', '(79) 99999-9999');
define('WHATSAPP', '(79) 99999-9999');
define('WHATSAPP_WEB', 'https://api.whatsapp.com/send?phone=5579999999999');
define('SYS_EMAIL', CONTATO);
define('SYS_NOME_EMAIL', SYS_NOME);
define('SYS_NAORESPONDA', CONTATO);
define('SYS_ASSINATURA', SYS_NOME);
define('SYS_TWITTER', '');
define('SYS_FACEBOOK', '');
define('SYS_INSTAGRAM', '');
// </editor-fold>
/* As constantes de Banco de Dados e SMTP foram movidas para
 * global_dev.php / global_pro.php (carregadas no topo deste arquivo). */
// <editor-fold desc="Constantes URL">
define('URL_ENDERECO', 'simuladorfarmapop.com.br');
define('URL_ENDERECO_MIN', URL_SYS);
define('URL_GENESIS', URL_SYS . 'genesis/');
define('URL_STATIC', URL_SYS);
define('URL_STATIC_GN', URL_STATIC . 'genesis/' . SYS_GENESIS . '/');
define('URL_SYS_TEMA', URL_SYS . 'themes/' . SYS_TEMA . '/');
define('URL_SYS_TEMA_JOGO', URL_SYS . 'themes/' . SYS_TEMA_JOGO . '/');
define('URL_SYS_TEMA_GLOBAL', URL_SYS . 'themes/' . SYS_TEMA_GLOBAL . '/');
define('URL_UPLOAD', URL_SYS . 'uploads/');
// </editor-fold>
// <editor-fold desc="Constantes Imagens">
define('LOGO_HORIZONTAL', URL_SYS_TEMA_GLOBAL . 'images/logo/horizontal.png');
define('LOGO_HORIZONTAL_TRANSPARENTE', URL_SYS_TEMA_GLOBAL . 'images/logo/marca_transparente.png');
define('LOGO_VERTICAL', URL_SYS_TEMA_GLOBAL . 'images/logo/vertical.png');
define('ICONE_BRANCO', URL_SYS_TEMA_GLOBAL . 'images/icone/branco.png');
define('ICONE', URL_SYS_TEMA_GLOBAL . 'images/icone/verde.png');
// </editor-fold>
// <editor-fold desc="Constantes Root">
define('ROOT_SYS_INC', ROOT_SYS . 'inc/');
define('ROOT_SYS_CLASS', ROOT_SYS . 'class/');
define('ROOT_GENESIS', ROOT_SYS . 'genesis/' . SYS_GENESIS . '/');
define('ROOT_SYS_TEMA', ROOT_SYS . 'themes/' . SYS_TEMA . '/');
define('ROOT_SYS_TEMA_JOGO', ROOT_SYS . 'themes/' . SYS_TEMA_JOGO . '/');
define('ROOT_SYS_TEMA_GLOBAL', ROOT_SYS . 'themes/' . SYS_TEMA_GLOBAL . '/');
define('ROOT_UPLOAD', ROOT_SYS . 'uploads/');
// </editor-fold>
// <editor-fold desc="configuracoes">
define('MYSQL_WRITE', "ON");
define('SYS_DB_LOG', true);
define('PESO_PDF', '25M');
define('MAX_SIZE', '26214400'); //25Mb
define('MIN_WIDTH', '300');
define('MIN_HEIGHT', '400');
define('MAX_WIDTH', '1500');
define('MAX_HEIGHT', '2500');
define('MIN_WIDTH_DEPOIMENTO', '60');
define('MIN_HEIGHT_DEPOIMENTO', '60');

define('CAPTCHA_SITE', '6Lfmu48hAAAAAJElRs5vkccyuXrXJ6RreaXLaMCt');
define('CAPTCHA_SECRETA', '6Lfmu48hAAAAAPiTbJHLeeUwoPkF6EoOQi-NUoqn');
define('USERSTACK_URL', 'http://api.userstack.com/detect');
define('USERSTACK_KEY', '562e8d8d5465cb2a297d95a28d83a480');

define('EXTENSIONS', 'jpg;jpeg;gif;png');
define('EXTENSIONS_DOWNLOAD', 'pdf;doc;docx;txt;ppt;pps;zip;rar;xls;xlsx');
define('EXTENSIONS_VIDEO', 'mp4;mpeg;avi');
define('PERFIL_ADMINISTRADOR', 1);
define('PERFIL_ADMINISTRATIVO', 2);
define('PERFIL_ALUNO', 3);
// </editor-fold>

require_once(ROOT_GENESIS . 'genesis.php');
require_once(ROOT_SYS_INC . 'arrays.php');
require_once(ROOT_SYS_INC . 'functions.php');
require_once(ROOT_SYS_INC . 'functionsEmail.php');

$genesis = new Genesis(SYS_MODULO);

require_once(ROOT_SYS_INC . 'class/header.class.php');
require_once(ROOT_SYS_INC . 'class/footer.class.php');
require_once(ROOT_SYS_INC . 'class/headerJogo.class.php');
require_once(ROOT_SYS_INC . 'class/footerJogo.class.php');

while (ob_get_level()) {
    ob_end_clean();
}

$_POST = GF::unstrip_array($_POST);
GF::import(array("usuario"));
GF::salvarLog('Debug', 'URL: ' . $_SERVER["REQUEST_URI"]);
?>
