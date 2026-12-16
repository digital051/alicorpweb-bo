<?php
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$registros = is_array($total ?? null) ? $total : (is_iterable($total ?? null) ? iterator_to_array($total) : []);
$estados = [
    '1' => ['Publicado', 'publicado'],
    '2' => ['Borrador', 'borrador'],
    '3' => ['Eliminado', 'eliminado'],
];
$idiomas = ['ingles' => 'Inglés', 'espaniol' => 'Español'];
$categoriaEtiqueta = [
    'documento' => 'Nuestros documentos',
    'politicas' => 'Nuestras políticas',
    'procedimientos' => 'Nuestros procedimientos',
    'reglamentos' => 'Nuestros reglamentos',
    'otros' => 'Otros documentos',
];
$categoriaActual = '';
if (!empty($registros[0]['lugar_documento'])) {
    $categoriaActual = (string)$registros[0]['lugar_documento'];
}
$tituloPagina = $categoriaEtiqueta[$categoriaActual] ?? 'Detalle de documentos';
?>
<style>
.di-doc-list{min-width:0;max-width:100%}
.di-doc-list *,.di-doc-list *::before,.di-doc-list *::after{box-sizing:border-box}
.di-doc-list .di-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.di-doc-list .di-panel-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:22px 24px 16px}
.di-doc-list .di-heading{margin:0;font-size:18px;font-weight:700;color:#18283e}
.di-doc-list .di-subhead{color:#728099;font-size:13px;margin-top:4px}
.di-doc-list .di-toolbar{display:flex;gap:12px;flex-wrap:wrap;align-items:center;padding:0 24px 18px}
.di-doc-list .di-search{flex:1;min-width:220px;border:1px solid #dce4f0;border-radius:9px;height:43px;padding:9px 13px}
.di-doc-list .di-select{width:auto;min-width:110px;border:1px solid #dce4f0;border-radius:9px;height:43px;padding:9px 13px;background:#fff}
.di-doc-list .di-back{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border-radius:9px;border:1px solid #e1e7f1;background:#fff;color:#44648b;text-decoration:none;font-size:13px;font-weight:600}
.di-doc-list .di-back:hover{text-decoration:none;background:#f2f6ff;border-color:#b9cafa;color:#2956b2}
.di-doc-list .di-count{display:inline-block;border:1px solid #dce6f6;color:#4c6386;background:#f6f9ff;border-radius:30px;padding:5px 11px;font-size:12px;font-weight:600}
.di-doc-list .di-list{padding:0 20px 10px}
.di-doc-list .di-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:16px;align-items:center;padding:16px 6px;border-top:1px solid #edf0f5}
.di-doc-list .di-title{margin:0 0 7px;font-size:14px;font-weight:600;color:#243854;line-height:1.48;overflow-wrap:anywhere}
.di-doc-list .di-meta{display:flex;flex-wrap:wrap;gap:7px 12px;font-size:12px;color:#68778f}
.di-doc-list .di-badge{padding:3px 9px;border-radius:999px;display:inline-block;font-weight:600;font-size:11px}
.di-doc-list .di-publicado{color:#107749;background:#e8f7ee}
.di-doc-list .di-borrador{color:#87621e;background:#fff4d9}
.di-doc-list .di-eliminado{color:#b73737;background:#fff0f0}
.di-doc-list .di-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:7px}
.di-doc-list .di-action{display:inline-flex;align-items:center;justify-content:center;min-width:34px;min-height:34px;padding:6px 10px;border-radius:8px;border:1px solid #e1e7f1;background:#fff;color:#44648b;text-decoration:none;font-size:12px;gap:5px}
.di-doc-list .di-action:hover{background:#f2f6ff;border-color:#b9cafa;color:#2956b2;text-decoration:none}
.di-doc-list .di-view{background:#f3f7ff;border-color:#dce7fc;color:#315fce}
.di-doc-list .di-danger:hover{color:#b73737;background:#fff2f2;border-color:#f1c1c1}
.di-doc-list .di-empty{text-align:center;padding:40px 16px;color:#65738b}
.di-doc-list .di-footer{border-top:1px solid #edf0f5;padding:18px 20px 22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
.di-doc-list .di-pages{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.di-doc-list .di-page-btn{border:1px solid #dce4f0;background:#fff;color:#44648b;border-radius:8px;padding:8px 12px;font-size:12px;font-weight:600}
.di-doc-list .di-page-btn:disabled{opacity:.5;cursor:not-allowed}
@media(max-width:860px){.di-doc-list .di-panel-head{padding:18px 16px 14px}.di-doc-list .di-toolbar{padding:0 16px 18px}.di-doc-list .di-list{padding:0 14px 8px}.di-doc-list .di-item{grid-template-columns:minmax(0,1fr)}.di-doc-list .di-actions{justify-content:flex-start}.di-doc-list .di-footer{padding:16px}}
</style>
<div class="container-fluid di-doc-list">
    <div class="di-panel mb-4">
        <div class="di-panel-head">
            <div>
                <h2 class="di-heading"><?php echo $e($tituloPagina); ?></h2>
                <div class="di-subhead">Lista de documentos asociados a esta categoría, con búsqueda y acciones rápidas.</div>
            </div>
            <span class="di-count" id="diTotalCount"><?php echo count($registros); ?> registros</span>
        </div>
        <div class="di-toolbar">
            <a class="di-back" href="<?php echo URL_PATH; ?>/al-control/documentacion">← Volver a categorías</a>
            <input type="search" id="diSearch" class="di-search" placeholder="Buscar por título o idioma..." aria-label="Buscar documentos">
            <select id="diPerPage" class="di-select" aria-label="Registros por página">
                <option value="10">10 por página</option>
                <option value="20">20 por página</option>
                <option value="50">50 por página</option>
                <option value="9999">Todos</option>
            </select>
        </div>
    </div>

    <div class="di-panel mb-4">
        <div class="di-panel-head">
            <div>
                <h2 class="di-heading">Listado</h2>
                <div class="di-subhead">Puedes editar, eliminar o abrir el archivo público si el documento ya tiene enlace disponible.</div>
            </div>
        </div>
        <div class="di-list" id="diListWrap">
            <?php if (!$registros): ?>
                <div class="di-empty">No se encontraron documentos en esta categoría.</div>
            <?php else: ?>
                <?php foreach ($registros as $doc):
                    $id = (int)($doc['id'] ?? 0);
                    $estado = (string)($doc['status'] ?? '2');
                    $estadoInfo = $estados[$estado] ?? ['Sin estado', 'borrador'];
                    $idioma = $idiomas[(string)($doc['idioma'] ?? '')] ?? 'Sin idioma';
                    $urlPublica = '';
                    if (!empty($doc['url_pdf'])) {
                        $urlPublica = resolve_public_file_url($doc['url_pdf']) ?: (filter_var($doc['url_pdf'], FILTER_VALIDATE_URL) ? $doc['url_pdf'] : '');
                    }
                ?>
                    <article class="di-item di-record" data-search="<?php echo $e(mb_strtolower(($doc['titulo'] ?? '') . ' ' . $idioma . ' ' . ($doc['subtitulo'] ?? ''), 'UTF-8')); ?>">
                        <div>
                            <h3 class="di-title"><?php echo $e($doc['titulo'] ?? 'Sin título'); ?></h3>
                            <div class="di-meta">
                                <span><?php echo $e($idioma); ?></span>
                                <?php if (!empty($doc['subtitulo'])): ?><span><?php echo $e($doc['subtitulo']); ?></span><?php endif; ?>
                                <?php if (!empty($doc['anio'])): ?><span>Año: <?php echo $e($doc['anio']); ?></span><?php endif; ?>
                                <span class="di-badge di-<?php echo $e($estadoInfo[1]); ?>"><?php echo $e($estadoInfo[0]); ?></span>
                                <?php if (!$urlPublica): ?><span>Sin archivo público enlazado</span><?php endif; ?>
                            </div>
                        </div>
                        <div class="di-actions">
                            <?php if ($urlPublica): ?><a class="di-action di-view" href="<?php echo $e($urlPublica); ?>" target="_blank" rel="noopener">Ver archivo ↗</a><?php endif; ?>
                            <a class="di-action" href="<?php echo URL_PATH; ?>/al-control/document-inversionista/<?php echo $id; ?>">Editar</a>
                            <a class="di-action di-danger" href="<?php echo URL_PATH; ?>/al-control/document-inversionista-eliminar/<?php echo $id; ?>" onclick="return confirm('¿Eliminar este documento?');">Eliminar</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($registros): ?>
            <div class="di-footer">
                <span class="di-subhead" id="diPageInfo">Mostrando registros</span>
                <div class="di-pages">
                    <button type="button" id="diPrev" class="di-page-btn">Anterior</button>
                    <button type="button" id="diNext" class="di-page-btn">Siguiente</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if ($registros): ?>
<script>
(function(){
    const search = document.getElementById('diSearch');
    const perPage = document.getElementById('diPerPage');
    const prev = document.getElementById('diPrev');
    const next = document.getElementById('diNext');
    const pageInfo = document.getElementById('diPageInfo');
    const totalCount = document.getElementById('diTotalCount');
    const rows = Array.from(document.querySelectorAll('.di-record'));
    let currentPage = 1;

    function filteredRows(){
        const term = (search.value || '').toLowerCase().trim();
        return rows.filter(row => (row.dataset.search || '').includes(term));
    }

    function render(){
        const visible = filteredRows();
        const size = parseInt(perPage.value, 10) || 10;
        const totalPages = Math.max(1, Math.ceil(visible.length / size));
        if (currentPage > totalPages) currentPage = totalPages;
        const start = (currentPage - 1) * size;
        const end = start + size;
        rows.forEach(r => r.style.display = 'none');
        visible.slice(start, end).forEach(r => r.style.display = 'grid');
        pageInfo.textContent = 'Página ' + currentPage + ' de ' + totalPages + ' · ' + visible.length + ' resultado(s)';
        totalCount.textContent = visible.length + ' registros';
        prev.disabled = currentPage <= 1;
        next.disabled = currentPage >= totalPages;
    }

    search.addEventListener('input', function(){ currentPage = 1; render(); });
    perPage.addEventListener('change', function(){ currentPage = 1; render(); });
    prev.addEventListener('click', function(){ if (currentPage > 1) { currentPage--; render(); } });
    next.addEventListener('click', function(){ currentPage++; render(); });
    render();
})();
</script>
<?php endif; ?>
