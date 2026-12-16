<?php
$categorias = [
    ['id' => 1, 'nombre' => 'Nuestros documentos', 'ubicacion' => 'Documento', 'descripcion' => 'Documentos generales publicados para consulta interna y externa.', 'icono' => 'ti ti-file-description'],
    ['id' => 2, 'nombre' => 'Nuestras políticas', 'ubicacion' => 'Políticas', 'descripcion' => 'Políticas institucionales vigentes del sitio Bolivia.', 'icono' => 'ti ti-shield-check'],
    ['id' => 3, 'nombre' => 'Nuestros procedimientos', 'ubicacion' => 'Procedimientos', 'descripcion' => 'Procedimientos y lineamientos operativos disponibles para el equipo.', 'icono' => 'ti ti-list-details'],
    ['id' => 4, 'nombre' => 'Nuestros reglamentos', 'ubicacion' => 'Reglamentos', 'descripcion' => 'Reglamentos y documentos normativos publicados en el portal.', 'icono' => 'ti ti-scale'],
    ['id' => 5, 'nombre' => 'Otros documentos', 'ubicacion' => 'Otros', 'descripcion' => 'Documentos complementarios y archivos varios relacionados a inversionistas.', 'icono' => 'ti ti-folders'],
];
?>
<style>
.di-docs{min-width:0;max-width:100%}
.di-docs *,.di-docs *::before,.di-docs *::after{box-sizing:border-box}
.di-docs .di-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.di-docs .di-panel-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:22px 24px 16px}
.di-docs .di-heading{margin:0;font-size:18px;font-weight:700;color:#18283e}
.di-docs .di-subhead{color:#728099;font-size:13px;margin-top:4px}
.di-docs .di-count{display:inline-block;border:1px solid #dce6f6;color:#4c6386;background:#f6f9ff;border-radius:30px;padding:5px 11px;font-size:12px;font-weight:600}
.di-docs .di-list{padding:0 20px 18px}
.di-docs .di-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:18px;align-items:center;padding:18px 6px;border-top:1px solid #edf0f5}
.di-docs .di-item:first-child{border-top:1px solid #edf0f5}
.di-docs .di-title{display:flex;align-items:flex-start;gap:12px;margin:0 0 8px;font-size:15px;font-weight:700;color:#243854}
.di-docs .di-icon{width:40px;height:40px;border-radius:12px;background:#f3f7ff;color:#3865d8;display:inline-flex;align-items:center;justify-content:center;flex:0 0 40px}
.di-docs .di-copy{min-width:0}
.di-docs .di-copy p{margin:0;color:#60718a;font-size:13px;line-height:1.55}
.di-docs .di-meta{display:flex;flex-wrap:wrap;gap:8px 12px;margin-top:8px;color:#68778f;font-size:12px}
.di-docs .di-chip{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;background:#f6f9ff;border:1px solid #dce6f6;color:#4c6386;font-weight:600}
.di-docs .di-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px}
.di-docs .di-btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border-radius:9px;border:1px solid #dce7fc;background:#f3f7ff;color:#315fce;text-decoration:none;font-size:13px;font-weight:600;white-space:nowrap}
.di-docs .di-btn:hover{text-decoration:none;background:#eaf1ff;border-color:#bcd0fb;color:#244ea9}
@media(max-width:860px){.di-docs .di-panel-head{padding:18px 16px 14px}.di-docs .di-list{padding:0 14px 16px}.di-docs .di-item{grid-template-columns:minmax(0,1fr);gap:12px}.di-docs .di-actions{justify-content:flex-start}}
</style>
<div class="container-fluid di-docs">
    <div class="di-panel mb-4">
        <div class="di-panel-head">
            <div>
                <h2 class="di-heading">Documento inversionista</h2>
                <div class="di-subhead">Administra las categorías de documentación con el mismo estilo visual usado en Noticias.</div>
            </div>
            <span class="di-count"><?php echo count($categorias); ?> categorías</span>
        </div>
    </div>

    <div class="di-panel mb-4">
        <div class="di-panel-head">
            <div>
                <h2 class="di-heading">Listado de categorías</h2>
                <div class="di-subhead">Abre la ubicación correspondiente para revisar y administrar los documentos de cada grupo.</div>
            </div>
        </div>
        <div class="di-list">
            <?php foreach ($categorias as $item): ?>
                <article class="di-item">
                    <div>
                        <div class="di-title">
                            <span class="di-icon"><i class="<?php echo $item['icono']; ?>"></i></span>
                            <div class="di-copy">
                                <?php echo htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                <p><?php echo htmlspecialchars($item['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="di-meta">
                                    <span class="di-chip">Ubicación: <?php echo htmlspecialchars($item['ubicacion'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="di-actions">
                        <a class="di-btn" href="<?php echo URL_PATH; ?>/al-control/documentacion-ubicaciones/<?php echo (int)$item['id']; ?>">Ver documentos ↗</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
