<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

$header = new GHeader("Ativar Conta", false);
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

global $__p2, $__param;
$script = '';
$url = '';
$count = '10';
if (isset($__param[1])) {
    $url = URL_SYS . 'autenticar/?url=' . $__param[1];
} else {
    $url = URL_SYS . 'autenticar/';
}

if (!seNuloOuVazio($__p2)) {
    $usuario = new Usuario();
    $usuario->setUsu_var_token($__p2);
    $usuarioDao = new UsuarioDao();
    $return = $usuarioDao->validateToken($usuario);
} else {
    salvarEvento("E", 'Validação de Token do cadastro do usuário.', 'Token vazio');
    $return["status"] = false;
}
?>
<?php
require_once(__DIR__ . '/inc/acesso.php');
if ($return["status"]) {
    $script = 'if (!isIframe()) { contadorRegressivo(); } else { jQuery(".status-botoes").hide(); } ';
    acessoStatus(array('icone' => 'ok', 'titulo' => 'Cadastro validado com sucesso', 'texto' => 'Em <span class="status-contador" id="contador">5</span> segundos você será levado para a autenticação.', 'botoes' => array(array('Ir para a autenticação', $url, true))));
} else {
    acessoStatus(array('icone' => 'erro', 'titulo' => 'Endereço de validação inválido', 'texto' => 'O link pode ter expirado ou já ter sido usado. Se o problema persistir, entre em <a href="mailto:' . CONTATO . '"><i class="fa fa-envelope-o"></i> contato</a>.', 'botoes' => array(array('Voltar para a página inicial', URL_SYS, true))));
}
?>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
?>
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