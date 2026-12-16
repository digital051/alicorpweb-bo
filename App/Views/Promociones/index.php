<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_promociones.webp"
                 class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_promociones.webp"
                 class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>

<section class="seccion-interna-general-menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="menu-categorias">
                    <h2 class="mb-4">Categorías</h2>
                    <ul>
                        <li>
                            <a href="terminos-y-condiciones">Términos y condiciones</a>
                        </li>
                        <li>
                            <a href="politicas-de-privacidad">Políticas de privacidad</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH ?>/pe/es/oficial-de-datos-personales">Oficial de datos personales</a>
                        </li>
                        <li>
                            <a href="promociones" class="active">Legales promociones</a>
                        </li>
                        <li>
                            <a href="consentimiento-de-cookies">Consentimiento de cookies</a>
                        </li>
                        <li>
                            <a href="consentimiento-de-uso-adicional">Consentimiento de uso adicional</a>
                        </li>
                        <li>
                            <a href="clausula-informativa-de-videovigilancia">Cláusula informativa de
                                videovigilancia</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-rojo mb-4">Legales promociones</h1>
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