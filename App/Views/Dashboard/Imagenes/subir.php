<?php
$base = rtrim(URL_PATH, '/');
?>
<div class="container-fluid">
  <div class="card shadow-sm border-0">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div><h4 class="fw-semibold mb-1">Subir archivo</h4><p class="text-muted mb-0">Un único punto de carga, directamente al servidor. No se utiliza S3.</p></div>
        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($base . '/al-control/archivos-listado', ENT_QUOTES, 'UTF-8') ?>">← Volver al listado</a>
      </div>
      <?php if (!empty($api_error)): ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars((string)$api_error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <?php if (!empty($file_link)): ?>
        <div class="alert alert-success" role="status">Archivo cargado correctamente.<div class="mt-2"><a target="_blank" rel="noopener noreferrer" href="<?= htmlspecialchars((string)$file_link, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$file_link, ENT_QUOTES, 'UTF-8') ?></a></div></div>
      <?php endif; ?>
      <form method="post" action="" enctype="multipart/form-data" class="p-3 p-md-4 border rounded-3">
        <label class="form-label fw-semibold" for="upload_file">Selecciona un archivo</label>
        <input class="form-control" type="file" id="upload_file" name="upload_file" accept=".jpg,.jpeg,.png,.webp,.pdf,.xls,.xlsx,.csv" required>
        <p class="text-muted small mt-2 mb-4">Formatos permitidos: JPG, JPEG, PNG, WEBP, PDF, XLS, XLSX y CSV. El archivo se almacena localmente y conserva su enlace público.</p>
        <div class="d-flex gap-2 justify-content-end flex-wrap">
          <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($base . '/al-control/archivos-listado', ENT_QUOTES, 'UTF-8') ?>">Cancelar</a>
          <button class="btn btn-primary" type="submit" name="upload" value="1">Subir archivo</button>
        </div>
      </form>
    </div>
  </div>
</div>
