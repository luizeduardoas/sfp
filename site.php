<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/inc/global.php");

GF::import(array("banner", "galeria", "foto", "popup"));

$header = new GHeaderSite(SYS_SLOGAN);
$header->addLib(array("colorbox"));
$header->show(false, 'inicio', false, true);
/* -------------------------------------------------------------------------- */

$arrBanners = array();
/* @var $banner Banner */
$bannerDao = new BannerDao();
$arrBanners['TOPO'] = $bannerDao->select("WHERE ban.ban_var_local = 'topo' AND NOW() BETWEEN ban_dti_inicio AND ban_dti_termino ORDER BY ban_int_ordem ASC");

$form = new GForm();
if (count($arrBanners['TOPO'])) {
// <editor-fold defaultstate="collapsed" desc="Banners">
    ?>
    <!-- banners -->
    <div id="slidesIndex" class="carousel slide carousel-fade" data-ride="carousel">
        <!-- forma -->
        <div class="forma">
            <img src="<?php echo URL_SYS_TEMA_SITE; ?>images/banners/forma.png" alt="" class="img-fluid"/>
        </div>

        <!-- slides -->
        <div class="carousel-inner">
            <?php
            $primeiro = true;
            foreach ($arrBanners['TOPO'] as $banner) {
                ?>
                <div class="carousel-item <?php echo ($primeiro) ? 'active' : ''; ?> bg<?php echo $banner->getBan_var_fundo(); ?>">
                    <div class="conteudo">
                        <div class="recipiente <?php echo $banner->getBan_var_alinhamento(); ?>">
                            <a href="<?php echo formataNvl($banner->getBan_var_link(), '#'); ?>">
                                <img src="<?php echo $banner->getBan_var_arquivo(); ?>" class="img-fluid animated <?php echo $banner->getBan_var_animacao(); ?>" alt="<?php echo $banner->getBan_var_titulo(); ?>">
                            </a>
                        </div>
                    </div>
                    <img src="<?php echo $banner->getBan_var_fundo(); ?>" class="img-fluid fundo" alt="<?php echo $banner->getBan_var_titulo(); ?>">
                </div>
                <?php
                $primeiro = false;
            }
            ?>
        </div>

        <!-- setas -->
        <a class="carousel-control-prev" href="#slidesIndex" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Anterior</span>
        </a>
        <a class="carousel-control-next" href="#slidesIndex" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Próximo</span>
        </a>
    </div>
    <?php
// </editor-fold>
}
?>

<main>

    <!-- hero area start -->
    <section class="hero__area hero__height d-flex align-items-center grey-bg-2 p-relative" style="min-height: 580px;">
        <div class="hero__shape">
            <img class="hero-1-circle" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-circle.png" alt="">
            <img class="hero-1-circle-2" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-circle-2.png" alt="">
            <img class="hero-1-dot-2" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-dot-2.png" alt="">
        </div>
        <div class="container">
            <div class="hero__content-wrapper mt-20">
                <div class="row align-items-center">
                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__content p-relative z-index-1">
                            <h3 class="hero__title">
                                <span>Foque no curso</span> do seu <span class="yellow-shape">sonho<img src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/yellow-bg.png" alt="yellow-shape"> </span> e deixe a preparação da redação com a gente!</h3>
                            <!--<p>Conheça universidades e instituições culturais, que compartilharão suas experiências.</p>-->
                            <a href="javascript:void(0);" onclick="redirecionar('<?php echo URL_SYS; ?>planos/');" class="e-btn">Nossos Cursos</a>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                        <div class="hero__thumb d-flex p-relative">
                            <div class="hero__thumb-shape">
                                <img class="hero-1-dot" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-dot.png" alt="">
                                <img class="hero-1-circle-3" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-circle-3.png" alt="">
                                <img class="hero-1-circle-4" src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/hero/hero-1-circle-4.png" alt="">
                            </div>
                            <div class="hero__thumb-big mr-30">
                                <iframe width="300" height="530" src="https://www.youtube.com/embed/ES98Kc8i0lo" title="Curso Pensar Plataforma de Correção e Estudos" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <!--<img src="<?php //echo URL_SYS_TEMA_SITE; ?>img/hero/hero-1.jpg" alt="">-->
                                <div class="hero__quote hero__quote-animation">
                                    <span>Amanhã é nosso</span>
                                    <h4>Um UP para a sua aprovação</h4>
                                </div>
                            </div>
                            <div class="hero__thumb-sm mt-50 d-none d-lg-block">
                                <img src="<?php echo URL_SYS_TEMA_SITE; ?>img/hero/hero-sm-1.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- hero area end -->

    <!-- events area start -->
    <section class="events__area pt-115 pb-120 p-relative">
        <div class="events__shape">
            <img class="events-1-shape" src="<?php echo URL_SYS_TEMA_SITE; ?>img/events/events-shape.png" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xxl-4 offset-xxl-4">
                    <div class="section__title-wrapper mb-60 text-center">
                        <h2 class="section__title">Como <span class="yellow-bg yellow-bg-big">Funciona<img src="<?php echo URL_SYS_TEMA_SITE; ?>img/shape/yellow-bg.png" alt=""></span></h2>
                        <p>Veja como é simples corrigir conosco.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                global $__arrayPassos;
                foreach ($__arrayPassos as $key => $val) {
                    ?>
                    <div class="col-xxl-10 offset-xxl-1 col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                        <div class="events__item mb-10 hover__active">
                            <div class="events__item-inner d-sm-flex align-items-center justify-content-between white-bg">
                                <div class="text-center events__content">
                                    <h3 class="events__title"><?php echo $key . '. ' . $val; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- events area end -->

    <?php
    include_once(ROOT_SYS_INC . 'load/pacotes.php');

    include_once(ROOT_SYS_INC . 'load/ofertas.php');

    if (buscarParametro("EXIBIR_SOBRE", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/sobre.php');
    }
    if (buscarParametro("EXIBIR_NUMEROS", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/contadores.php');
    }
    if (buscarParametro("EXIBIR_DEPOIMENTOS", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/depoimentos.php');
    }
    if (buscarParametro("EXIBIR_UNIVERSIDADES", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/universidades.php');
    }
    if (buscarParametro("EXIBIR_APROVADOS", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/aprovados.php');
    }
    if (buscarParametro("EXIBIR_PROFESSORES", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/professores.php');
    }
    if (buscarParametro("EXIBIR_NEWSLETTER", 'V') == 'V') {
        include_once(ROOT_SYS_INC . 'load/newsletter.php');
    }
    ?>
</main>    
<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooterSite();
$footer->show(false, 'inicio');
?>
<script>
    jQuery(document).ready(function () {
        jQuery("#btn_enviar").click(function () {
            if (jQuery("#formNewsletter").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'inc/exe/newsletter.php'; ?>", jQuery("#formNewsletter").serializeArray(), "window.location.reload();", "");
            }
        });
    });
    function comprar(identificador) {
        jQuery.gDisplay.loadStart('HTML');
        window.location = '<?php echo URL_SYS; ?>comprar/' + identificador;
    }
</script>