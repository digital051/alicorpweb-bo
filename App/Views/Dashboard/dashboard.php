<?php
// Se usa un modelo de solo lectura para no reemplazar Control.php ni alterar los despliegues existentes.
$resumen = \App\Models\DashboardBolivia::resumen();
$e = static function ($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$numero = static function ($value): string { return $value === null ? '—' : number_format((int)$value, 0, ',', '.'); };
$estado = static function ($value): string {
    return ['1' => 'Publicado', '2' => 'Borrador', '3' => 'Programado'][(string)$value] ?? 'Sin estado';
};
$fecha = static function ($value): string {
    $time = $value ? strtotime((string)$value) : false;
    return $time ? date('d/m/Y', $time) : 'Sin fecha';
};
$base = rtrim(URL_PATH, '/');
$rol = (int)($_SESSION['sessionControl']['rol'] ?? 50);
$puedeAdministrar = $rol <= 20;
?>
<style>
.ec-dash{min-width:0;max-width:100%;color:#243854}
.ec-dash *,.ec-dash *::before,.ec-dash *::after{box-sizing:border-box}
.ec-dash .ec-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.ec-dash .ec-head{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;padding:22px 24px}
.ec-dash .ec-heading{margin:0;color:#18283e;font-size:18px;font-weight:700}
.ec-dash .ec-subtitle{font-size:13px;line-height:1.5;color:#728099;margin:4px 0 0}
.ec-dash .ec-tag{display:inline-block;border-radius:999px;border:1px solid #dce6f6;background:#f6f9ff;color:#4c6386;font-size:11px;font-weight:700;padding:5px 10px}
.ec-dash .ec-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:16px 0}
.ec-dash .ec-stat{padding:20px;min-width:0}
.ec-dash .ec-stat-top{display:flex;align-items:center;justify-content:space-between;gap:8px;color:#63748e;font-size:12px;font-weight:600}
.ec-dash .ec-stat-icon{width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;background:#edf3ff;color:#4069dc;font-size:18px}
.ec-dash .ec-stat-number{margin:12px 0 2px;font-size:29px;font-weight:800;line-height:1.2;color:#18283e}
.ec-dash .ec-stat-note{color:#73839a;font-size:11px}
.ec-dash .ec-content-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:14px;margin:16px 0}
.ec-dash .ec-list{padding:0 20px 12px}
.ec-dash .ec-item{padding:13px 4px;border-top:1px solid #edf0f5;display:flex;align-items:center;justify-content:space-between;gap:12px;min-width:0}
.ec-dash .ec-item-main{min-width:0;flex:1}
.ec-dash .ec-item-title{font-size:13px;font-weight:650;line-height:1.45;color:#263955;overflow-wrap:anywhere}
.ec-dash .ec-meta{display:flex;flex-wrap:wrap;gap:6px 11px;margin-top:5px;color:#7a879c;font-size:11px}
.ec-dash .ec-link{display:inline-flex;align-items:center;justify-content:center;min-height:32px;padding:5px 10px;border:1px solid #dce7fc;border-radius:8px;background:#f3f7ff;color:#315fce;font-size:12px;font-weight:650;text-decoration:none;white-space:nowrap}
.ec-dash .ec-link:hover{text-decoration:none;background:#eaf1ff;color:#244ea9}
.ec-dash .ec-quick{padding:0 20px 20px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.ec-dash .ec-quick-link{min-height:54px;display:flex;align-items:center;gap:10px;padding:12px;border:1px solid #e2e9f4;border-radius:10px;background:#f9fbfe;color:#34517a;font-size:13px;font-weight:650;text-decoration:none}
.ec-dash .ec-quick-link:hover{text-decoration:none;background:#eff5ff;color:#2756b7;border-color:#c6d9fc}
.ec-dash .ec-quick-icon{width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:8px;background:#eaf1ff;color:#416bdd;font-size:18px}
.ec-dash .ec-empty{padding:14px 22px 24px;color:#708097;font-size:13px}
.ec-dash .ec-pill{display:inline-flex;border-radius:999px;padding:2px 8px;background:#f3f6fb;color:#5b6c86;font-size:10px;font-weight:700}
.ec-dash .ec-pending{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:0 22px 20px;color:#596e8a;font-size:12px}
.ec-dash .ec-pending strong{color:#243854}
.ec-dash .ec-alert{border:1px solid #ffd5aa;background:#fffaf3;color:#8e5718;padding:12px 16px;border-radius:10px;font-size:12px;margin-bottom:14px}
@media(max-width:1100px){.ec-dash .ec-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ec-dash .ec-content-grid{grid-template-columns:1fr}}
@media(max-width:600px){.ec-dash .ec-head{padding:18px 16px}.ec-dash .ec-grid{gap:10px}.ec-dash .ec-stat{padding:14px}.ec-dash .ec-stat-number{font-size:24px}.ec-dash .ec-list{padding:0 14px 10px}.ec-dash .ec-quick{padding:0 14px 16px;grid-template-columns:1fr}.ec-dash .ec-item{flex-wrap:wrap}.ec-dash .ec-item .ec-link{margin-left:0}}
</style>
<div class="container-fluid ec-dash">
    <section class="ec-panel">
        <div class="ec-head">
            <div><h1 class="ec-heading">Bienvenido a Alicorp Bolivia</h1><p class="ec-subtitle">Resumen de contenidos, publicaciones y accesos a la administración.</p></div>
            <span class="ec-tag">Bolivia · ES / EN</span>
        </div>
    </section>

    <section class="ec-grid" aria-label="Indicadores del contenido">
        <?php foreach ([
            ['Noticias', 'noticias', 'ti-news', 'Registros de Bolivia'],
            ['Promociones', 'promociones', 'ti-tag', 'Promociones compartidas'],
            ['Banners', 'banners', 'ti-photo', 'Registros de Bolivia'],
            ['Usuarios', 'usuarios', 'ti-users', 'Usuarios de administración']
        ] as $card): ?>
        <div class="ec-panel ec-stat">
            <div class="ec-stat-top"><span><?php echo $e($card[0]); ?></span><span class="ec-stat-icon"><i class="ti <?php echo $e($card[2]); ?>"></i></span></div>
            <div class="ec-stat-number"><?php echo $numero($resumen['totales'][$card[1]]); ?></div>
            <div class="ec-stat-note"><?php echo $e($card[3]); ?></div>
        </div>
        <?php endforeach; ?>
    </section>

    <?php if ($resumen['avisos']): ?>
        <div class="ec-alert" role="status">Algunos datos no pudieron consultarse. Los valores no disponibles se muestran con —. Revisa el registro de errores del servidor.</div>
    <?php endif; ?>

    <div class="ec-content-grid">
        <section class="ec-panel">
            <div class="ec-head"><div><h2 class="ec-heading">Últimas noticias</h2><p class="ec-subtitle">Las 5 más recientes registradas para Bolivia.</p></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/noticias">Ver todas</a><?php endif; ?></div>
            <?php if (!$resumen['noticias']): ?><div class="ec-empty">Aún no hay noticias para mostrar.</div><?php else: ?><div class="ec-list">
            <?php foreach ($resumen['noticias'] as $row):
                $url = $base . '/al-control/noticias/' . (int)$row['id'];
                $public = ((string)$row['status'] === '1' && !empty($row['slug'])) ? ($base . ((int)$row['idIdioma'] === 2 ? '/en/news/' : '/es/noticias/') . rawurlencode((string)$row['slug'])) : null;
            ?>
                <article class="ec-item"><div class="ec-item-main"><div class="ec-item-title"><?php echo $e($row['titulo'] ?: 'Sin título'); ?></div><div class="ec-meta"><span><?php echo ((int)$row['idIdioma'] === 2) ? 'Inglés' : 'Español'; ?></span><span><?php echo $e($fecha($row['fch_publicacion'])); ?></span><span class="ec-pill"><?php echo $e($estado($row['status'])); ?></span></div></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($url); ?>">Editar</a><?php elseif ($public): ?><a class="ec-link" href="<?php echo $e($public); ?>" target="_blank" rel="noopener">Ver</a><?php endif; ?></article>
            <?php endforeach; ?></div><?php endif; ?>
        </section>

        <section class="ec-panel">
            <div class="ec-head"><div><h2 class="ec-heading">Accesos rápidos</h2><p class="ec-subtitle">Crea y administra contenido sin navegar por el menú.</p></div></div>
            <div class="ec-quick">
                <?php if ($puedeAdministrar): ?>
                <a class="ec-quick-link" href="<?php echo $e($base); ?>/al-control/noticias-agregar"><span class="ec-quick-icon"><i class="ti ti-plus"></i></span>Agregar noticia</a>
                <a class="ec-quick-link" href="<?php echo $e($base); ?>/al-control/promociones-agregar"><span class="ec-quick-icon"><i class="ti ti-tag"></i></span>Agregar promoción</a>
                <a class="ec-quick-link" href="<?php echo $e($base); ?>/al-control/banner-agregar"><span class="ec-quick-icon"><i class="ti ti-photo"></i></span>Agregar banner</a>
                <a class="ec-quick-link" href="<?php echo $e($base); ?>/al-control/archivos-subir"><span class="ec-quick-icon"><i class="ti ti-upload"></i></span>Subir archivo</a>
                <?php else: ?><div class="ec-subtitle">Los accesos de edición se habilitan para cuentas con permisos de administración.</div><?php endif; ?>
            </div>
            <div class="ec-head" style="border-top:1px solid #edf0f5"><div><h2 class="ec-heading">Publicaciones pendientes</h2><p class="ec-subtitle">Noticias de Bolivia que requieren seguimiento.</p></div></div>
            <div class="ec-pending"><span>Borradores: <strong><?php echo $numero($resumen['pendientes']['borradores']); ?></strong></span><span>Programadas: <strong><?php echo $numero($resumen['pendientes']['programadas']); ?></strong></span></div>
        </section>
    </div>

    <div class="ec-content-grid">
        <section class="ec-panel">
            <div class="ec-head"><div><h2 class="ec-heading">Últimas promociones</h2><p class="ec-subtitle">Promociones compartidas del sistema.</p></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/promociones">Ver todas</a><?php endif; ?></div>
            <?php if (!$resumen['promociones']): ?><div class="ec-empty">No hay promociones recientes.</div><?php else: ?><div class="ec-list">
            <?php foreach ($resumen['promociones'] as $row): ?><article class="ec-item"><div class="ec-item-main"><div class="ec-item-title"><?php echo $e($row['titulo'] ?: 'Sin título'); ?></div><div class="ec-meta"><span><?php echo $e($fecha($row['fch_publicacion'])); ?></span><span class="ec-pill"><?php echo $e($estado($row['status'])); ?></span></div></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/promociones/<?php echo (int)$row['id']; ?>">Editar</a><?php endif; ?></article><?php endforeach; ?>
            </div><?php endif; ?>
        </section>

        <section class="ec-panel">
            <div class="ec-head"><div><h2 class="ec-heading">Banners recientes</h2><p class="ec-subtitle">Registros de Bolivia en ambos idiomas.</p></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/banner">Ver todos</a><?php endif; ?></div>
            <?php if (!$resumen['banners']): ?><div class="ec-empty">Todavía no hay banners registrados.</div><?php else: ?><div class="ec-list">
            <?php foreach ($resumen['banners'] as $row): ?><article class="ec-item"><div class="ec-item-main"><div class="ec-item-title"><?php echo $e($row['titulo'] ?: 'Sin título'); ?></div><div class="ec-meta"><span><?php echo $e(($row['idioma'] ?? '') === 'ingles' ? 'Inglés' : 'Español'); ?></span><span class="ec-pill"><?php echo ((string)$row['status'] === '1') ? 'Activado' : 'Borrador'; ?></span><?php if (empty($row['imagen_web']) || empty($row['imagen_mobile'])): ?><span>Revisar imágenes</span><?php endif; ?></div></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/banner/<?php echo (int)$row['id']; ?>">Editar</a><?php endif; ?></article><?php endforeach; ?>
            </div><?php endif; ?>
        </section>
    </div>

    <section class="ec-panel mb-4">
        <div class="ec-head"><div><h2 class="ec-heading">Archivos recientes</h2><p class="ec-subtitle">Últimas modificaciones detectadas en el almacenamiento local del servidor.</p></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($base); ?>/al-control/archivos-listado">Ver archivos</a><?php endif; ?></div>
        <?php if (!$resumen['archivos']): ?><div class="ec-empty">No se encontraron archivos recientes en las carpetas locales.</div><?php else: ?><div class="ec-list">
        <?php foreach ($resumen['archivos'] as $row): ?><article class="ec-item"><div class="ec-item-main"><div class="ec-item-title"><?php echo $e($row['nombre']); ?></div><div class="ec-meta"><span>Modificado: <?php echo $e(date('d/m/Y H:i', $row['fecha'])); ?></span></div></div><?php if ($puedeAdministrar): ?><a class="ec-link" href="<?php echo $e($row['url']); ?>" target="_blank" rel="noopener">Abrir archivo ↗</a><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?>
    </section>
</div>
