<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

$header = new GHeader("Criar Nova Senha", false);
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

$url = isset($__param[1]) ? $__param[1] : URL_SYS;

$usuario = getUsuarioSessao();
if ($usuario)
    echo '<script>window.location = "' . $url . '";</script>';

require_once(__DIR__ . '/inc/acesso.php');
$form = new GForm();
?>
<?php acessoAbrir(); ?>
    <div class="acesso-card">
        <?php echo $form->open("form_alterarSenha", "post", "_self", false, false, "UTF-8"); ?>
        <h1 class="acesso-titulo">Criar nova senha</h1>
        <p class="acesso-sub">Escolha uma senha nova para acessar o simulador.</p>
        <?php
        echo $form->addInput("hidden", "acao", false, array("value" => "tokSenha"));
        echo $form->addInput("hidden", "token", false, array("value" => $__p2, "validate" => "required"));
        ?>
        <div class="acesso-campo">
            <?php echo $form->addInput("password", "usu_var_senha_new", "Senha", array("class" => "form-control", "size" => "30", "maxlength" => "25", "validate" => "required;conferencia", "placeholder" => "Senha"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-lock"></i></span>'), true); ?>
        </div>
        <div class="acesso-campo">
            <?php echo $form->addInput("password", "usu_var_senha_new_conf", "Repita a senha", array("class" => "form-control", "size" => "30", "maxlength" => "25", "autocomplete" => "off", "placeholder" => "Repita a senha", "validate" => "required;senha"), array("style" => "display: none;"), array("A" => '<span class="input-group-addon"><i class="ace-icon fa fa-retweet"></i></span>'), true); ?>
        </div>
        <button type="button" id="btn_senha" class="acesso-btn">Criar senha</button>
        <?php echo $form->close(); ?>
    </div>
<?php acessoFechar(); ?>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
?>
<script>
    jQuery(document).ready(function () {
        jQuery("#usu_var_senha_new").val('');
        jQuery("#usu_var_senha_new_conf").val('');
        jQuery("#btn_senha").click(function () {
            if (jQuery('#token').val() !== '') {
                if (jQuery("#form_alterarSenha").gValidate())
                    jQuery.gAjax.exec("<?= URL_SYS ?>inc/exe/usuario.php", jQuery("#form_alterarSenha").serializeArray(), "window.location = '<?= URL_SYS; ?>autenticar/';", "");
            } else
                jQuery.gDisplay.showError('Link para recuperação de senha inválido');
        });
        pressEnter("#usu_var_senha_new_conf", "jQuery('#btn_senha').click();");
    });
</script>