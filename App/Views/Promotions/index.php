<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_promociones.webp"
                 class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_promociones.webp"
                 class="img-fluid d-lg-none" alt="alt">
        </div>
    </div>
</section>

<section class="seccion-interna-general-menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="menu-categorias">
                     <h2 class="mb-4">Categories</h2>
                    <ul>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/terms-and-conditions" >Terms and conditions</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/privacy-policies">Privacy policies</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/promotions" class="active">Legal promotions</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/cookie-consent">Consentimiento de cookies</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/cadditional-use-consent">Consent for Additional Use</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/en/video-surveillance-information-clause">Video Surveillance Informative Clause</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-rojo mb-4">Legal promotions</h1>
                    <div class="wrapper-list-box">
                        <?php foreach ($result_promo as $k => $promo): ?>
                            <div class="wrapper-list-box">
                                <a href="<?php echo URL_PATH ?>/pe/es/promociones/<?php echo $promo['slug'] ?>">
                                    <div class="box-item">
                                        <div class="item-texto">
                                            <h3><?php echo $promo['titulo'] ?></h3>
                                            <p><?php echo $promo['desc_corta'] ?></p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="row">
                        <div class="col-12 d-flex justify-content-center">
                            <nav aria-label="Page navigation example" class="text-center">
                                <?php echo $paginator->page_links(); ?>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>