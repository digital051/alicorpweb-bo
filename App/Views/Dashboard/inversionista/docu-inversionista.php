<?php
$categorias = [
    ['id' => 1, 'nombre' => 'Kit para inversionistas', 'ubicacion' => 'Kits', 'descripcion' => 'Material de soporte y kit institucional para inversionistas.', 'icono' => 'ti ti-briefcase'],
    ['id' => 2, 'nombre' => 'Junta de accionistas (acuerdos)', 'ubicacion' => 'Acuerdos', 'descripcion' => 'Actas, acuerdos y documentos oficiales de las juntas de accionistas.', 'icono' => 'ti ti-file-text'],
    ['id' => 3, 'nombre' => 'Junta de accionistas (convocatorias)', 'ubicacion' => 'Convocatorias', 'descripcion' => 'Convocatorias publicadas para las juntas de accionistas.', 'icono' => 'ti ti-speakerphone'],
    ['id' => 4, 'nombre' => 'Directorio', 'ubicacion' => 'Directorio', 'descripcion' => 'Información del directorio y documentos asociados.', 'icono' => 'ti ti-users-group'],
    ['id' => 5, 'nombre' => 'Estados financieros', 'ubicacion' => 'Estados', 'descripcion' => 'Estados financieros e información económica consolidada.', 'icono' => 'ti ti-report-money'],
    ['id' => 6, 'nombre' => 'Conference calls', 'ubicacion' => 'Conferencias', 'descripcion' => 'Material y archivos vinculados a conferencias con inversionistas.', 'icono' => 'ti ti-microphone-2'],
    ['id' => 7, 'nombre' => 'Gerencia', 'ubicacion' => 'Ejecutivo', 'descripcion' => 'Información gerencial y documentos de la plana ejecutiva.', 'icono' => 'ti ti-user-star'],
    ['id' => 8, 'nombre' => 'Otras presentaciones', 'ubicacion' => 'Presentaciones', 'descripcion' => 'Presentaciones adicionales de apoyo para el portal de inversionistas.', 'icono' => 'ti ti-presentation'],
];
?>
<style>
.inv-cat{min-width:0;max-width:100%}
.inv-cat *,.inv-cat *::before,.inv-cat *::after{box-sizing:border-box}
.inv-cat .ec-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.inv-cat .ec-panel-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:22px 24px 16px}
.inv-cat .ec-heading{margin:0;font-size:18px;font-weight:700;color:#18283e}
.inv-cat .ec-subhead{color:#728099;font-size:13px;margin-top:4px}
.inv-cat .ec-count{display:inline-block;border:1px solid #dce6f6;color:#4c6386;background:#f6f9ff;border-radius:30px;padding:5px 11px;font-size:12px;font-weight:600}
.inv-cat .ec-list{padding:0 20px 18px}
.inv-cat .ec-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:18px;align-items:center;padding:18px 6px;border-top:1px solid #edf0f5}
.inv-cat .ec-title{display:flex;align-items:flex-start;gap:12px;margin:0 0 8px;font-size:15px;font-weight:700;color:#243854}
.inv-cat .ec-icon{width:40px;height:40px;border-radius:12px;background:#f3f7ff;color:#3865d8;display:inline-flex;align-items:center;justify-content:center;flex:0 0 40px}
.inv-cat .ec-copy{min-width:0}.inv-cat .ec-copy p{margin:0;color:#60718a;font-size:13px;line-height:1.55}
.inv-cat .ec-meta{display:flex;flex-wrap:wrap;gap:8px 12px;margin-top:8px;color:#68778f;font-size:12px}
.inv-cat .ec-chip{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;background:#f6f9ff;border:1px solid #dce6f6;color:#4c6386;font-weight:600}
.inv-cat .ec-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px}
.inv-cat .ec-btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border-radius:9px;border:1px solid #dce7fc;background:#f3f7ff;color:#315fce;text-decoration:none;font-size:13px;font-weight:600;white-space:nowrap}
.inv-cat .ec-btn:hover{text-decoration:none;background:#eaf1ff;border-color:#bcd0fb;color:#244ea9}
@media(max-width:860px){.inv-cat .ec-panel-head{padding:18px 16px 14px}.inv-cat .ec-list{padding:0 14px 16px}.inv-cat .ec-item{grid-template-columns:minmax(0,1fr);gap:12px}.inv-cat .ec-actions{justify-content:flex-start}}
</style>
<div class="container-fluid inv-cat">
    <div class="ec-panel mb-4">
        <div class="ec-panel-head">
            <div>
                <h2 class="ec-heading">Ubicaciones de documentos</h2>
                <div class="ec-subhead">Explora las categorías del módulo de inversionistas con una experiencia visual homogénea al listado de noticias.</div>
            </div>
            <span class="ec-count"><?php echo count($categorias); ?> categorías</span>
        </div>
    </div>

    <div class="ec-panel mb-4">
        <div class="ec-panel-head">
            <div>
                <h2 class="ec-heading">Listado de ubicaciones</h2>
                <div class="ec-subhead">Entra a cada grupo para revisar, ordenar o editar los documentos registrados.</div>
            </div>
        </div>
        <div class="ec-list">
            <?php foreach ($categorias as $item): ?>
                <article class="ec-item">
                    <div>
                        <div class="ec-title">
                            <span class="ec-icon"><i class="<?php echo $item['icono']; ?>"></i></span>
                            <div class="ec-copy">
                                <?php echo htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                <p><?php echo htmlspecialchars($item['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="ec-meta">
                                    <span class="ec-chip">Ubicación: <?php echo htmlspecialchars($item['ubicacion'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ec-actions">
                        <a class="ec-btn" href="<?php echo URL_PATH; ?>/al-control/document-inversionista-ubicaciones/<?php echo (int)$item['id']; ?>">Ver documentos ↗</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
