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
                            <a href="documentacion-politicas" class="active">Nuestras políticas</a>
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
                    <h1 class="svg color-rojo mb-4">Nuestras Políticas</h1>
                    <p>
                        Creemos en una cultura basada en nuestros valores corporativos, los cuales nos guían en cada paso que damos y nos han llevado hasta donde estamos el día de hoy; Por ello, al ser parte de Alicorp, hemos asumido compromisos éticos los cuales asegurar el cumplimiento de los lineamientos y políticas de la empresa.
                    </p>
                    <h2>
                        Alicorp
                    </h2>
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
                    </ul>
                    <h2 class="pt-3">
                        Industrias del Espino
                    </h2>
                     <ul class="list-documentacion">
                        <li>
                            Política ambiental
                            <a href="https://www.alicorp.com.pe/media/documents/ide_politica_ambiental_2026.pdf" target="_blank"><span>Descargar</span></a>
                        </li>
                        <li>
                            Política de abastecimiento responsable
                            <a href="https://www.alicorp.com.pe/media/documents/ide_politica_de_abastecimiento_responsable_2026.pdf" target="_blank"><span>Descargar</span></a>
                        </li>
                        <li>
                            Política de derechos humanos
                            <a href="https://www.alicorp.com.pe/media/documents/ide_politica_de_derechoshumanos_2026.pdf" target="_blank"><span>Descargar</span></a>
                        </li>
                        <li>
                            Política integrada de los sistemas de gestión
                            <a href="<?php echo URL_STORAGE; ?>/media/PDF/ide-politica-de-calidad-e-inocuidad-de-los-alimentos-y-medio-ambiente-2026.pdf" target="_blank"><span>Descargar</span></a>
                        </li>
                        <li>
                            Política de Calidad, Inocuidad de los Alimentos y Ambiental
                            <a href="https://www.alicorp.com.pe/media/documents/politica-calidad-inocuidad-alimentos-ambiental-noviembre-2025.pdf" target="_blank"><span>Descargar</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>