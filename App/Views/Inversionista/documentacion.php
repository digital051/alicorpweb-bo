<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp" class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp" class="img-fluid d-lg-none" alt="rwd">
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
                            <a href="documentacion" class="active">Nuestros documentos</a>
                        </li>
                        <li>
                            <a href="documentacion-politicas">Nuestras políticas</a>
                        </li>
                        <li>
                            <a href="documentacion-procedimientos">Nuestros procedimientos</a>
                        </li>
                        <li>
                            <a href="documentacion-reglamentos">Nuestros reglamentos</a>
                        </li>
                        <li>
                            <a href="documentacion-otros">Otros documentos</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-rojo mb-4">Nuestros Documentos</h1>
                    <p>
                        La sociedad distribuirá dividendos una vez al año, los que deberán ser acordados por la junta de accionistas. Los dividendos no serán menores al 10% de las utilidades del ejercicio, serán distribuidos en efectivo y se determinarán en función de los requerimientos de inversión y de la situación financiera de la empresa.
                    </p>
                    <ul class="list-documentacion">
                        <?php foreach ($total as $item): ?>
                            <li>
                                <?php echo htmlspecialchars($item['titulo']); ?>
                                <?php
                                $url = resolve_public_file_url($item['url_pdf']);

                                // Determinar si es un archivo descargable
                                $path = parse_url($url, PHP_URL_PATH);
                                $extension = pathinfo($path, PATHINFO_EXTENSION);

                                // Si tiene una extensión válida, mostrar "Descargar", de lo contrario "Ver todo"
                                $textoEnlace = (!empty($extension) && strlen($extension) <= 5) ? 'Descargar' : 'Ver todo';
                                ?>
                                <a href="<?php echo htmlspecialchars($url); ?>" target="_blank">
                                    <span><?php echo $textoEnlace; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>

                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>