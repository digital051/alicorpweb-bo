<section class="seccion-home-banner franja">
    <div class="slider-home-banner owl-carousel owl-theme">
        <?php foreach ($result_banner as $b => $bann): ?>
            <?php
            $isFirstBanner = ((int)$b === 0);
            $bannerDesktopSrc = resolve_media_file_url($bann['imagen_web']);
            $bannerMobileSrc = resolve_media_file_url($bann['imagen_mobile']);
            $bannerDesktopAttrs = image_performance_attributes($bann['imagen_web'], $isFirstBanner, 1920, 500);
            $bannerMobileDimensions = image_dimensions_attributes($bann['imagen_mobile'], 780, 400);
            ?>
            <?php if (!empty($bann['titulo'])): ?>
                <div class="item">
                    <picture>
                        <source media="(max-width: 991.98px)"
                                srcset="<?php echo htmlspecialchars($bannerMobileSrc, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $bannerMobileDimensions; ?>>
                        <img src="<?php echo htmlspecialchars($bannerDesktopSrc, ENT_QUOTES, 'UTF-8'); ?>"
                             class="img-fluid" alt="banner home"<?php echo $bannerDesktopAttrs; ?>>
                    </picture>
                    <div class="wrapper-slider pt-4">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="wrapper-slider-texto">
                                        <div class="slide-head mb-2"><?php echo $bann['encabezado'] ?></div>
                                        <h2 class="mb-4"><?php echo $bann['titulo'] ?></h2>
                                        <div class="slide-description mb-4"><?php echo $bann['desc_corta'] ?></div>
                                        <div class="slide-description mb-4"><?php echo $bann['descripcion'] ?></div>
                                        <?php if (!empty($bann['url'])): ?>
                                            <?php
                                            $url = $bann['url'];
                                            $esYoutube = strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false;
                                            $claseBtn = $esYoutube ? 'btn btn-lg btn-red' : 'btn btn-sm btn-red';
                                            $textoBtn = $esYoutube ? 'Escúchala aquí' : 'Ver más';
                                            ?>
                                            <a href="<?php echo $url ?>" class="<?php echo $claseBtn; ?>" target="_blank">
                                                <?php echo $textoBtn; ?>
                                            </a>
                                        <?php endif; ?>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="item">
                    <a href="<?php echo $bann['url'] ?>">
                        <picture>
                            <source media="(max-width: 991.98px)"
                                    srcset="<?php echo htmlspecialchars($bannerMobileSrc, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $bannerMobileDimensions; ?>>
                            <img src="<?php echo htmlspecialchars($bannerDesktopSrc, ENT_QUOTES, 'UTF-8'); ?>"
                                 class="img-fluid" alt="web"<?php echo $bannerDesktopAttrs; ?>>
                        </picture>
                    </a>
                </div>
            <?php endif ?>
        <?php endforeach; ?>
    </div>
