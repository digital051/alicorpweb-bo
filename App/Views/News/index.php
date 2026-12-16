<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_privacidad.webp" class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_privacidad.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-noticias">
    <div class="container card-grid">
        <div class="row">
            <?php
            $paisimage = '';
            switch ($idPais) {
                case '1':
                    $paisimage = 'bandera-peru.svg';
                    break;
                case '2':
                    $paisimage = 'bandera-bolivia.svg';
                    break;
                case '3':
                    $paisimage = 'bandera-ecuador.svg';
                    break;
            }
            ?>
            <div class="title mb-5">
                <h1 class="color-rojo svg m-0">News</h1>
                <img src="<?php echo URL_PATH; ?>/images/<?php echo $paisimage;?>" width="32" height="32" alt="bandera">
            </div>
        </div>
        <?php if($idPais == '1'):?>
            <div class="container mb-5">
                <div class="row">
                    <div class="col-12">
                        <div class="alert-message d-flex justify-content-center align-items-center" role="alert">
                            <p>To contact our media and press team, reach out to Dora Vallejos and Sara Rivera: <a href="mailto:comexterna@alicorp.com.pe">comexterna@alicorp.com.pe</a></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif($idPais == '2'): ?>
            <div class="container mb-5">
                <div class="row">
                    <div class="col-12">
                        <div class="alert-message d-flex justify-content-center align-items-center" role="alert">
                            <p>To contact our media and press team, reach out to Cynthia Valencia and Sara Rivera: <a href="mailto:alicorpbolivia@alicorp.com.bo">alicorpbolivia@alicorp.com.bo</a></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif($idPais == '3'): ?>
            <div class="container mb-5">
                <div class="row">
                    <div class="col-12">
                        <div class="alert-message d-flex justify-content-center align-items-center" role="alert">
                            <p>To contact our media and press team, reach out to Dora Vallejos and Marilyn Puente: <a href="mailto:comexterna@alicorp.com.pe">comexterna@alicorp.com.pe</a></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="row">
            <?php
            $slug_pais = [
                '1' => 'pe',
                '2' => 'bol',
                '3' => 'ecu'
            ];
            ?>
            <?php if ($dos_noticias): ?>
                <?php foreach ($dos_noticias as $new): ?>
                    <div class="col-lg-6 mb-5 wow fadeIn" data-wow-delay=".1s" data-wow-duration="1s">
                        <a href="<?php echo URL_PATH ?>/en/news/<?php echo $new['slug'] ?>">
                            <div class="card card-grid card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo htmlspecialchars(resolve_media_file_url($new['image_mobile']), ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid" alt="<?php echo $new['titulo'] ?>">
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="position-relative w-100">
                                        <!-- Card category -->
                                        <div class="fecha"><?php echo date("d/m/Y", strtotime($new['fch_publicacion']))  ?></div>
                                        <!-- Card title -->
                                        <div class="card-info-header mb-3">
                                            <h2 class="text-white mb-3"><?php echo $new['titulo'] ?></h2>
                                            <p>Learn more in the following article</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="wrapper-filtro-noticias" id="filtro-noticias">
        <div class="container">
            <form action="" name="search-form" id="search-form" method="get">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="select">
                            <select class="form-select" name="anio" id="anio" aria-label="Default select example">
                                <?php foreach ($anios as $anio):
                                    $selected = isset($_GET['anio']) ? ($anio == $_GET['anio'] ? 'selected':''):''; ?>
                                    <option value="<?php echo $anio ?>" <?php echo $selected; ?>><?php echo $anio ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="select">
                            <select class="form-select" name="mes" id="mes" aria-label="Default select example">
                                <option value="" selected>Choose a month</option>
                                <?php foreach ($meses as $mes):
                                    $selected = isset($_GET['mes']) ? ($mes == $_GET['mes'] ? 'selected':''):''; ?>
                                    <option value="<?php echo $mes ?>" <?php echo $selected; ?>><?php echo $mes ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="select">
                            <select class="form-select" name="categoria" id="categoria" aria-label="Default select example">
                                <option value="" selected>Choose a category</option>
                                <?php foreach ($categorias as $cat):
                                    $selected = isset($_GET['categoria']) ? ($cat == $_GET['categoria'] ? 'selected':''):''; ?>
                                    <option value="<?php echo $cat ?>" <?php echo $selected; ?>><?php echo $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="container pt-4 pb-5">
            <div class="row mb-4">
                <?php foreach ($result_noticias as $k => $new): ?>
                    <div class="col-md-4 mb-5">
                        <a href="<?php echo URL_PATH ?>/en/news/<?php echo $new['slug'] ?>">
                            <div class="item-noticia-thumb">
                                <img src="<?php echo htmlspecialchars(resolve_media_file_url($new['image_mobile']), ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid mb-4" alt="foto">
                                <span><?php echo date("d/m/Y", strtotime($new['fch_publicacion']))  ?></span>
                                <p><?php echo $new['titulo'] ?></p>
                                <small>Learn more in the following article</small>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="row">
                <div class="col-12 d-flex justify-content-center">
                    <nav aria-label="Page navigation example" class="text-center">

                        <?php if(isset($_GET['anio'])): ?>
                            <?php echo $paginator->page_links('?','&anio='.$_GET['anio'].'&mes='.$_GET['mes'].'&categoria='.$_GET['categoria']); ?>
                        <?php else : ?>
                            <?php echo $paginator->page_links(); ?>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
