<?php
global $genesis;
if (is_null($genesis))
    require_once("../inc/global.php");

$header = new GHeader("OPS", false);
$header->addMetas('<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=4">');
//$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js'));
$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions.js'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.maskedinput.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.maskedinput.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js'));
$header->addCSS('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap');
$header->addCSS(URL_SYS_TEMA_GLOBAL . 'css/style.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css'));
$header->addCSS(URL_SYS_TEMA_SIMULADOR . 'css/acesso.css?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'css/acesso.css'));
$header->addCSS(URL_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css?' . filemtime(ROOT_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css'));
$header->addLib(array("animate", "gDisplay", "gAjax", "gValidate"));
$header->show(true, null);

global $__p2, $__param, $__ops;
$script = '';
$url = '';
$count = '5';

$__p2 = (is_null($__p2) ? $__ops : $__p2);
?>
<?php
require_once(__DIR__ . '/inc/acesso.php');
$contato = '<a href="mailto:' . CONTATO . '"><i class="fa fa-envelope-o"></i> contato</a>';
$inicio = array('Ir para a página inicial', URL_SYS, true);
$cod = substr((string) $__p2, 0, 3);
switch ($cod) {
    case '999':
        $o = array('icone' => 'erro', 'titulo' => 'Não foi possível autenticar a sessão', 'texto' => 'Tente novamente. Se o problema persistir, entre em ' . $contato . '.', 'botoes' => array(array('Tentar novamente', URL_SYS . 'autenticar/', true)));
        break;
    case '403':
        $o = array('icone' => 'bloqueio', 'codigo' => '403', 'titulo' => 'Acesso não permitido', 'texto' => 'Você não tem permissão para esta funcionalidade. Se precisar desse acesso, entre em ' . $contato . '.', 'botoes' => array($inicio));
        break;
    case '003':
        $url = isset($__param[1]) ? URL_SYS . 'minhaconta/escolherperfil/?url=' . $__param[1] : URL_SYS . 'minhaconta/escolherperfil/';
        $o = array('icone' => 'bloqueio', 'titulo' => 'Seu perfil não tem acesso a esta área', 'texto' => 'Escolha outro perfil para acessar esta funcionalidade.', 'botoes' => array(array('Escolher perfil', $url, true), array('Página inicial', URL_SYS, false)));
        break;
    case '500':
        $o = array('icone' => 'erro', 'codigo' => '500', 'titulo' => 'Sistema indisponível no momento', 'texto' => 'Algo não saiu como esperado do nosso lado. Tente novamente em instantes. Se persistir, entre em ' . $contato . '.', 'botoes' => array(array('Tentar novamente', 'javascript:location.reload()', true), array('Página inicial', URL_SYS, false)));
        break;
    case '001':
        $url = isset($__param[1]) ? URL_SYS . 'autenticar/?url=' . $__param[1] : URL_SYS . 'autenticar/';
        $o = array('icone' => 'sessao', 'titulo' => 'Sua sessão expirou', 'texto' => 'Em <span class="status-contador" id="contador">5</span> segundos você será levado para a autenticação.', 'botoes' => array(array('Ir para a autenticação', $url, true)));
        $script = 'if (!isIframe()) { contadorRegressivo(); } else { jQuery(".status-botoes").hide(); } ';
        break;
    default:
        $o = array('icone' => 'busca', 'codigo' => '404', 'titulo' => 'Página não encontrada', 'texto' => 'A página que você procura pode ter sido desativada ou o endereço está incorreto.', 'botoes' => array(array('Voltar ao início', URL_SYS, true), array('Voltar à página anterior', 'javascript:history.back()', false)));
        break;
}
acessoStatus($o);
?>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
?>
<style>
    body {
        min-height: 100vh;
        /*        overflow: hidden;*/
        width: 100%;
    }
</style>
<script>
    var tempo = $("#contador").text("5");
    tempo = new Number();
    tempo = <?php echo $count; ?>;
    jQuery(document).ready(function () {
<?php echo $script; ?>
    });
    function contadorRegressivo() {
        $("#contador").html(tempo);
        if (tempo > 0) {
            tempo--;
            setTimeout('contadorRegressivo()', 1000);
        } else {
            jQuery.gDisplay.loadStart('HTML');
            window.location = "<?php echo $url; ?>";
        }
    }
</script>