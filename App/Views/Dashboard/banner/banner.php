<?php
// Alicorp Bolivia - Banner UX/UI v1.6. Solo presentación, sin cambios al filtro de país.
$ecEsc = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$bannerRows = is_array($banner ?? null) ? $banner : (is_iterable($banner ?? null) ? iterator_to_array($banner) : []);
?>
<style>
.ec-banner-page{min-width:0;width:100%;max-width:1200px;margin:auto;padding:8px 8px 36px;color:#23344e}.ec-banner-page *{box-sizing:border-box}
.ec-banner-panel{background:#fff;border:1px solid #e7ecf3;border-radius:15px;box-shadow:0 4px 24px rgba(25,46,77,.04);overflow:hidden}
.ec-banner-head{display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap;padding:24px 24px 15px}.ec-banner-head h1{font-size:22px;font-weight:750;color:#1b2b43;margin:0 0 4px}.ec-banner-sub{color:#76849a;font-size:13px;margin:0}
.ec-banner-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 15px;border-radius:9px;text-decoration:none!important;font-weight:650;font-size:13px;min-height:39px;border:1px solid #dbe3ef;background:white;color:#365579;cursor:pointer}.ec-banner-btn:hover{background:#f0f5ff;color:#2854b2}.ec-banner-primary{background:#5579f1;border-color:#5579f1;color:#fff}.ec-banner-primary:hover{background:#4265d6;color:#fff}
.ec-banner-toolbar{padding:3px 24px 20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}.ec-banner-toolbar input{height:43px;min-width:0;flex:1;border:1px solid #dae3ee;border-radius:9px;padding:9px 13px;color:#263b56}.ec-banner-count{font-size:12px;border-radius:20px;background:#f2f6ff;color:#46639b;padding:7px 10px}
.ec-banner-list{padding:0 24px}.ec-banner-item{display:grid;grid-template-columns:105px minmax(0,1fr) auto;gap:17px;align-items:center;border-top:1px solid #ecf0f5;padding:17px 0}.ec-banner-thumb{width:105px;height:70px;object-fit:cover;border-radius:8px;border:1px solid #e3e9f2;background:#f4f6fa}.ec-banner-noimg{display:flex;align-items:center;justify-content:center;font-size:12px;color:#7b899d}.ec-banner-title{font-size:14px;font-weight:700;color:#25406c;line-height:1.45;overflow-wrap:anywhere;margin:0 0 8px}.ec-banner-meta{display:flex;flex-wrap:wrap;gap:7px 12px;align-items:center;color:#667893;font-size:12px}.ec-banner-tag{display:inline-flex;border-radius:20px;padding:4px 9px;font-weight:650;font-size:11px}.ec-banner-active{background:#e8f8ef;color:#15804e}.ec-banner-draft{background:#fff5e2;color:#9a6a1c}.ec-banner-images{display:inline-flex;gap:10px;flex-wrap:wrap}.ec-banner-images a{color:#366bd3;text-decoration:none}.ec-banner-images a:hover{text-decoration:underline}
.ec-banner-actions{display:flex;gap:7px;flex-wrap:wrap;justify-content:flex-end}.ec-banner-actions .ec-banner-btn{padding:8px 10px;min-height:35px}.ec-banner-danger:hover{color:#b43939;background:#fff2f2;border-color:#efc6c6}
.ec-banner-empty{color:#76849a;text-align:center;padding:35px 12px}.ec-banner-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 24px 21px;border-top:1px solid #edf0f5;color:#76849a;font-size:12px}.ec-banner-pages{display:flex;align-items:center;gap:5px;flex-wrap:wrap}.ec-banner-pagebtn{min-width:34px;height:34px;padding:4px 9px;border:1px solid #dbe3f1;border-radius:8px;background:#fff;color:#44628a;cursor:pointer}.ec-banner-pagebtn[aria-current="page"]{background:#5579f1;border-color:#5579f1;color:#fff}.ec-banner-pagebtn:disabled{opacity:.4;cursor:not-allowed}
@media(max-width:920px){.ec-banner-item{grid-template-columns:85px minmax(0,1fr)}.ec-banner-thumb{width:85px;height:64px}.ec-banner-actions{grid-column:2;justify-content:flex-start}.ec-banner-list{padding:0 16px}.ec-banner-head,.ec-banner-toolbar,.ec-banner-foot{padding-left:16px;padding-right:16px}}
@media(max-width:550px){.ec-banner-item{grid-template-columns:1fr;gap:9px}.ec-banner-thumb{width:100%;max-width:220px;height:110px}.ec-banner-actions{grid-column:1}.ec-banner-toolbar input{flex-basis:100%}.ec-banner-head h1{font-size:20px}}
</style>
<div class="container-fluid"><div class="ec-banner-page" id="ecBannerManager">
 <section class="ec-banner-panel">
  <header class="ec-banner-head"><div><h1>Gestor de banners</h1><p class="ec-banner-sub">Administra los banners de Bolivia en español e inglés.</p></div><a class="ec-banner-btn ec-banner-primary" href="/al-control/banner-agregar">+ Agregar banner</a></header>
  <div class="ec-banner-toolbar"><input id="ecBannerSearch" type="search" aria-label="Buscar banners" placeholder="Buscar por título o idioma…"><span class="ec-banner-count" id="ecBannerCount"><?php echo count($bannerRows); ?> banners</span></div>
  <div class="ec-banner-list" id="ecBannerList">
   <?php foreach($bannerRows as $ban):
      $id=(int)($ban['id']??0);$titulo=(string)($ban['titulo']??'Sin título');$idioma=(string)($ban['idioma']??'');$estado=(string)($ban['status']??'');
      $web=trim((string)($ban['imagen_web']??''));$mobile=trim((string)($ban['imagen_mobile']??''));
      $webUrl=$web!=='' ? resolve_media_file_url($web) : '';$mobileUrl=$mobile!=='' ? resolve_media_file_url($mobile) : '';
   ?>
   <article class="ec-banner-item" data-search="<?php echo $ecEsc(mb_strtolower($titulo.' '.$idioma, 'UTF-8')); ?>">
    <div><?php if($webUrl): ?><a href="<?php echo $ecEsc($webUrl); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ver imagen web de <?php echo $ecEsc($titulo); ?>"><img class="ec-banner-thumb" loading="lazy" src="<?php echo $ecEsc($webUrl); ?>" alt="Vista previa del banner"></a><?php else: ?><div class="ec-banner-thumb ec-banner-noimg">Sin imagen web</div><?php endif; ?></div>
    <div><h2 class="ec-banner-title"><?php echo $ecEsc($titulo); ?></h2><div class="ec-banner-meta"><span><?php echo $ecEsc($idioma==='ingles'?'Inglés':($idioma==='espanol'?'Español':$idioma)); ?></span><span class="ec-banner-tag <?php echo $estado==='1'?'ec-banner-active':'ec-banner-draft'; ?>"><?php echo $estado==='1'?'Activado':'Borrador'; ?></span><span class="ec-banner-images"><?php if($webUrl): ?><a target="_blank" rel="noopener noreferrer" href="<?php echo $ecEsc($webUrl); ?>">Imagen web ↗</a><?php endif; ?><?php if($mobileUrl): ?><a target="_blank" rel="noopener noreferrer" href="<?php echo $ecEsc($mobileUrl); ?>">Imagen móvil ↗</a><?php endif; ?></span></div></div>
    <div class="ec-banner-actions"><a class="ec-banner-btn" href="/al-control/banner/<?php echo $id; ?>">Editar</a><a class="ec-banner-btn" href="/al-control/banner-duplicar/<?php echo $id; ?>" onclick="return confirm('¿Duplicar este banner como borrador?');">Duplicar</a><a class="ec-banner-btn ec-banner-danger" href="/al-control/banner-eliminar/<?php echo $id; ?>" onclick="return confirm('¿Eliminar este banner? Esta acción no se puede deshacer.');">Eliminar</a></div>
   </article>
   <?php endforeach; ?>
   <div class="ec-banner-empty" id="ecBannerEmpty" <?php if($bannerRows): ?>hidden<?php endif; ?>>No se encontraron banners.</div>
  </div>
  <footer class="ec-banner-foot"><span id="ecBannerStatus">Listado de banners</span><nav class="ec-banner-pages" id="ecBannerPagination" aria-label="Paginación de banners"></nav></footer>
 </section>
</div></div>
<script>
(function(){
 const root=document.getElementById('ecBannerManager');if(!root)return;
 const rows=Array.from(root.querySelectorAll('.ec-banner-item')),search=document.getElementById('ecBannerSearch'),count=document.getElementById('ecBannerCount'),status=document.getElementById('ecBannerStatus'),pages=document.getElementById('ecBannerPagination'),empty=document.getElementById('ecBannerEmpty');
 const pageSize=10;let current=1;
 function draw(){const term=search.value.trim().toLocaleLowerCase();const matches=rows.filter(el=>el.dataset.search.includes(term));const totalPages=Math.max(1,Math.ceil(matches.length/pageSize));current=Math.min(current,totalPages);rows.forEach(el=>el.hidden=true);matches.slice((current-1)*pageSize,current*pageSize).forEach(el=>el.hidden=false);empty.hidden=matches.length!==0;count.textContent=matches.length+' banner'+(matches.length===1?'':'s');status.textContent=matches.length?('Mostrando '+((current-1)*pageSize+1)+'–'+Math.min(current*pageSize,matches.length)+' de '+matches.length):'Sin resultados';pages.replaceChildren();if(totalPages<2)return;
 function button(label,page,disabled,active){const b=document.createElement('button');b.type='button';b.className='ec-banner-pagebtn';b.textContent=label;b.disabled=disabled;if(active)b.setAttribute('aria-current','page');b.addEventListener('click',()=>{current=page;draw();});pages.appendChild(b);}
 button('‹',current-1,current===1,false);let from=Math.max(1,current-2),to=Math.min(totalPages,from+4);from=Math.max(1,to-4);for(let i=from;i<=to;i++)button(String(i),i,false,i===current);button('›',current+1,current===totalPages,false);
 }
 search.addEventListener('input',()=>{current=1;draw();});draw();
})();
</script>
