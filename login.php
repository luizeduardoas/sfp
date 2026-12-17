<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

$header = new GHeader("Login", false);
$header->addMetas('<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=4">');
//$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js'));
$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions.js'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.maskedinput.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.maskedinput.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js'));
$header->addScript('https://www.google.com/recaptcha/api.js?hl=pt-BR');
$header->addCSS('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap');
$header->addCSS(URL_SYS_TEMA_GLOBAL . 'css/style.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css'));
$header->addCSS(URL_SYS_TEMA_SIMULADOR . 'css/acesso.css?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'css/acesso.css'));
$header->addCSS(URL_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css?' . filemtime(ROOT_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css'));
$header->addLib(array("animate", "gDisplay", "gAjax", "gValidate"));
$header->show(true, null);
/* -------------------------------------------------------------------------- */
global $__p1, $__p2, $__p3, $__param, $__pg;

if (count($__pg) > 1) {
    $pagina = $__pg[1];
} else {
    $pagina = '';
}
$erro = '';
if ($__p2 == 'error' && isset($__param[1])) {
    $erro = ($__p3 == 'session') ? 'Sua sessão expirou!</br>Para continuar faça login novamente.' : '';
}

$url = isset($__param[1]) ? $__param[1] : URL_SYS . 'home/';

$usuario = getUsuarioSessao();
if ($usuario)
    echo '<script>window.location = "' . $url . '";</script>';

$reCaptcha = '';
if (isset($_SESSION["tentativas"]) && $_SESSION["tentativas"] > 2) {
    $reCaptcha = '<div class="col-lg-12" style="margin-bottom: 10px;"><label class="block clearfix"><div class="g-recaptcha" data-sitekey="' . CAPTCHA_SITE . '"></div></label></div>';
}

