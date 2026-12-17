<?php
// Guarda comum das telas do painel (Operador e Responsável)
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");
GSecurity::verificarAutenticacao();
GSecurity::verificarPermissao("PAINEL");
if (!in_array((int) getPerfilSessao(), array(PERFIL_OPERADOR, PERFIL_RESPONSAVEL))) {
    echo '<script>self.location = "' . URL_SYS . 'home/";</script>';
    exit;
}
global $_id;
$_id = $_id ?? null;
// o .htaccess reescreve para redirect.php sem preservar a query string: recupera pela URL
// (o redirect.php já coloca "p" em $_GET, por isso não basta testar se $_GET está vazio)
if (strpos($_SERVER["REQUEST_URI"], '?') !== false) {
    parse_str((string) parse_url($_SERVER["REQUEST_URI"], PHP_URL_QUERY), $query);
    $_GET = array_merge($query, $_GET);
}
