<?php
// Alicorp Bolivia - Noticias UX v1.3: mismo diseño de Promociones v1.3; paginación del servidor.
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$estados = ['1' => ['Publicado', 'publicado'], '2' => ['Borrador', 'borrador'], '3' => ['Programado', 'programado']];
$categorias = [1 => 'Reconocimientos', 2 => 'Iniciativas', 3 => 'Cultura', 4 => 'Hitos', 5 => 'Marcas y Productos', 6 => 'Resultados Anuales', 7 => 'Novedades', 8 => 'Reportes Financieros'];
$idiomas = [1 => 'Español', 2 => 'Inglés'];
$noticias = is_array($result_noticias ?? null) ? $result_noticias : (is_iterable($result_noticias ?? null) ? iterator_to_array($result_noticias) : []);
$esBusqueda = !empty($is_seach);
$busquedaActual = trim((string) ($_POST['busqueda'] ?? ''));
?>
<style>
/* Solo afecta al listado de noticias Bolivia. */
.ec-news { min-width:0; max-width:100%; }
.ec-news *, .ec-news *::before, .ec-news *::after { box-sizing:border-box; }
.ec-news .ec-panel { background:#fff; border:1px solid #e6ebf3; border-radius:14px; box-shadow:0 4px 22px rgba(29,47,74,.035); }
.ec-news .ec-panel-head { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; padding:22px 24px 16px; }
.ec-news .ec-heading { margin:0; font-size:18px; font-weight:700; color:#18283e; }
.ec-news .ec-subhead { color:#728099; font-size:13px; margin-top:4px; }
.ec-news .ec-search { display:flex; gap:10px; padding:0 24px 22px; }
.ec-news .ec-search input { min-width:0; flex:1; border-radius:9px; height:43px; border:1px solid #dce4f0; padding:9px 13px; outline-offset:2px; }
.ec-news .ec-search button { border:0; border-radius:9px; padding:0 21px; color:#fff; background:#4775eb; font-weight:600; }
.ec-news .ec-search .ec-clear { align-self:center; color:#5c6d85; text-decoration:none; font-size:13px; }
.ec-news .ec-count { display:inline-block; border:1px solid #dce6f6; color:#4c6386; background:#f6f9ff; border-radius:30px; padding:5px 11px; font-size:12px; font-weight:600; }
.ec-news .ec-list { padding:0 20px 10px; }
.ec-news .ec-item { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:18px; align-items:center; padding:17px 5px; border-top:1px solid #edf0f5; }
.ec-news .ec-info { min-width:0; }
.ec-news .ec-title { margin:0 0 8px; font-size:14px; font-weight:600; color:#243854; line-height:1.48; overflow-wrap:anywhere; }
.ec-news .ec-title a { color:#315fce; text-decoration:none; }
.ec-news .ec-title a:hover { text-decoration:underline; }
.ec-news .ec-meta { display:flex; flex-wrap:wrap; gap:7px 13px; align-items:center; font-size:12px; color:#68778f; }
.ec-news .ec-meta-item { display:inline-flex; align-items:center; gap:5px; }
.ec-news .ec-badge { padding:3px 9px; border-radius:999px; display:inline-block; font-weight:600; font-size:11px; }
.ec-news .ec-publicado { color:#107749; background:#e8f7ee; }
.ec-news .ec-borrador { color:#87621e; background:#fff4d9; }
.ec-news .ec-programado { color:#365eb4; background:#e8efff; }
.ec-news .ec-actions { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:7px; }
.ec-news .ec-action { display:inline-flex; align-items:center; justify-content:center; min-width:34px; min-height:34px; padding:6px 10px; border-radius:8px; border:1px solid #e1e7f1; background:#fff; color:#44648b; text-decoration:none; font-size:12px; gap:5px; }
.ec-news .ec-action:hover { background:#f2f6ff; border-color:#b9cafa; color:#2956b2; }
.ec-news .ec-danger:hover { color:#b73737; background:#fff2f2; border-color:#f1c1c1; }
.ec-news .ec-view { background:#f3f7ff; border-color:#dce7fc; color:#315fce; }
.ec-news .ec-empty { text-align:center; padding:36px 15px; color:#65738b; }
.ec-news .ec-footer { border-top:1px solid #edf0f5; padding:18px 20px 22px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; }
.ec-news .ec-footer .pagination { margin:0; flex-wrap:wrap; gap:4px; }
.ec-news .ec-footer .page-link { border-radius:7px; }
.ec-news .ec-footer .pagination .activo { background:#4f78ec; color:#fff; }
@media(max-width:860px) {
  .ec-news .ec-panel-head {padding:18px 16px 14px;}
  .ec-news .ec-search {padding:0 16px 18px; flex-wrap:wrap;}
  .ec-news .ec-list {padding:0 14px 8px;}
  .ec-news .ec-item {grid-template-columns:minmax(0,1fr); gap:12px;}
  .ec-news .ec-actions {justify-content:flex-start;}
  .ec-news .ec-footer {padding:16px;}
}
@media(max-width:480px) {
  .ec-news .ec-search input {flex-basis:100%;}
  .ec-news .ec-search button {height:40px; flex:1;}
  .ec-news .ec-title {font-size:13px;}
}
</style>
<div class="container-fluid ec-news">
  <div class="ec-panel mb-4">
    <div class="ec-panel-head">
      <div>
        <h2 class="ec-heading">Noticias de Bolivia</h2>
        <div class="ec-subhead">Encuentra y administra publicaciones en español e inglés.</div>
      </div>
    </div>
    <form method="post" action="" class="ec-search" role="search">
      <input type="search" name="busqueda" value="<?php echo $e($busquedaActual); ?>" placeholder="Buscar por título o contenido..." aria-label="Buscar noticias">
      <button type="submit" name="enviar" value="enviar">Buscar</button>
      <?php if ($esBusqueda): ?><a class="ec-clear" href="/al-control/noticias">Limpiar</a><?php endif; ?>
    </form>
  </div>
  <div class="ec-panel mb-4">
    <div class="ec-panel-head">
      <div>
        <h2 class="ec-heading">Listado de noticias</h2>
        <div class="ec-subhead">Abre cada noticia publicada, consulta su estado y administra sus datos sin desplazamiento lateral.</div>
      </div>
      <span class="ec-count"><?php echo count($noticias); ?> <?php echo $esBusqueda ? 'resultados encontrados' : 'noticias en esta página'; ?></span>
    </div>
    <div class="ec-list">
      <?php if (!$noticias): ?>
        <div class="ec-empty">No se encontraron noticias<?php echo $esBusqueda ? ' para esta búsqueda' : ''; ?>.</div>
      <?php else: ?>
        <?php foreach ($noticias as $new):
          $id = (int)($new['id'] ?? 0);
          $idioma = (int)($new['idIdioma'] ?? 0);
          $estado = (string)($new['status'] ?? '');
          $slug = trim((string)($new['slug'] ?? ''));
          $ruta = $idioma === 1 ? '/es/noticias/' : ($idioma === 2 ? '/en/news/' : null);
          $urlPublica = ($estado === '1' && $slug !== '' && $ruta !== null) ? rtrim(URL_PATH, '/') . $ruta . rawurlencode($slug) : null;
          $detalleEstado = $estados[$estado] ?? ['Sin estado', 'borrador'];
          $fechaRaw = trim((string)($new['fch_publicacion'] ?? ''));
          $timestamp = $fechaRaw !== '' ? strtotime($fechaRaw) : false;
        ?>
        <article class="ec-item">
          <div class="ec-info">
            <h3 class="ec-title">
              <?php if ($urlPublica): ?>
                <a href="<?php echo $e($urlPublica); ?>" target="_blank" rel="noopener noreferrer" title="Ver noticia publicada"><?php echo $e($new['titulo'] ?? 'Sin título'); ?></a>
              <?php else: ?><?php echo $e($new['titulo'] ?? 'Sin título'); ?><?php endif; ?>
            </h3>
            <div class="ec-meta">
              <span class="ec-meta-item"><?php echo $e($idiomas[$idioma] ?? 'Idioma desconocido'); ?></span>
              <span class="ec-meta-item"><?php echo $e($categorias[(int)($new['idCat'] ?? 0)] ?? 'Sin categoría'); ?></span>
              <?php if ($timestamp !== false): ?><span class="ec-meta-item">Publicación: <?php echo date('d/m/Y', $timestamp); ?></span><?php endif; ?>
              <span class="ec-badge ec-<?php echo $e($detalleEstado[1]); ?>"><?php echo $e($detalleEstado[0]); ?></span>
              <?php if (!$urlPublica): ?><span>Sin enlace público disponible</span><?php endif; ?>
            </div>
          </div>
          <div class="ec-actions" aria-label="Acciones de la noticia">
            <?php if ($urlPublica): ?><a class="ec-action ec-view" href="<?php echo $e($urlPublica); ?>" target="_blank" rel="noopener noreferrer" title="Abrir noticia">Ver noticia ↗</a><?php endif; ?>
            <a class="ec-action" href="/al-control/noticias/<?php echo $id; ?>" title="Editar noticia">Editar</a>
            <a class="ec-action" href="/al-control/noticias-duplicar/<?php echo $id; ?>" title="Duplicar noticia">Duplicar</a>
            <a class="ec-action ec-danger" href="/al-control/noticias-eliminar/<?php echo $id; ?>" onclick="return confirm('¿Eliminar esta noticia?');" title="Eliminar noticia">Eliminar</a>
          </div>
        </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="ec-footer">
      <span class="ec-subhead"><?php echo $esBusqueda ? 'Resultados de búsqueda' : 'Paginación de noticias'; ?></span>
      <?php if (!$esBusqueda && isset($paginator_admin)): ?>
        <nav aria-label="Páginas de noticias"><?php echo $paginator_admin->page_links(); ?></nav>
      <?php endif; ?>
    </div>
  </div>
</div>
