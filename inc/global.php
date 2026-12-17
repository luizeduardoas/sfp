<?php

ini_set('display_errors', 'On');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_cache_expire(60);
    session_start();
}

// <editor-fold desc="Ambiente (local / homologação / produção)">
/* O ambiente vem da variável SFP_ENV (Apache: SetEnv SFP_ENV homolog|prod). Sem ela, localhost/lueli-dell = local.
 * As configurações (banco, SMTP, chaves, URL, pastas de dados) ficam FORA do Git, em <pasta-irmã>/sfp-config/<ambiente>.php
 * ou na pasta indicada por SFP_CONFIG_DIR. Modelo: inc/config.exemplo.php. Ver Documentos/Publicação via Git.md. */
$sfpHost = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
$sfpEnv = isset($_SERVER['SFP_ENV']) ? $_SERVER['SFP_ENV'] : getenv('SFP_ENV');
if (!$sfpEnv && (strpos($sfpHost, 'localhost') !== false || strpos($sfpHost, 'lueli-dell') !== false)) {
    $sfpEnv = 'local';
}
$sfpDir = isset($_SERVER['SFP_CONFIG_DIR']) ? $_SERVER['SFP_CONFIG_DIR'] : getenv('SFP_CONFIG_DIR');
if (!$sfpDir) {
    $sfpDir = dirname(__DIR__, 2) . '/sfp-config';
}
$sfpArq = rtrim(str_replace('\\', '/', $sfpDir), '/') . '/' . $sfpEnv . '.php';
if (!preg_match('/^[a-z]+$/', (string) $sfpEnv) || !is_file($sfpArq)) {
    error_log('SFP: configuracao do ambiente nao encontrada (ambiente "' . $sfpEnv . '", arquivo "' . $sfpArq . '")');
    http_response_code(500);
    exit('Configuração do ambiente indisponível.');
}
require_once($sfpArq);
foreach (array('SERVIDOR', 'URL_SYS', 'ROOT_VAR', 'MYSQL_HOST', 'MYSQL_USER', 'MYSQL_PASS', 'MYSQL_BASE', 'MYSQL_CHARSET',
'SYS_USUARIO_SMTP', 'SYS_SENHA_SMTP', 'SYS_HOST_SMTP', 'SYS_PORTA_SMTP', 'SYS_AUTENTICACAO_SMTP', 'SYS_SANDBOX_SMTP',
'CAPTCHA_SITE', 'CAPTCHA_SECRETA', 'USERSTACK_KEY') as $sfpConst) {
    if (!defined($sfpConst)) {
        error_log('SFP: constante ausente na configuracao do ambiente: ' . $sfpConst . ' (' . $sfpArq . ')');
        http_response_code(500);
        exit('Configuração do ambiente incompleta.');
    }
}
unset($sfpEnv, $sfpDir, $sfpArq, $sfpConst);
define('ROOT_SYS', str_replace('\\', '/', dirname(__DIR__)) . '/');
if (strpos($sfpHost, 'www.') === 0) {
    header('Location: ' . URL_SYS . ltrim($_SERVER['REQUEST_URI'], '/'));
    exit;
}
//</editor-fold>
// <editor-fold desc="Constantes do Sistema">
define('SYS_MODULO', 'sfp');
define('SYS_NOME', 'Simulador Farmácia Popular');
define('SYS_SLOGAN', 'Simulador Farmácia Popular');
define('SYS_KEYWORDS', 'Simulador, Farmácia Popular');
define('SYS_ANO_INICIO', 2022); // ano em que o sistema entrou no ar (rodapé)
// modelo da tela de login/escolha de perfil: 'prototipo' (tela dividida) ou 'simples' (cartão central)
define('SYS_LOGIN_MODELO', 'prototipo');
define('SYS_VERSAO', trim((string) @file_get_contents(__DIR__ . '/../VERSION')) ?: '1.0.0');
// data da versão: seção "## <versão> — AAAA-MM-DD" do CHANGELOG.md (vazia se a versão ainda não foi lançada)
$__chg = (string) @file_get_contents(__DIR__ . '/../CHANGELOG.md');
define('SYS_VERSAO_DATA', preg_match('/^##\s+' . preg_quote(SYS_VERSAO, '/') . '\s+\S+\s+(\d{4})-(\d{2})-(\d{2})/m', $__chg, $__m) ? $__m[3] . '/' . $__m[2] . '/' . $__m[1] : '');
unset($__chg, $__m);
define('SYS_TEMA', 'ace');
define('SYS_TEMA_JOGO', 'jogo');
define('SYS_TEMA_SIMULADOR', 'simulador'); // tema da área Operador/Responsável (/painel/)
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
/* Banco de Dados, SMTP e chaves (captcha, userstack) vêm da configuração do ambiente (fora do Git). */
// <editor-fold desc="Constantes URL">
define('URL_ENDERECO', parse_url(URL_SYS, PHP_URL_HOST));
define('URL_ENDERECO_MIN', URL_SYS);
define('URL_GENESIS', URL_SYS . 'genesis/');
define('URL_STATIC', URL_SYS);
define('URL_STATIC_GN', URL_STATIC . 'genesis/' . SYS_GENESIS . '/');
define('URL_SYS_TEMA', URL_SYS . 'themes/' . SYS_TEMA . '/');
define('URL_SYS_TEMA_JOGO', URL_SYS . 'themes/' . SYS_TEMA_JOGO . '/');
define('URL_SYS_TEMA_SIMULADOR', URL_SYS . 'themes/' . SYS_TEMA_SIMULADOR . '/');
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
define('ROOT_SYS_TEMA_SIMULADOR', ROOT_SYS . 'themes/' . SYS_TEMA_SIMULADOR . '/');
define('ROOT_SYS_TEMA_GLOBAL', ROOT_SYS . 'themes/' . SYS_TEMA_GLOBAL . '/');
if (!defined('ROOT_UPLOAD')) {
    define('ROOT_UPLOAD', ROOT_SYS . 'uploads/'); // a configuração do ambiente pode apontar para uma pasta fora do repositório
}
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

define('USERSTACK_URL', 'http://api.userstack.com/detect');
define('EXTENSIONS', 'jpg;jpeg;gif;png');
define('EXTENSIONS_DOWNLOAD', 'pdf;doc;docx;txt;ppt;pps;zip;rar;xls;xlsx');
define('EXTENSIONS_VIDEO', 'mp4;mpeg;avi');
define('PERFIL_ADMINISTRADOR', 1);
define('PERFIL_ADMINISTRATIVO', 2);
define('PERFIL_OPERADOR', 3);
define('PERFIL_RESPONSAVEL', 4);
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
require_once(ROOT_SYS_INC . 'class/headerPainel.class.php');
require_once(ROOT_SYS_INC . 'class/footerPainel.class.php');

while (ob_get_level()) {
    ob_end_clean();
}

$_POST = GF::unstrip_array($_POST);
GF::import(array("usuario"));
GF::salvarLog('Debug', 'URL: ' . $_SERVER["REQUEST_URI"]);
?>
