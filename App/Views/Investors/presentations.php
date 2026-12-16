<section class="internal-section-banner stripe">
    <div class="internal-banner-slider">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp" class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="internal-section-general">
    <div class="container other-presentations-section">
        <div class="row">
            <h1 class="svg red-color text-center mb-5">Other Presentations</h1>
            <div>
                <?php foreach ($total as $item): ?>
                    <div class="row mb-5">
                        <div class="col-lg-3">
                            <img src="<?php echo URL_PATH ?>/images/inversionistas/img_thmb_presentacion.webp"
                                 class="img-fluid mb-3 w-100" alt="presentacion">
                        </div>
                        <div class="col-lg-9">
                            <h3><?php echo htmlspecialchars($item['titulo']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($item['contenido'])); ?></p>
                            <a href="<?php echo htmlspecialchars(resolve_public_file_url($item['url_pdf']), ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn-link-descargar" target="_blank">
                                <span>Downloads</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
</section>
