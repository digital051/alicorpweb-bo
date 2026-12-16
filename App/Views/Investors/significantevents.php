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
            <h1 class="svg color-verde text-center mb-5">Important Facts</h1>

            <?php if (!empty($noticias)): ?>
                <?php
                $years = array_keys($noticias);
                rsort($years);

                $current_month = date('n');
                $active_year = null;
                $active_month = null;

                // Buscar el año y mes activo más cercano
                foreach ($years as $year) {
                    $available_months = array_map('intval', array_keys($noticias[$year]));
                    if (in_array($current_month, $available_months)) {
                        $active_year = $year;
                        $active_month = $current_month;
                        break;
                    } else {
                        $previous_months = array_filter($available_months, fn($m) => $m < $current_month);
                        if (!empty($previous_months)) {
                            $active_year = $year;
                            $active_month = max($previous_months);
                            break;
                        }
                    }
                }

                // Si no se encuentra, usar el año y primer mes disponible más reciente
                if ($active_year === null) {
                    $active_year = $years[0];
                    $active_month = min(array_keys($noticias[$active_year]));
                }
                ?>

                <!-- YEAR TABS -->
                <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5" id="myTab" role="tablist">
                    <?php foreach ($years as $year): ?>
                        <li class="nav-item item nav-anos" role="presentation">
                            <button class="nav-link <?php echo ($year == $active_year) ? 'active' : ''; ?>"
                                    id="tab-<?php echo $year; ?>" data-bs-toggle="tab"
                                    data-bs-target="#year-<?php echo $year; ?>" type="button">
                                <?php echo $year; ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="tab-content">
                    <?php foreach ($noticias as $year => $months): ?>
                        <div class="tab-pane fade <?php echo ($year == $active_year) ? 'show active' : ''; ?>"
                             id="year-<?php echo $year; ?>" role="tabpanel">

                            <!-- MONTH TABS -->
                            <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5 text-xl-center slide-v2" id="month-carousel-<?php echo $year; ?>">
                                <?php
                                ksort($months);
                                $months_en = [
                                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                                ];
                                foreach ($months as $month => $items):
                                    $month_int = (int)$month;
                                    ?>
                                    <li class="nav-item item" role="presentation">
                                        <button class="nav-link <?php echo ($year == $active_year && $month_int == $active_month) ? 'active' : ''; ?>"
                                                id="tab-<?php echo $year . '-' . $month; ?>"
                                                data-bs-toggle="tab"
                                                data-bs-target="#month-<?php echo $year . '-' . $month; ?>"
                                                type="button"
                                                data-active-month="<?php echo ($year == $active_year && $month_int == $active_month) ? '1' : '0'; ?>">
                                            <?php echo $months_en[$month_int]; ?>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <div class="tab-content">
                                <?php foreach ($months as $month => $items):
                                    $month_int = (int)$month;
                                    ?>
                                    <div class="tab-pane fade <?php echo ($year == $active_year && $month_int == $active_month) ? 'show active' : ''; ?>"
                                         id="month-<?php echo $year . '-' . $month; ?>" role="tabpanel">

                                        <table class="table table-bordered">
                                            <thead class="table-success">
                                            <tr>
                                                <th width="15%">Date</th>
                                                <th width="30%">Description</th>
                                                <th width="15%">Downloads</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $grouped_news = [];
                                            foreach ($items as $news) {
                                                $key = $news['fecha'] . '|' . $news['titulo'];
                                                if (!isset($grouped_news[$key])) {
                                                    $grouped_news[$key] = [
                                                        'fecha' => $news['fecha'],
                                                        'titulo' => $news['titulo'],
                                                        'files' => []
                                                    ];
                                                }
                                                $grouped_news[$key]['files'][] = $news['archivo'];
                                            }

                                            foreach ($grouped_news as $news): ?>
                                                <tr class="align-middle">
                                                    <td class="text-center"><?php echo $news['fecha']; ?></td>
                                                    <td width="25%" style="padding-right: 10px;"><?php echo $news['titulo']; ?></td>
                                                    <td class="d-flex align-items-center">
                                                        <table width="100%">
                                                            <tr>
                                                                <td width="25%" style="height: 100%; vertical-align: middle;">
                                                                    <?php foreach ($news['files'] as $file): ?>
                                                                        <a href="<?php echo $file; ?>" class="btn-link-descargar pt-2 pb-0 d-inline me-2" target="_blank"></a>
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
                <p class="text-center">No important facts available.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- JS: Move Owl Carousel to active month tab -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".slide-v2").forEach(function (carousel) {
            const activeIndex = Array.from(carousel.querySelectorAll(".nav-link")).findIndex(el =>
                el.dataset.activeMonth === "1"
            );

            if (activeIndex >= 0 && $(carousel).hasClass('owl-carousel')) {
                $(carousel).trigger('to.owl.carousel', [activeIndex, 300, true]);
            }
        });
    });
</script>
