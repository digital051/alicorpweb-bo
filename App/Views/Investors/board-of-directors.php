<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp" class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-general">
    <div class="container seccion-directorio">
        <div class="row">
            <h1 class="svg color-rojo text-center mb-5">Board of Directors</h1>
        <div>
        <div class="row">
            <div class="col-12 mb-5">
                <p>
                    At the mandatory annual shareholders' meeting held on March 27, 2025, the following board members were elected for the period from March 2025 to March 2028.
                </p>
            </div>
        </div>

            <?php foreach ($total as $index => $director): ?>
                <?php if ($index % 2 == 0): ?>
                    <div class="row item-directorio">
                <?php endif; ?>
                <div class="col-lg-6">
                    <h3><?php echo htmlspecialchars($director['titulo']); ?></h3>
                    <p><?php echo htmlspecialchars($director['subtitulo']); ?></p>
                    <a href="javascript:;" class="btn-link-descargar" data-bs-toggle="modal" data-bs-target="#modal<?php echo $index; ?>">
                        <span>See more</span>
                    </a>
                </div>
                <?php if ($index % 2 == 1 || $index == count($total) - 1): ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
</section>

<!-- Generación de Modales -->
<?php foreach ($total as $index => $director): ?>
    <div class="modal fade" id="modal<?php echo $index; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $index; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 class="modal-title text-center"> <?php echo htmlspecialchars($director['titulo']); ?> </h4>
                    <h3 class="color-verde text-center mb-4"> <?php echo htmlspecialchars($director['subtitulo']); ?> </h3>
                    <p><?php echo nl2br(html_entity_decode($director['contenido'])); ?></p>
                    <a href="<?php echo htmlspecialchars(resolve_public_file_url($director['url_pdf']), ENT_QUOTES, 'UTF-8'); ?>" class="btn-link-descarga" target="_blank">
                        <span>View resume</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
