<?php
$items = is_array($objects ?? null) ? $objects : [];
$base = rtrim(URL_PATH, '/');
?>
<div class="container-fluid">
  <div class="card shadow-sm border-0">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div><h4 class="fw-semibold mb-1">Archivos</h4><p class="text-muted mb-0">Archivos existentes y nuevos del servidor, reunidos en un solo listado.</p></div>
        <a class="btn btn-primary" href="<?= htmlspecialchars($base . '/al-control/archivos-subir', ENT_QUOTES, 'UTF-8') ?>">+ Subir archivo</a>
      </div>
      <div class="row align-items-center g-2 mb-3">
        <div class="col-md-8"><label for="archivos-buscar" class="visually-hidden">Buscar archivo</label><input id="archivos-buscar" type="search" class="form-control" placeholder="Buscar por nombre o carpeta…"></div>
        <div class="col-md-4 text-md-end"><span id="archivos-contador" class="text-muted small"></span></div>
      </div>
      <?php if (empty($items)): ?>
        <div class="alert alert-light border">Todavía no se encontraron archivos en el servidor.</div>
      <?php else: ?>
        <div id="archivos-items" class="d-grid gap-2">
          <?php foreach ($items as $file):
            $path = (string)($file['path'] ?? '');
            $url = (string)($file['url'] ?? '');
            $source = (string)($file['source'] ?? '');
            $name = basename($path);
          ?>
            <div class="archivo-item border rounded-3 p-3 d-flex justify-content-between align-items-center gap-3 flex-wrap" data-search="<?= htmlspecialchars(mb_strtolower($path), ENT_QUOTES, 'UTF-8') ?>">
              <div class="flex-grow-1" style="min-width:0">
                <div class="fw-semibold" style="overflow-wrap:anywhere"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="text-muted small" style="overflow-wrap:anywhere"><?= htmlspecialchars($path, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($source, ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Ver archivo</a>
                <button type="button" class="btn btn-sm btn-outline-secondary archivo-copiar" data-url="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>">Copiar URL</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="d-flex align-items-center justify-content-between gap-2 mt-3 flex-wrap">
          <span class="text-muted small" id="archivos-pagina-texto"></span>
          <div class="d-flex align-items-center gap-2"><button type="button" class="btn btn-sm btn-outline-secondary" id="archivos-prev">Anterior</button><button type="button" class="btn btn-sm btn-outline-secondary" id="archivos-next">Siguiente</button></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
(function () {
  const field = document.getElementById('archivos-buscar');
  const elements = Array.from(document.querySelectorAll('.archivo-item'));
  if (!elements.length) { if (document.getElementById('archivos-contador')) document.getElementById('archivos-contador').textContent = '0 archivos'; return; }
  const prev = document.getElementById('archivos-prev');
  const next = document.getElementById('archivos-next');
  let page = 1;
  const perPage = 12;
  function render() {
    const needle = field.value.trim().toLocaleLowerCase();
    const matches = elements.filter(el => (el.dataset.search || '').includes(needle));
    const pages = Math.max(1, Math.ceil(matches.length / perPage));
    page = Math.min(page, pages);
    elements.forEach(el => { el.hidden = true; el.style.display = 'none'; });
    matches.slice((page - 1) * perPage, page * perPage).forEach(el => { el.hidden = false; el.style.display = ''; });
    document.getElementById('archivos-contador').textContent = matches.length + ' archivo(s)';
    document.getElementById('archivos-pagina-texto').textContent = 'Página ' + page + ' de ' + pages;
    prev.disabled = page <= 1;
    next.disabled = page >= pages;
  }
  field.addEventListener('input', () => { page = 1; render(); });
  prev.addEventListener('click', () => { page--; render(); });
  next.addEventListener('click', () => { page++; render(); });
  document.querySelectorAll('.archivo-copiar').forEach(button => button.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(button.dataset.url); const previous = button.textContent; button.textContent = 'Copiado'; setTimeout(() => button.textContent = previous, 1400); }
    catch (e) { window.prompt('Copia la URL:', button.dataset.url); }
  }));
  render();
})();
</script>
