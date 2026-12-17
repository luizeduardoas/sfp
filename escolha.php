<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

GF::import(array("perfil", "usuario"));

$header = new GHeader("Escolher Perfil", false);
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

global $__p1, $__p2, $__p3, $__param, $__pg;

if (count($__pg) > 1) {
    $pagina = $__pg[1];
} else {
    $pagina = '';
}

$url = isset($__param[1]) ? $__param[1] : URL_SYS . 'home/';

$usuario = getUsuarioSessao();
if (!is_null($usuario) && !is_null(getPerfilSessao())) {
    echo '<script>window.location = "' . urlDestinoPerfil($url) . '";</script>';
    exit;
}

if (is_null($usuario)) {
    echo '<script>window.location = "' . URL_SYS . 'autenticar/";</script>';
    exit;
}

// opções = vínculos ativos (perfil + empresa) e perfis de troca; chave "perfil|empresa"
$usuarioDao = new UsuarioDao();
$opt_pef_var_descricao = $usuarioDao->buscarContextos($usuario->getUsu_int_codigo());

// uma única opção: entra direto, sem pedir escolha
if (count($opt_pef_var_descricao) == 1) {
    $partes = explode("|", (string) array_key_first($opt_pef_var_descricao));
    setPerfilSessao((int) $partes[0], (int) $partes[1]);
    echo '<script>window.location = "' . urlDestinoPerfil($url) . '";</script>';
    exit;
}

$escolhido = (string) buscarCookie("filtro_perfil", "");
if (!array_key_exists($escolhido, $opt_pef_var_descricao)) {
    $escolhido = (string) array_key_first($opt_pef_var_descricao);
}
require_once(__DIR__ . '/inc/acesso.php');
$form = new GForm();
?>
<?php acessoAbrir(); ?>
    <?php if (count($opt_pef_var_descricao)) { ?>
        <div class="acesso-card">
            <?php echo $form->open("form_escolha", "post", "_self", false, false, "UTF-8", "", ' autocomplete="off"'); ?>
            <h1 class="acesso-titulo">Como deseja entrar?</h1>
            <p class="acesso-sub">Olá, <?php echo htmlspecialchars(explode(' ', trim($usuario->getUsu_var_nome()))[0], ENT_QUOTES, 'UTF-8'); ?>! Escolha o perfil e a empresa para continuar.</p>
            <?php echo $form->addInput("hidden", "acao", false, array("value" => "escolha")); ?>
            <?php echo $form->addInput("hidden", "pef_int_codigo", false, array("value" => $escolhido)); ?>
            <div class="opcoes" role="listbox">
                <?php
                foreach ($opt_pef_var_descricao as $chave => $rotulo) {
                    $partes = explode(' - ', (string) $rotulo, 2);
                    $perfilTxt = $partes[0];
                    $empresaTxt = $partes[1] ?? '';
                    $sel = ((string) $chave === (string) $escolhido) ? ' sel' : '';
                    ?>
                    <button type="button" class="opcao<?php echo $sel; ?>" role="option" data-valor="<?php echo htmlspecialchars((string) $chave, ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="ic"><i class="fa <?php echo ($empresaTxt != '') ? 'fa-building-o' : 'fa-user-secret'; ?>"></i></span>
                        <span class="tx"><b><?php echo htmlspecialchars($perfilTxt, ENT_QUOTES, 'UTF-8'); ?></b><?php if ($empresaTxt != '') { ?><span><?php echo htmlspecialchars($empresaTxt, ENT_QUOTES, 'UTF-8'); ?></span><?php } ?></span>
                        <span class="ck"><i class="fa fa-check-circle"></i></span>
                    </button>
                <?php } ?>
            </div>
            <button type="button" id="btn_escolha" class="acesso-btn">Continuar</button>
            <?php echo $form->close(); ?>
            <div class="acesso-links"><a href="<?php echo URL_SYS; ?>sair/">Sair</a></div>
        </div>
    <?php } else { ?>
        <div class="acesso-card" style="text-align:center">
            <h1 class="acesso-titulo">Nenhum perfil disponível</h1>
            <p class="acesso-sub">Seu usuário não possui vínculo ativo. Procure o administrador.</p>
            <a class="acesso-btn" style="display:flex;align-items:center;justify-content:center;text-decoration:none" href="<?php echo URL_SYS; ?>">Voltar para a página inicial</a>
        </div>
    <?php } ?>
<?php acessoFechar(); ?>
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show(true);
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
        
        jQuery(".opcao").click(function () {
            jQuery(".opcao").removeClass("sel");
            jQuery(this).addClass("sel");
            jQuery("#pef_int_codigo").val(jQuery(this).data("valor"));
        });

        jQuery("#btn_escolha").click(function () {
            if (jQuery("#pef_int_codigo").val() === "") {
                jQuery.gDisplay.showError("Escolha uma opção para continuar.", "");
                return;
            }
            setParametroCookie('filtro_perfil', jQuery('#pef_int_codigo').val());
            jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/usuario.php", jQuery("#form_escolha").serializeArray(), "jQuery.gDisplay.loadStart('HTML'); jQuery('#form_escolha').submit();", "", false);
        });
    });
</script>