require_once(__DIR__ . '/inc/acesso.php');
$form = new GForm();
?>
<?php acessoAbrir(); ?>
    <?php if ($erro != '') { ?>
        <div class="acesso-erro"><?php echo $erro; ?></div>
    <?php } ?>

    <div id="login-box" class="acesso-card <?php echo (($__p1 == 'esqueci' || $pagina == 'c') ? 'oculto' : 'visible'); ?>">
        <?php echo $form->open("form_login", "post", "_self", false, false, "UTF-8", "", ' autocomplete="off"'); ?>
        <h1 class="acesso-titulo">Identifique-se</h1>
        <p class="acesso-sub">Entre com seu CPF e senha para acessar o simulador.</p>
        <?php echo $form->addInput("hidden", "acao", false, array("value" => "autenticar")); ?>
        <div class="acesso-campo">
            <?php echo $form->addInput("text", "log_var_usuario", "CPF", array("class" => "form-control", "size" => "30", "maxlength" => "50", "validate" => "required", "placeholder" => "CPF", "autocomplete" => "off"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-user"></i></span>'), true); ?>
        </div>
        <div class="acesso-campo">
            <?php echo $form->addInput("password", "log_var_senha", "Senha", array("class" => "form-control", "size" => "30", "maxlength" => "25", "autocomplete" => "off", "placeholder" => "Senha", "validate" => "required;senha"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-lock"></i></span>'), true); ?>
        </div>
        <?php echo $reCaptcha; ?>
        <button type="button" id="btn_login" class="acesso-btn">Entrar</button>
        <?php echo $form->close(); ?>
        <div class="acesso-links"><a href="javascript:;" id="btnEsqueciSenha">Esqueci minha senha</a></div>
    </div><!-- /.login-box -->

    <div id="forgot-box" class="acesso-card <?php echo (($__p1 == 'esqueci') ? 'visible' : 'oculto'); ?>">
        <?php echo $form->open("form_recupera"); ?>
        <h1 class="acesso-titulo">Esqueci minha senha</h1>
        <p class="acesso-sub">Informe seu e-mail para recuperar a senha.</p>
        <?php echo $form->addInput("hidden", "acao", false, array("value" => "esqueciSenha")); ?>
        <div class="acesso-campo">
            <?php echo $form->addInput("text", "log_var_email_recuperacao", "E-mail", array("size" => "25", "maxlength" => "100", "class" => "form-control", "placeholder" => "E-mail", "validate" => "required;email"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-envelope"></i></span>'), true); ?>
        </div>
        <button type="button" id="esqueci_senha" class="acesso-btn">Enviar</button>
        <?php echo $form->close(); ?>
        <div class="acesso-links">
            <a href="<?php echo URL_SYS; ?>confirm/">Não conseguiu recuperar a senha?</a><br><br>
            <a href="javascript:;" id="btnEsqueciParaLogin">Voltar para login</a>
        </div>
    </div><!-- /.forgot-box -->
<?php acessoFechar(); ?>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
?>
<style>
    body {
        min-height: 100vh;
        width: 100%;
    }
</style>
<script>
    jQuery(document).ready(function () {
        jQuery(":input:visible:enabled:not([readonly='readonly']):not('.nav-search-input'):first").focus();
        jQuery("#log_var_usuario").mask("999.999.999-99");
        // o navegador pode preencher o CPF sem máscara: reaplica depois do autopreenchimento
        jQuery.each([200, 700, 1500], function (i, ms) {
            setTimeout(function () { if (jQuery("#log_var_usuario").val()) { jQuery("#log_var_usuario").trigger("input"); } }, ms);
        });
        jQuery("#usu_var_identificador").mask("999.999.999-99");

        jQuery("#btn_login").click(function () {
            if (jQuery("#form_login").gValidate()) {
<?php if ($reCaptcha != '') { ?>
                    var response = grecaptcha.getResponse();
                    if (response.length == 0) {
                        jQuery.gDisplay.showError("Se você não é um robô, favor sinalizar essa opção.", "");
                    } else {
<?php } ?>
                    jQuery.ajax({
                        type: "POST",
                        url: "<?php echo URL_SYS; ?>inc/exe/usuario.php",
                        data: jQuery("#form_login").serializeArray(),
                        dataType: 'json',
                        async: true,
                        beforeSend: function () {
                            jQuery.gDisplay.loadStart('HTML');
                        },
                        error: function (jqXHR) {
                            jQuery.gDisplay.loadError('HTML', "Erro ao carregar a página...");
                            jQuery.gDisplay.showError('OPS!<br>Ocorreu um problema mas já estamos resolvendo.<div style="display:none">' + jqXHR.responseText + '</div>');
                        },
                        success: function (json) {
                            jQuery.gDisplay.loadStop('HTML');
                            if (json.status) {
                                jQuery.gDisplay.loadStart('HTML');
                                jQuery('#form_login').submit();
                            } else {
                                if (json.tentativas > 2) {
                                    jQuery.gDisplay.showError(json.msg, "window.location.reload();");
                                } else {
                                    jQuery.gDisplay.showError(json.msg, "");
                                }
                            }
                        }
                    });
                    //jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/usuario.php", jQuery("#form_login").serializeArray(), "jQuery.gDisplay.loadStart('HTML'); jQuery('#form_login').submit();", "alert(json.tentativas);", false);
<?php if ($reCaptcha != '') { ?>
                    }
<?php } ?>
            }
        });
        jQuery("#log_var_senha").closest(".acesso-campo").css("position", "relative").append('<button type="button" class="acesso-mostrar">Mostrar</button>');
        jQuery(".acesso-mostrar").on("click", function () {
            var $i = jQuery("#log_var_senha"), ver = $i.attr("type") === "password";
            $i.attr("type", ver ? "text" : "password");
            jQuery(this).text(ver ? "Ocultar" : "Mostrar");
        });
        pressEnter("#log_var_senha", "jQuery('#btn_login').click();");

        jQuery("#esqueci_senha").click(function () {
            if (jQuery("#form_recupera").gValidate())
                jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/usuario.php", jQuery("#form_recupera").serializeArray(), "jQuery.gDisplay.loadStart('HTML'); window.location.reload(true);", "");
        });
        pressEnter("#log_var_email_recuperacao", "jQuery('#esqueci_senha').click();");

        jQuery("#btn_cadastrar").click(function () {
            if (jQuery("#form_create").gValidate())
                jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/usuario.php", jQuery("#form_create").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location = '<?php echo URL_SYS; ?>';", "");
        });
        pressEnter("#log_var_email_recuperacao", "jQuery('#esqueci_senha').click();");

        jQuery("#usu_var_email").blur(function () {
            var email = jQuery("#usu_var_email").val();
            if (email.length > 0) {
                if (verifyEmail(email)) {
                    jQuery("#usu_var_identificador").val((email.substring(0, email.indexOf('@'))).toLowerCase());
                    jQuery("#usu_var_identificador").focus();
                    jQuery.gAjax.exec('<?php echo URL_SYS; ?>inc/exe/usuario.php', {acao: 'verificaExisteEmail', usu_var_email: jQuery("#usu_var_email").val()}, "", 'jQuery("#usu_var_email").focus();', false, true, '#usu_var_email');
                } else {
                    jQuery.gDisplay.showError("Esse e-mail está inválido, favor o preencher corretamente.", 'jQuery("#usu_var_email").focus();');
                }
            }
        });

        jQuery("#usu_var_identificador").blur(function () {
            if (jQuery("#usu_var_identificador").val().length > 0) {
                if (jQuery("#usu_var_identificador").val().length > 3) {
                    jQuery.gAjax.exec('<?php echo URL_SYS; ?>inc/exe/usuario.php', {acao: 'verificaExisteIdentficador', usu_var_identificador: jQuery("#usu_var_identificador").val()}, "", 'jQuery("#usu_var_identificador").focus();', false, true, '#usu_var_identificador');
                } else {
                    jQuery.gDisplay.showError("A identificação do usuário deve conter no mínimo 4 caracteres.", 'jQuery("#usu_var_identificador").focus();');
                }
            }
        });

        var $cxLogin = $("#login-box");
        var $cxSenha = $("#forgot-box");

        var $btnEsqueciSenha = $("#btnEsqueciSenha");
        var $btnEsqueciParaLogin = $("#btnEsqueciParaLogin");

        // ir para tela de "Esqueci a senha"
        $btnEsqueciSenha.on("click", function () {
            $cxLogin.addClass('oculto');
            $cxSenha.removeClass('oculto');
            jQuery("#log_var_email_recuperacao").focus();
        });

        // ir para tela de "Login"
        $btnEsqueciParaLogin.on("click", function () {
            $cxSenha.addClass('oculto');
            $cxLogin.removeClass('oculto');
            jQuery("#log_var_usuario").focus();
        });

    });

    jQuery(function ($) {
        $(document).on('click', '.toolbar a[data-target]', function (e) {
            e.preventDefault();
            var target = $(this).data('target');
            $('.widget-box.visible').removeClass('visible');//hide others
            $(target).addClass('visible');//show target
        });
    });

    function verifyEmail(email) {
        var er = new RegExp(/^[A-Za-z0-9_\-\.]+@[A-Za-z0-9_\-\.]{2,}\.[A-Za-z0-9]{2,}(\.[A-Za-z0-9])?/);
        if (er.test(email)) {
            return true;
        } else {
            return false;
        }
    }
</script>