</section>
<section class="seccion-home-bienvenida">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 mb-5 wow fadeInDown" data-wow-delay=".2s">
                <div class="wrapper-texto">
                    <h1 class="svg mb-3">Bienvenidos a <span>Alicorp</span></h1>
                    <a href="<?php echo URL_PATH ?>/pe/es/nosotros" class="btn btn-lg btn-red">Quiénes somos</a>
                </div>
            </div>
            <div class="col-xl-6 px-5 wow fadeInDown" data-wow-delay=".5s">
                <p class="text-center">
                    Empezamos como una compañía de aceite y jabones, nos expandimos al rubro de alimentos, cuidado del
                    hogar y personal. Hoy alimentamos el crecimiento de cada país donde estamos y mejoramos la calidad
                    de vida de nuestros colaboradores, proveedores, inversionistas, consumidores y comunidades.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="seccion-home-noticias">
    <div class="container">
        <h2 class="svg text-center mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="2s">Noticias</h2>
        <div class="row">
            <?php foreach ($result_noticias as $k => $new): ?>
                <?php
                $newsImageSrc = resolve_media_file_url($new['image_mobile']);
                $newsImageAttrs = image_performance_attributes($new['image_mobile'], false, 1200, 630);
                ?>
                <div class="col-xl-4 mb-5 wow fadeIn" data-wow-delay=".1s" data-wow-duration="1s">
                    <a href="<?php echo URL_PATH ?>/pe/es/noticias/<?php echo $new['slug'] ?>">
                        <div class="item-noticia-thumb">
                            <img src="<?php echo htmlspecialchars($newsImageSrc, ENT_QUOTES, 'UTF-8'); ?>"
                                 class="img-fluid mb-4" alt="noticias"<?php echo $newsImageAttrs; ?>>
                            <span><?php echo date("d/m/Y", strtotime($new['fch_publicacion'])) ?></span>
                            <p><?php echo $new['titulo'] ?></p>
                            <div class="btn btn-outline-red btn-sm">Ver más</div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row">
            <div class="col-12 mb-3">
                <h2 class="svg text-center mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="2s">Nuestras marcas</h2>
                <div class="slider-marcas owl-carousel owl-theme">
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_primor.webp" class="img-fluid" alt="primor"<?php echo image_performance_attributes('/images/marcas/marcas_primor.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_donvittorio.webp" class="img-fluid" alt="don"<?php echo image_performance_attributes('/images/marcas/marcas_donvittorio.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_alacena.webp" class="img-fluid" alt="alacena"<?php echo image_performance_attributes('/images/marcas/marcas_alacena.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_casino.webp" class="img-fluid" alt="casino"<?php echo image_performance_attributes('/images/marcas/marcas_casino.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_bolivar.webp" class="img-fluid" alt="bolivar"<?php echo image_performance_attributes('/images/marcas/marcas_bolivar.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                        <img src="<?php echo URL_PATH ?>/images/marcas/marcas_amaras.webp" class="img-fluid" alt="amaras"<?php echo image_performance_attributes('/images/marcas/marcas_amaras.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_famosa.webp" class="img-fluid"  alt="famosa"<?php echo image_performance_attributes('/images/marcas/marcas_famosa.webp', false, 520, 414); ?>>
                    </div>
                     <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_nicolini.webp" class="img-fluid"  alt="nicolini"<?php echo image_performance_attributes('/images/marcas/marcas_nicolini.webp', false, 520, 414); ?>>
                    </div>
                     <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_primavera.webp" class="img-fluid" alt="primavera"<?php echo image_performance_attributes('/images/marcas/marcas_primavera.webp', false, 520, 414); ?>>
                    </div>
                     <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_macbel.webp" class="img-fluid" alt="macbel"<?php echo image_performance_attributes('/images/marcas/marcas_macbel.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_crisol.webp" class="img-fluid" alt="crisol"<?php echo image_performance_attributes('/images/marcas/marcas_crisol.webp', false, 520, 414); ?>>
                    </div>
                    <div class="item">
                       <img src="<?php echo URL_PATH ?>/images/marcas/marcas_sapolio_pro.webp" class="img-fluid" alt="sapolio"<?php echo image_performance_attributes('/images/marcas/marcas_sapolio_pro.webp', false, 520, 414); ?>>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-home-negocios">
    <div class="container">
        <h2 class="svg mb-5 text-center wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">Nuestros Negocios</h2>
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="slider-items-dividendos owl-carousel owl-theme">
                    <div class="item wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                        <a href="<?php echo URL_PATH ?>/pe/es/productos/consumo-masivo">
                            <div class="card card-grid card-grid-sm card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inicio/inicio_600x300_consumomasivo.webp"
                                         alt="consumo"<?php echo image_performance_attributes('/images/inicio/inicio_600x300_consumomasivo.webp', false, 600, 300); ?>>
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="card-wrapper">
                                        <!-- Card title -->
                                        <div class="card-info-header text-center">
                                            <h3>Consumo masivo</h3>
                                            <p>Alimentos, cuidado del hogar y cuidado personal</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="item wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                        <a href="<?php echo URL_PATH ?>/pe/es/productos/alicorp-b2b">
                            <div class="card card-grid card-grid-sm card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inicio/inicio_600x300_alicorpb2b.webp"
                                         alt="b2b"<?php echo image_performance_attributes('/images/inicio/inicio_600x300_alicorpb2b.webp', false, 600, 300); ?>>
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="card-wrapper">
                                        <!-- Card title -->
                                        <div class="card-info-header text-center">
                                            <h3>Alicorp Soluciones - B2B</h3>
                                            <p>Ingredientes e insumos para los sectores de panificación, gastronomía y
                                                grandes industrias</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="item wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                        <a href="<?php echo URL_PATH ?>/pe/es/productos/acuicultura">
                            <div class="card card-grid card-grid-sm card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inicio/inicio_600x300_acuicultura.webp"
                                         alt="agricultura"<?php echo image_performance_attributes('/images/inicio/inicio_600x300_acuicultura.webp', false, 600, 300); ?>>
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="card-wrapper">
                                        <!-- Card title -->
                                        <div class="card-info-header text-center">
                                            <h3>Acuicultura</h3>
                                            <p>Alimentos balanceados para camarón, salmón y peces</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
<!--                    <div class="item wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">-->
<!--                        <div class="card card-grid card-grid-sm card-bg-scale">-->
<!--                            <div class="card-overlay-image">-->
<!--                                <img src="--><?php //echo URL_PATH ?><!--/images/inicio/inicio_600x300_molienda.webp" alt="">-->
<!--                            </div>-->
<!--                            <div class="card-img-overlay d-flex p-3 p-sm-4">-->
<!--                                <div class="card-wrapper">-->
<!--                                    <div class="card-info-header text-center">-->
<!--                                        <h2>Molienda</h2>-->
<!--                                        <p>Harinas y aceites refinados elaborados a partir de semillas de girasol y soya</p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-home-sostenibilidad">
    <div class="container pt-4">
        <h2 class="svg text-center mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="2s">Sostenibilidad</h2>
    </div>
</section>
<section class="seccion-media p-0 seccion-media-a">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 p-5">
                <div class="box-content">
                    <!--<h3>Nuestros pilares de sostenibilidad</h3>-->
                    <h2 class="color-naranja">Nuestra estrategia de sostenibilidad</h2>
                    <p>
                        Responde a un proceso de análisis de la materialidad de los temas ambientales, sociales y de gobierno corporativo (ASG), vinculados a las operaciones de Alicorp.
                    </p>
                    <a href="<?php echo URL_PATH ?>/pe/es/sostenibilidad" class="btn btn-lg btn-outline-red mb-5">Ver más</a> 
                </div>
            </div>
            <div class="hero-img">
                <img src="<?php echo URL_PATH ?>/images/sostenibilidad/1280x320_sostenibilidad_bienestar.webp" alt="bienestar" class="img-fluid position-absolute"<?php echo image_performance_attributes('/images/sostenibilidad/1280x320_sostenibilidad_bienestar.webp', false, 1280, 320); ?>>
            </div>
        </div>
    </div>
</section>
<section class="seccion-home-sostenibilidad">
    <div class="container pt-5">
        
        <!--<div class="slider-items-sostenibilidad owl-carousel owl-theme mb-5">
            <div class="item mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                <a href="<?php echo URL_PATH ?>/pe/es/sostenibilidad">
                    <div class="card card-grid card-grid-lg card-bg-scale">
                        <div class="card-overlay-image">
                            <div class="title">
                                <h2 class="color-blanco">Bienestar</h2>
                            </div>
                            <div class="link">
                                <span class="material-symbols-outlined">
                                    expand_circle_right
                                </span>
                            </div>
                            <img src="<?php echo URL_PATH ?>/images/inicio/364x500_sosteniblidad_bienestar.webp" alt="">
                        </div>
                        <div class="card-img-overlay d-flex">
                            <div class="card-wrapper d-flex justify-content-between flex-column">
                               
                                <div class="card-info-header">
                                    <h2 class="text-black mb-4">Bienestar</h2>
                                    <p>Impulsar una vida de bienestar e inclusión para nuestra gente y consumidor.</p>
                                </div>
                                <div class="btn btn-outline-red btn-sm">
                                    Ver más
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="item mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                <a href="<?php echo URL_PATH ?>/pe/es/sostenibilidad">
                    <div class="card card-grid card-grid-lg card-bg-scale">
                        <div class="card-overlay-image">
                            <div class="title">
                                <h2 class="color-blanco">Desarrollo de<br> las comunidades</h2>
                            </div>
                            <div class="link">
                                <span class="material-symbols-outlined">
                                    expand_circle_right
                                </span>
                            </div>
                            <img src="<?php echo URL_PATH ?>/images/inicio/364x500_sosteniblidad_comunidades.webp" alt="">
                        </div>
                        <div class="card-img-overlay d-flex">
                            <div class="card-wrapper d-flex justify-content-between flex-column">
                              
                                <div class="card-info-header">
                                    <h2 class="text-black mb-4">Desarrollo de las comunidades</h2>
                                    <p>Articular ecosistemas y desarrollar capacidades productivas y empresariales de
                                        proveedores y clientes.</p>
                                </div>
                                <div class="btn btn-outline-red btn-sm">
                                    Ver más
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="item mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="3s">
                <a href="<?php echo URL_PATH ?>/pe/es/sostenibilidad">
                    <div class="card card-grid card-grid-lg card-bg-scale">
                        <div class="card-overlay-image">
                        <div class="title">
                                <h2 class="color-blanco">Cuidado del<br>ambiente</h2>
                            </div>
                            <div class="link">
                                <span class="material-symbols-outlined">
                                    expand_circle_right
                                </span>
                            </div>
                            <img src="<?php echo URL_PATH ?>/images/inicio/364x500_sosteniblidad_ambiente.webp"
                                 class="img-fluid" alt="">
                        </div>
                        <div class="card-img-overlay d-flex">
                            <div class="card-wrapper d-flex justify-content-between flex-column">
                               
                                <div class="card-info-header">
                                    <h2 class="text-black mb-4">Cuidado del<br>ambiente</h2>
                                    <p>Promover el cuidado del ambiente para impactar positivamente en nuestro
                                        planeta.</p>
                                </div>
                                <div class="btn btn-outline-red btn-sm">
                                    VER MÁS
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="item mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                <a href="<?php echo URL_PATH ?>/pe/es/sostenibilidad">
                    <div class="card card-grid card-grid-lg card-bg-scale">
                        <div class="card-overlay-image">
                            <div class="title">
                                <h2 class="color-blanco">Factores<br> estructurales</h2>
                            </div>
                            <div class="link">
                                <span class="material-symbols-outlined">
                                    expand_circle_right
                                </span>
                            </div>
                            <img src="<?php echo URL_PATH ?>/images/inicio/364x500_sosteniblidad_estructurales.webp" alt="">
                        </div>
                        <div class="card-img-overlay d-flex">
                            <div class="card-wrapper d-flex justify-content-between flex-column">
                               
                                <div class="card-info-header">
                                    <h2 class="text-black mb-4">Bienestar</h2>
                                    <p>Impulsar una vida de bienestar e inclusión para nuestra gente y consumidor.</p>
                                </div>
                                <div class="btn btn-outline-red btn-sm">
                                    Ver más
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>-->
        <div class="row d-flex justify-content-between card-widget-last">
            <div class="col-lg-5 mb-5">
                <a href="https://oportunidadesalicorp.com/" target="_blank">
                    <div class="card-widget-item">
                        <figure class="mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            <img src="<?php echo URL_PATH ?>/images/inicio/inicio_480x200_oportunidades.webp"
                                 class="img-fluid w-100" alt="oportunidad"<?php echo image_performance_attributes('/images/inicio/inicio_480x200_oportunidades.webp', false, 480, 200); ?>>
                        </figure>
                        <h2 class="text-red wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            Oportunidades Alicorp
                        </h2>
                        <p class="wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            En Alicorp buscamos talentos que cambien el mundo ¿Estás listo para tu nuevo reto
                            profesional? Encuentra todas nuestras ofertas laborales aquí. 
                        </p>
                    </div>
                </a>
            </div>
            <div class="col-lg-5 mb-5">
                <a href="/es/inversionistas">
                    <div class="card-widget-item">
                        <figure class="mb-5 wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            <img src="<?php echo URL_PATH ?>/images/inicio/inicio_480x200_inversionistas.webp"
                                 class="img-fluid w-100" alt="inversionista"<?php echo image_performance_attributes('/images/inicio/inicio_480x200_inversionistas.webp', false, 480, 200); ?>>
                        </figure>
                        <h2 class="text-red wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            Inversionistas
                        </h2>
                        <p class="text-justify wow fadeIn" data-wow-delay=".2s" data-wow-duration="1s">
                            Conoce más sobre nuestros reportes financieros, gobierno corporativo e información relevante
                            de Alicorp.
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
