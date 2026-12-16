<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp"
                 class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp"
                 class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>

<section class="seccion-menu-tab-inversionista">
    <div class="container">
        <div class="row">
            <h1 class="svg color-rojo text-center mb-5">Shareholders’ Meeting</h1>
            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="menu-tab menu-tab-border d-flex justify-content-center align-items-center">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-acuerdos-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-acuerdos" type="button" role="tab" aria-controls="pills-acuerdos"
                                            aria-selected="true">Agreements
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-convocatorias-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-convocatorias" type="button" role="tab" aria-controls="pills-convocatorias"
                                            aria-selected="false">Announcements
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <!-- Acuerdos -->
                <div class="tab-pane fade show active" id="pills-acuerdos" role="tabpanel">
                    <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5">
                        <?php
                        $anios_acuerdos = array_unique(array_column($acuerdo, 'anio'));
                        rsort($anios_acuerdos); // Ordenar por año descendente
                        foreach ($anios_acuerdos as $anio): ?>
                            <li class="nav-item item">
                                <button class="nav-link <?php echo ($anio === max($anios_acuerdos)) ? 'active' : '' ?>"
                                        id="ac-<?php echo $anio ?>-tab" data-bs-toggle="tab"
                                        data-bs-target="#ac-<?php echo $anio ?>-pane"><?php echo $anio ?></button>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="tab-content mb-5">
                        <?php foreach ($anios_acuerdos as $anio): ?>
                            <div class="tab-pane fade <?php echo ($anio === max($anios_acuerdos)) ? 'show active' : '' ?>"
                                 id="ac-<?php echo $anio ?>-pane">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <?php foreach ($acuerdo as $doc):
                                            if ($doc['anio'] == $anio): ?>
                                                <p class="mb-3"><?php echo $doc['titulo'] ?></p>
                                                <ul class="lista-download">
                                                    <li class="d-inline-block">
                                                        <a href="<?php echo htmlspecialchars(resolve_public_file_url($doc['url_pdf']), ENT_QUOTES, 'UTF-8') ?>"
                                                           class="btn-link-descargar" target="_blank">
                                                            Download
                                                        </a>
                                                    </li>
                                                </ul>
                                            <?php endif; endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Convocatorias -->
                <div class="tab-pane fade" id="pills-convocatorias" role="tabpanel">
                    <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5">
                        <?php
                        $anios_convocatorias = array_unique(array_column($convoca, 'anio'));
                        rsort($anios_convocatorias);
                        foreach ($anios_convocatorias as $anio): ?>
                            <li class="nav-item item">
                                <button class="nav-link <?php echo ($anio === max($anios_convocatorias)) ? 'active' : '' ?>"
                                        id="conv-<?php echo $anio ?>-tab" data-bs-toggle="tab"
                                        data-bs-target="#conv-<?php echo $anio ?>-pane"><?php echo $anio ?></button>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="tab-content mb-5">
                        <?php foreach ($anios_convocatorias as $anio): ?>
                            <div class="tab-pane fade <?php echo ($anio === max($anios_convocatorias)) ? 'show active' : '' ?>"
                                 id="conv-<?php echo $anio ?>-pane">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <?php foreach ($convoca as $doc):
                                            if ($doc['anio'] == $anio): ?>
                                                <p class="mb-3"><?php echo $doc['titulo'] ?></p>
                                                <ul class="lista-download">
                                                    <li class="d-inline-block">
                                                        <a href="<?php echo htmlspecialchars(resolve_public_file_url($doc['url_pdf']), ENT_QUOTES, 'UTF-8') ?>"
                                                           class="btn-link-descargar" target="_blank">
                                                            Download
                                                        </a>
                                                    </li>
                                                </ul>
                                            <?php endif; endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

