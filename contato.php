<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

$header = new GHeader("Entre em Contato", false);
$header->addMetas('<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=4">');
//$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js'));
$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions.js'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.maskedinput.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.maskedinput.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js'));
$header->addScript('https://www.google.com/recaptcha/api.js?hl=pt-BR');
$header->addCSS('https://fonts.googleapis.com/css?family=Roboto:400,500');
$header->addCSS(URL_SYS_TEMA_GLOBAL . 'css/style.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/login.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/login.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/cores.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/cores.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css'));
$header->addCSS(URL_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css?' . filemtime(ROOT_SYS_TEMA . 'font-awesome/4.7.0/css/font-awesome.min.css'));
$header->addLib(array("animate", "gDisplay", "gAjax", "gValidate"));
$header->show(true, null);
/* -------------------------------------------------------------------------- */

$form = new GForm();
?>
<div class="fundoImagem"></div>
<div class="filtroCor">
    <div class="container" style="max-width: 465px;">
        <div class="row">
            <div class="col-lg-12" style="margin-bottom: 30px;text-align: center;">
                <div class="col-lg-12 caixaLogoTransparente">
                    <a href="<?php echo URL_SYS; ?>" alt="vai para o <?php echo SYS_NOME; ?>" title="vai para o <?php echo SYS_NOME; ?>"><img style="margin:auto" class="animated fadeInDown img-responsive" src="<?php echo LOGO_HORIZONTAL; ?>" /></a>
                </div>
            </div>
        </div>
        <div class="row" style="max-width: 495px;margin: auto;float: none;">            
            <div id="login-box" class="login-box visible col-lg-12 animated fadeInUp">
                <div class="caixa">
                    <?php echo $form->open("form_contato", "post", "_self", false, false, "UTF-8"); ?>
                    <div class="row">
                        <div class="col-lg-12"><div class="titulo"><i class="ace-icon fa fa-comments-o icon-animated-vertical"></i> Enviar uma Mensagem</div></div>
                        <?php echo $form->addInput("hidden", "acao", false, array("value" => "enviar")); ?>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addInput("text", "txt_nome", "Nome", array("class" => "form-control", "size" => "30", "maxlength" => "50", "validate" => "required", "placeholder" => "Nome"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-user"></i></span>'), true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addInput("text", "txt_email", "E-mail", array("class" => "form-control __lower", "size" => "30", "maxlength" => "50", "validate" => "email", "placeholder" => "E-mail"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-envelope"></i></span>'), true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addInput("text", "txt_cpf", "CPF", array("class" => "form-control", "size" => "30", "maxlength" => "14", "validate" => "required;cpf", "placeholder" => "CPF"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-id-card"></i></span>'), true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addInput("text", "txt_telefone", "Telefone", array("class" => "form-control", "size" => "30", "maxlength" => "15", "validate" => "required", "placeholder" => "Telefone"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-phone"></i></span>'), true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addInput("text", "txt_assunto", "Assunto", array("class" => "form-control", "size" => "30", "maxlength" => "100", "validate" => "required", "placeholder" => "Assunto"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-font"></i></span>'), true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <label class="block clearfix">
                                <span class="block input-icon input-icon-right">
                                    <?php echo $form->addTextarea("txt_mensagem", "", "Mensagem", array("class" => "form-control no-resize", "cols" => "10", "rows" => "5", "validate" => "required", "placeholder" => "Mensagem", "style" => "resize: none"), array("style" => "display: none;"), false, true); ?>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-12" style="margin-bottom: 10px;">
                            <label class="block clearfix">
                                <div class="g-recaptcha" data-sitekey="<?php echo CAPTCHA_SITE; ?>"></div>
                            </label>
                        </div>
                        <div class="col-lg-12">
                            <button type="button" id="btn_enviar" class="btn btn-block btn-primary">Enviar Mensagem</button>
                        </div>
                    </div>
                    <?php echo $form->close(); ?>
                </div><!-- /.caixa -->
                <div class="barra">
                    <a href="<?php echo URL_SYS; ?>" class="forgot-password-link">Voltar ao Início</a>
                </div>
            </div><!-- /.login-box -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</div><!-- /.filtroCor -->
<div class="bordaTopo"></div>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<style>
    body {
        min-height: 100vh;
        /*overflow: hidden;*/
        width: 100%;
    }
</style>
<script>
    jQuery(document).ready(function () {
        jQuery(":input:visible:enabled:not([readonly='readonly']):not('.nav-search-input'):first").focus();
        jQuery("#txt_telefone").mask("(99)99999-9999");
        jQuery("#txt_cpf").mask("999.999.999-99");
        jQuery("#btn_enviar").click(function () {
            if (jQuery("#form_contato").gValidate()) {
                var response = grecaptcha.getResponse();
                if (response.length == 0) {
                    jQuery.gDisplay.showError("Se você não é um robô, favor sinalizar essa opção.", "");
                } else {
                    jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/contato.php", jQuery("#form_contato").serializeArray(), "jQuery.gDisplay.loadStart('HTML'); window.location = '<?php echo URL_SYS; ?>login/';", "");
                }
            }
        });
    });
</script>