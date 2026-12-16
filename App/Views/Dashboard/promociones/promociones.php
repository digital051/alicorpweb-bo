<?php
// Alicorp Bolivia - listado responsivo de promociones (estilo Noticias v1.2).
$e = static function ($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$estados = ['1' => ['Publicado','publicado'], '2' => ['Borrador','borrador'], '3' => ['Programado','programado']];
$promociones = is_array($result_promo ?? null) ? $result_promo : (is_iterable($result_promo ?? null) ? iterator_to_array($result_promo) : []);
$esBusqueda = !empty($is_seach);
$busquedaActual = trim((string)($_POST['busqueda'] ?? ''));
?>
<style>
.ec-promos {min-width:0;max-width:100%}
.ec-promos *,.ec-promos *::before,.ec-promos *::after{box-sizing:border-box}
.ec-promos .ec-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.ec-promos .ec-panel-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:22px 24px 16px}
.ec-promos .ec-heading{margin:0;font-size:18px;font-weight:700;color:#18283e}
.ec-promos .ec-subhead{color:#728099;font-size:13px;margin-top:4px}
.ec-promos .ec-search{display:flex;gap:10px;padding:0 24px 22px}
.ec-promos .ec-search input{min-width:0;flex:1;border-radius:9px;height:43px;border:1px solid #dce4f0;padding:9px 13px;outline-offset:2px}
.ec-promos .ec-search button{border:0;border-radius:9px;padding:0 21px;color:#fff;background:#4775eb;font-weight:600}
.ec-promos .ec-search .ec-clear{align-self:center;color:#5c6d85;text-decoration:none;font-size:13px}
.ec-promos .ec-count{display:inline-block;border:1px solid #dce6f6;color:#4c6386;background:#f6f9ff;border-radius:30px;padding:5px 11px;font-size:12px;font-weight:600}
.ec-promos .ec-list{padding:0 20px 10px}
.ec-promos .ec-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:18px;align-items:center;padding:17px 5px;border-top:1px solid #edf0f5}
.ec-promos .ec-info{min-width:0}
.ec-promos .ec-title{margin:0 0 8px;font-size:14px;font-weight:650;color:#243854;line-height:1.48;overflow-wrap:anywhere}
.ec-promos .ec-title a{color:#315fce;text-decoration:none}
.ec-promos .ec-title a:hover{text-decoration:underline}
.ec-promos .ec-meta{display:flex;flex-wrap:wrap;gap:7px 13px;align-items:center;font-size:12px;color:#68778f}
.ec-promos .ec-badge{padding:3px 9px;border-radius:999px;display:inline-block;font-weight:600;font-size:11px}
.ec-promos .ec-publicado{color:#107749;background:#e8f7ee}
.ec-promos .ec-borrador{color:#87621e;background:#fff4d9}
.ec-promos .ec-programado{color:#365eb4;background:#e8efff}
.ec-promos .ec-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:7px}
.ec-promos .ec-action{display:inline-flex;align-items:center;justify-content:center;min-width:34px;min-height:34px;padding:6px 10px;border-radius:8px;border:1px solid #e1e7f1;background:#fff;color:#44648b;text-decoration:none;font-size:12px;gap:5px}
.ec-promos .ec-action:hover{background:#f2f6ff;border-color:#b9cafa;color:#2956b2}
.ec-promos .ec-danger:hover{color:#b73737;background:#fff2f2;border-color:#f1c1c1}
.ec-promos .ec-view{background:#f3f7ff;border-color:#dce7fc;color:#315fce}
.ec-promos .ec-empty{text-align:center;padding:36px 15px;color:#65738b}
.ec-promos .ec-footer{border-top:1px solid #edf0f5;padding:18px 20px 22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
.ec-promos .ec-footer .pagination{margin:0;flex-wrap:wrap;gap:4px}
.ec-promos .ec-footer .page-link{border-radius:7px}
@media(max-width:860px){.ec-promos .ec-panel-head{padding:18px 16px 14px}.ec-promos .ec-search{padding:0 16px 18px;flex-wrap:wrap}.ec-promos .ec-list{padding:0 14px 8px}.ec-promos .ec-item{grid-template-columns:minmax(0,1fr);gap:12px}.ec-promos .ec-actions{justify-content:flex-start}.ec-promos .ec-footer{padding:16px}}
@media(max-width:480px){.ec-promos .ec-search input{flex-basis:100%}.ec-promos .ec-search button{height:40px;flex:1}.ec-promos .ec-title{font-size:13px}}
</style>
<div class="container-fluid ec-promos">
  <section class="ec-panel mb-4">
    <div class="ec-panel-head"><div><h2 class="ec-heading">Promociones</h2><div class="ec-subhead">Administra las promociones disponibles desde Alicorp Bolivia.</div></div></div>
    <form method="post" action="" class="ec-search" role="search">
      <input type="search" name="busqueda" value="<?php echo $e($busquedaActual); ?>" placeholder="Buscar promoción por título..." aria-label="Buscar promociones">
      <button type="submit" name="enviar" value="enviar">Buscar</button>
      <?php if ($esBusqueda): ?><a class="ec-clear" href="/al-control/promociones">Limpiar</a><?php endif; ?>
    </form>
  </section>
  <section class="ec-panel mb-4">
    <div class="ec-panel-head"><div><h2 class="ec-heading">Listado de promociones</h2><div class="ec-subhead">Acceso público, estado y acciones rápidas sin scroll horizontal.</div></div><span class="ec-count"><?php echo count($promociones); ?> <?php echo $esBusqueda ? 'resultados encontrados' : 'promociones en esta página'; ?></span></div>
    <div class="ec-list">
    <?php if (!$promociones): ?><div class="ec-empty">No se encontraron promociones<?php echo $esBusqueda ? ' para esta búsqueda' : ''; ?>.</div>
    <?php else: foreach ($promociones as $promo):
       $id = (int)($promo['id'] ?? 0);
       $estado = (string)($promo['status'] ?? '');
       $slug = trim((string)($promo['slug'] ?? ''));
       $urlPublica = ($estado === '1' && $slug !== '') ? rtrim(URL_PATH,'/') . '/es/promociones/' . rawurlencode($slug) : null;
       $detalleEstado = $estados[$estado] ?? ['Sin estado','borrador'];
       $fecha = trim((string)($promo['fch_publicacion'] ?? ''));
       $ts = $fecha !== '' ? strtotime($fecha) : false;
    ?>
    <article class="ec-item">
      <div class="ec-info">
        <h3 class="ec-title">
          <?php if ($urlPublica): ?><a href="<?php echo $e($urlPublica); ?>" target="_blank" rel="noopener noreferrer" title="Ver promoción publicada"><?php echo $e($promo['titulo'] ?? 'Sin título'); ?></a>
          <?php else: ?><?php echo $e($promo['titulo'] ?? 'Sin título'); ?><?php endif; ?>
        </h3>
        <div class="ec-meta">
          <?php if ($ts !== false): ?><span>Publicación: <?php echo date('d/m/Y',$ts); ?></span><?php endif; ?>
          <span class="ec-badge ec-<?php echo $e($detalleEstado[1]); ?>"><?php echo $e($detalleEstado[0]); ?></span>
          <?php if (!$urlPublica): ?><span>Sin enlace público disponible</span><?php endif; ?>
        </div>
      </div>
      <div class="ec-actions" aria-label="Acciones de la promoción">
        <?php if ($urlPublica): ?><a class="ec-action ec-view" href="<?php echo $e($urlPublica); ?>" target="_blank" rel="noopener noreferrer" title="Abrir promoción">Ver promoción ↗</a><?php endif; ?>
        <a class="ec-action" href="/al-control/promociones/<?php echo $id; ?>">Editar</a>
        <a class="ec-action ec-danger" href="/al-control/promociones-eliminar/<?php echo $id; ?>" onclick="return confirm('¿Eliminar esta promoción?');">Eliminar</a>
      </div>
    </article>
    <?php endforeach; endif; ?>
    </div>
    <div class="ec-footer"><span class="ec-subhead"><?php echo $esBusqueda ? 'Resultados de búsqueda' : 'Paginación de promociones'; ?></span>
      <?php if (!$esBusqueda && isset($paginator_admin)): ?><nav aria-label="Páginas de promociones"><?php echo $paginator_admin->page_links(); ?></nav><?php endif; ?>
    </div>
  </section>
</div>
