<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH; ?>/media/investor_banners/1920x374_2A4N1yv.jpg"
                 class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH; ?>/media/investor_banners/480x410_bn_fycKLxz.jpg"
                 class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>

<section class="seccion-content-tab-inversionista content-tab-border no-bg hechos">
    <div class="container">
        <div class="row">
            <h1 class="svg color-verde text-center mb-5">Hechos de Importancia</h1>

            <?php if (!empty($noticias)): ?>
                <?php
                $anios = array_keys($noticias);
                rsort($anios);

                $anio_reciente = $anios[0];
                $anio_activo = $anio_reciente;
                $mes_actual = date('n');
                $mes_activo = null;

                // Buscar el año y mes más cercano disponible
                foreach ($anios as $anio) {
                    $meses_disponibles = array_map('intval', array_keys($noticias[$anio]));
                    if (in_array($mes_actual, $meses_disponibles)) {
                        $anio_activo = $anio;
                        $mes_activo = $mes_actual;
                        break;
                    } else {
                        $anteriores = array_filter($meses_disponibles, fn($m) => $m < $mes_actual);
                        if (!empty($anteriores)) {
                            $anio_activo = $anio;
                            $mes_activo = max($anteriores);
                            break;
                        }
                    }
                }

                // Si no se encontró ninguno, usar el primer mes del año más reciente
                if ($mes_activo === null) {
                    $primer_anio = $anios[0];
                    $primer_mes = min(array_keys($noticias[$primer_anio]));
                    $anio_activo = $primer_anio;
                    $mes_activo = (int)$primer_mes;
                }
                ?>

                <!-- PESTAÑAS DE AÑOS -->
                <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5" id="myTab" role="tablist">
                    <?php foreach ($anios as $anio): ?>
                        <li class="nav-item item nav-anos" role="presentation">
                            <button class="nav-link <?php echo ($anio == $anio_activo) ? 'active' : ''; ?>"
                                    id="tab-<?php echo $anio; ?>" data-bs-toggle="tab"
                                    data-bs-target="#year-<?php echo $anio; ?>" type="button">
                                <?php echo $anio; ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="tab-content">
                    <?php foreach ($noticias as $anio => $meses): ?>
                        <div class="tab-pane fade <?php echo ($anio == $anio_activo) ? 'show active' : ''; ?>"
                             id="year-<?php echo $anio; ?>" role="tabpanel">

                            <?php
                            ksort($meses);

                            $meses_es = [
                                1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                            ];
                            ?>

                            <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5 text-xl-center slide-v2" id="mes-carousel-<?php echo $anio; ?>">
                                <?php foreach ($meses as $mes => $items):
                                    $mes_int = (int)$mes;
                                    ?>
                                    <li class="nav-item item" role="presentation">
                                        <button class="nav-link <?php echo ($anio == $anio_activo && $mes_int == $mes_activo) ? 'active' : ''; ?>"
                                                id="tab-<?php echo $anio . '-' . $mes; ?>"
                                                data-bs-toggle="tab"
                                                data-bs-target="#month-<?php echo $anio . '-' . $mes; ?>"
                                                type="button"
                                                data-active-mes="<?php echo ($anio == $anio_activo && $mes_int == $mes_activo) ? '1' : '0'; ?>">
                                            <?php echo $meses_es[$mes_int]; ?>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <div class="tab-content">
                                <?php foreach ($meses as $mes => $items):
                                    $mes_int = (int)$mes;
                                    ?>
                                    <div class="tab-pane fade <?php echo ($anio == $anio_activo && $mes_int == $mes_activo) ? 'show active' : ''; ?>"
                                         id="month-<?php echo $anio . '-' . $mes; ?>" role="tabpanel">

                                        <table class="table table-bordered">
                                            <thead class="table-success">
                                            <tr>
                                                <th width="15%">Fecha</th>
                                                <th width="30%">Descripción</th>
                                                <th width="15%">Descargas</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $noticias_agrupadas = [];
                                            foreach ($items as $noticia) {
                                                $clave = $noticia['fecha'] . '|' . $noticia['titulo'];
                                                if (!isset($noticias_agrupadas[$clave])) {
                                                    $noticias_agrupadas[$clave] = [
                                                        'fecha' => $noticia['fecha'],
                                                        'titulo' => $noticia['titulo'],
                                                        'archivos' => []
                                                    ];
                                                }
                                                $noticias_agrupadas[$clave]['archivos'][] = $noticia['archivo'];
                                            }

                                            foreach ($noticias_agrupadas as $noticia): ?>
                                                <tr class="align-middle">
                                                    <td class="text-center"><?php echo $noticia['fecha']; ?></td>
                                                    <td width="25%" style="padding-right: 10px;"><?php echo $noticia['titulo']; ?></td>
                                                    <td class="d-flex align-items-center">
                                                        <table width="100%">
                                                            <tr>
                                                                <td width="25%" style="height: 100%; vertical-align: middle;">
                                                                    <?php foreach ($noticia['archivos'] as $archivo): ?>
                                                                        <a href="<?php echo $archivo; ?>" class="btn-link-descargar pt-2 pb-0 d-inline me-2" target="_blank"></a>
                                                                    <?php endforeach; ?>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>

                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center">No hay hechos de importancia disponibles.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- JS: Mover Owl Carousel al mes activo -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".slide-v2").forEach(function (carousel) {
            const activeIndex = Array.from(carousel.querySelectorAll(".nav-link")).findIndex(el =>
                el.dataset.activeMes === "1"
            );

            if (activeIndex >= 0 && $(carousel).hasClass('owl-carousel')) {
                $(carousel).trigger('to.owl.carousel', [activeIndex, 300, true]);
            }
        });
    });
</script>
