<section class="seccion-interna-banner-noticia franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo htmlspecialchars(resolve_media_file_url($noticia['image_desk']), ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid d-none d-lg-block" alt="<?php echo $noticia['titulo'] ?>">
            <img src="<?php echo htmlspecialchars(resolve_media_file_url($noticia['image_mobile']), ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid d-lg-none" alt="<?php echo $noticia['titulo'] ?>">
            <div class="wrapper-titulo">
                <div class="container">
                    <h1 class="mb-4"><?php echo $noticia['titulo'] ?></h1>
                    <p><?php echo $noticia['desc_corta'] ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-interna-contenido-noticias">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12  col-lg-8 d-flex justify-content-between mb-5">
                <div class="fecha">
                    <?php echo date("d/m/Y", strtotime($noticia['fch_publicacion']))  ?>
                </div>
<!--                <div class="redes-sociales">-->
<!--                    <ul class="d-flex">-->
<!--                        <li>-->
<!--                            <a href="https://www.facebook.com/dialog/share?app_id=--><?php //echo FB_APP_ID ?><!--&display=popup&href=--><?php //echo URL_PATH .'/pe/es/noticias/'. $noticia['slug'] ?><!--" target="_blank" class="btn-social mx-3"><i class="fab fa-fw fa-facebook-f"></i></a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="--><?php //echo 'https://twitter.com/intent/tweet?url=' . URL_PATH .'/pe/es/noticias/'. $noticia['slug'] . '&text=' . $noticia['titulo'] . '&display=popup' ?><!--" target="_blank" class="btn-social mx-3"><i class="fab fa-fw fa-twitter"></i></a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="--><?php //echo 'https://www.linkedin.com/sharing/share-offsite/?url=' . URL_PATH .'/pe/es/noticias/'. $noticia['slug'] ?><!--" target="_blank"  class="btn-social mx-3"><i class="fab fa-fw fa-linkedin-in"></i></a>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <?php echo $noticia['contenido'] ?>
            </div>
        </div>
    </div>
</section>