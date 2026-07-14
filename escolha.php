<?php
global $genesis;
if (is_null($genesis))
    require_once("inc/global.php");

GF::import(array("perfil"));

$header = new GHeader("Escolher Perfil", false);
$header->addMetas('<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=4">');
//$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery331/jquery-3.3.1.min.js'));
$header->addScriptInicio(URL_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/jquery351/jquery-3.5.1.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'js/functions.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'js/functions.js'));
$header->addScript(URL_SYS_TEMA . 'js/jquery.maskedinput.min.js?' . filemtime(ROOT_SYS_TEMA . 'js/jquery.maskedinput.min.js'));
$header->addScript(URL_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'plugins/maskedinput/jquery.mask.js'));
$header->addCSS('https://fonts.googleapis.com/css?family=Roboto:400,500');
$header->addCSS(URL_SYS_TEMA_GLOBAL . 'css/style.min.css?' . filemtime(ROOT_SYS_TEMA_GLOBAL . 'css/style.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/login.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/login.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/cores.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/cores.min.css'));
$header->addCSS(URL_SYS_TEMA . 'css/bootstrap.min.css?' . filemtime(ROOT_SYS_TEMA . 'css/bootstrap.min.css'));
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
    echo '<script>window.location = "' . $url . '";</script>';
}

$mysql = new GDbMysql();
$opt_pef_var_descricao = $mysql->executeCombo("SELECT pef_int_codigo, pef_var_descricao FROM perfil pef WHERE pef_cha_status = 'A' AND EXISTS (SELECT 1 FROM perfil_troca pt RIGHT OUTER JOIN usuario usu ON (pt.pef_int_codigo = usu.pef_int_codigo) WHERE (pt.pef_int_codigo_troca = pef.pef_int_codigo OR usu.pef_int_codigo = pef.pef_int_codigo) AND usu.usu_int_codigo = ?) ORDER BY pef_var_descricao;", array("i", $usuario->getUsu_int_codigo()));

$form = new GForm();
?>
<div class="fundoImagem"></div>
<div class="filtroCor">
    <div class="container" style="max-width: 387px;">
        <div class="row">
            <div class="col-lg-12" style="margin-bottom: 30px;text-align: center;">
                <div class="col-lg-12 caixaLogoTransparente">
                    <a href="<?php echo URL_SYS; ?>" alt="vai para o <?php echo SYS_NOME; ?>" title="vai para o <?php echo SYS_NOME; ?>"><img style="margin:auto" class="animated fadeInDown img-responsive" src="<?php echo LOGO_HORIZONTAL; ?>" /></a>
                </div>
            </div>
        </div>
        <div class="row" style="margin: auto;float: none;">
            <?php
            if (count($opt_pef_var_descricao)) {
                ?>
                <div id="login-box" class="login-box visible col-lg-12 animated bounceIn">
                    <div class="caixa">
                        <?php echo $form->open("form_escolha", "post", "_self", false, false, "UTF-8", "", ' autocomplete="off"'); ?>
                        <div class="row">
                            <div class="col-lg-12"><div class="titulo"><i class="ace-icon fa fa-user-secret icon-animated-vertical"></i> Escolha o Perfil</div></div>
                            <?php echo $form->addInput("hidden", "acao", false, array("value" => "escolha")); ?>

                            <div class="col-lg-12">
                                <label class="block clearfix">
                                    <span class="block input-icon input-icon-right">
                                        <?php echo $form->addSelect("pef_int_codigo", $opt_pef_var_descricao, buscarCookie("filtro_perfil", $pef_int_codigo), "Perfil", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"), false, false); ?>
                                    </span>
                                </label>
                            </div>

                            <div class="col-lg-12">
                                <button type="button" id="btn_escolha" class="btn btn-block btn-primary">Escolher</button>
                            </div>
                        </div>
                        <?php echo $form->close(); ?>
                    </div><!-- /.caixa -->
                </div><!-- /.login-box -->
                <?php
            } else {
                ?>
                <div class="col-lg-12 animated fadeInUp text-center texto-grande">
                    <div class="linha error"><strong>Nenhum perfil disponível.</strong></div>
                    <div class="linha">
                        <div class="botaoVoltar" onClick="location.href = '<?php echo URL_SYS; ?>'">Voltar para a página inicial</div>
                    </div>
                </div>
            <?php } ?>
        </div><!-- /.row -->
    </div><!-- /.container -->
</div><!-- /.filtroCor -->
<div class="bordaTopo"></div>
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
        jQuery(":input:visible:enabled:not([readonly='readonly']):not('.nav-search-input'):first").focus();

        jQuery("#btn_escolha").click(function () {
            if (jQuery("#form_escolha").gValidate()) {
                setParametroCookie('filtro_perfil', jQuery('#pef_int_codigo').val());
                jQuery.gAjax.exec("<?php echo URL_SYS; ?>inc/exe/usuario.php", jQuery("#form_escolha").serializeArray(), "jQuery.gDisplay.loadStart('HTML'); jQuery('#form_escolha').submit();", "", false);
            }
        });

        // classe de animação
        setTimeout(function () {
            $cxLogin.removeClass("animated").removeClass("fadeInUp");
        }, 1000);
    });
</script>