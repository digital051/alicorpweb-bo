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
                            <a href="documentacion">Nuestros documentos</a>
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
                            <a href="documentacion-otros" class="active">Otros documentos</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-rojo mb-4">Otros Documentos</h1>
                    <ul class="list-documentacion">
                        <?php foreach ($total as $item): ?>
                            <li>
                                <?php echo htmlspecialchars($item['titulo']); ?>
                                <?php
                                // Construir la ruta con "/media/" y lo que viene de la base de datos
                                $url = resolve_public_file_url($item['url_pdf']);
                                ?>
                                <a href="<?php echo htmlspecialchars($url); ?>" target="_blank">
                                    <span>Descargar</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            Aviso Público Informativo SMV
                            <a href="/media/documents/Aviso-Público-Informativo-Alicorp-SAA.pdf" target="_blank">
                                <span>Descargar</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>