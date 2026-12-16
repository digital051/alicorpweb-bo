<?php
// Alicorp Bolivia — Editar banner UX/UI v1.7.
// Se conservan los nombres de campos y el POST del controlador existente.
$ecBannerEscape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$ecBannerValue = static function ($field) use ($banner, $ecBannerEscape): string {
    return $ecBannerEscape($banner[$field] ?? '');
};
$ecWebImage = !empty($banner['imagen_web']) ? resolve_media_file_url($banner['imagen_web']) : '';
$ecMobileImage = !empty($banner['imagen_mobile']) ? resolve_media_file_url($banner['imagen_mobile']) : '';
?>
<style>
.ec-banner-edit-page{max-width:1120px;margin:0 auto;padding:8px 10px 42px;color:#26364e}
.ec-banner-edit-page *{box-sizing:border-box}
.ec-banner-edit-header{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:22px}
.ec-banner-edit-header h1{font-size:25px;font-weight:750;color:#1d2d46;margin:0 0 5px}
.ec-banner-edit-header p{color:#77859b;font-size:13px;margin:0}
.ec-banner-edit-eyebrow{color:#7385a0;text-transform:uppercase;letter-spacing:.06em;font-size:11px;font-weight:750;margin-bottom:6px}
.ec-banner-edit-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;min-height:42px;text-decoration:none!important;border-radius:10px;border:1px solid #dce3ec;background:#fff;color:#38506d;font-size:13px;font-weight:650;cursor:pointer}
.ec-banner-edit-button:hover{background:#f3f6fc;color:#294b7d}
.ec-banner-edit-submit{background:#5579f1;border-color:#5579f1;color:white}
.ec-banner-edit-submit:hover{background:#4166db;color:white}
.ec-banner-edit-card{background:#fff;border:1px solid #e7ebf2;border-radius:15px;box-shadow:0 5px 28px rgba(27,44,67,.045);overflow:hidden}
.ec-banner-edit-body{padding:28px 30px 10px}
.ec-banner-edit-section{font-size:16px;font-weight:750;color:#1e3049;margin:0 0 20px}
.ec-banner-edit-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 20px}
.ec-banner-edit-field{min-width:0;margin-bottom:21px}
.ec-banner-edit-field.full{grid-column:1/-1}
.ec-banner-edit-field label{display:block;color:#334760;font-size:13px;font-weight:650;margin-bottom:8px}
.ec-banner-edit-field input:not([type=file]),.ec-banner-edit-field select{display:block;width:100%;min-height:43px;border:1px solid #dae3ef;border-radius:9px;padding:9px 12px;color:#2c3e56;background:#fff}
.ec-banner-edit-field input[type=file]{display:block;width:100%;border:1px solid #dae3ef;border-radius:9px;padding:10px;background:#fcfdff;font-size:13px}
.ec-banner-edit-field input:focus,.ec-banner-edit-field select:focus{outline:2px solid rgba(80,119,232,.18);border-color:#7795ed}
.ec-banner-edit-help{color:#8290a3;font-size:12px;margin-top:7px}
.ec-banner-edit-separator{height:1px;background:#edf0f5;margin:3px 0 24px}
.ec-banner-edit-image{display:block;width:100%;max-width:310px;max-height:165px;object-fit:contain;background:#f4f7fb;border:1px solid #e4e9f1;border-radius:9px;margin-top:11px}
.ec-banner-edit-preview{display:none}
.ec-banner-edit-image-link{display:inline-block;margin-top:8px;color:#4b76ed;font-size:12px;text-decoration:none}
.ec-banner-edit-image-link:hover{text-decoration:underline}
.ec-banner-edit-footer{position:sticky;bottom:0;z-index:5;background:rgba(255,255,255,.97);border-top:1px solid #e8edf4;backdrop-filter:blur(8px);padding:16px 30px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.ec-banner-edit-footer small{color:#7b899d}
.ec-banner-edit-actions{display:flex;gap:10px;flex-wrap:wrap}
.ec-banner-edit-success{margin:20px 30px 0;padding:13px;border-radius:9px;background:#e8f8ef;color:#166b48}
@media(max-width:760px){.ec-banner-edit-grid{grid-template-columns:minmax(0,1fr)}.ec-banner-edit-body{padding:20px 16px 5px}.ec-banner-edit-footer{padding:15px 16px}.ec-banner-edit-header h1{font-size:22px}.ec-banner-edit-footer small{display:none}.ec-banner-edit-actions{width:100%}.ec-banner-edit-actions>*{flex:1}}
</style>
<div class="container-fluid"><div class="ec-banner-edit-page">
<header class="ec-banner-edit-header">
  <div><div class="ec-banner-edit-eyebrow">Administrador / Banners</div><h1>Editar banner</h1><p>Actualiza el contenido del banner de Alicorp Bolivia.</p></div>
  <a class="ec-banner-edit-button" href="/al-control/banner">← Volver al listado</a>
</header>
<section class="ec-banner-edit-card">
<?php if (!empty($msj)): ?>
<div class="ec-banner-edit-success" role="status">Banner actualizado correctamente. <a href="/al-control/banner">Volver al listado</a>.</div>
<?php endif; ?>
<form method="post" action="" enctype="multipart/form-data" id="ecBannerEditForm">
<div class="ec-banner-edit-body">
<h2 class="ec-banner-edit-section">Información del banner</h2>
<div class="ec-banner-edit-grid">
<div class="ec-banner-edit-field"><label for="ecEditIdioma">Idioma</label><select name="idioma" id="ecEditIdioma" required>
<option value="espanol" <?= (($banner['idioma'] ?? '') === 'espanol') ? 'selected' : '' ?>>Español</option>
<option value="ingles" <?= (($banner['idioma'] ?? '') === 'ingles') ? 'selected' : '' ?>>Inglés</option>
</select></div>
<div class="ec-banner-edit-field"><label for="ecEditEstado">Estado</label><select name="status" id="ecEditEstado" required>
<option value="1" <?= ((string)($banner['status'] ?? '') === '1') ? 'selected' : '' ?>>Activado</option>
<option value="2" <?= ((string)($banner['status'] ?? '') === '2') ? 'selected' : '' ?>>Borrador</option>
</select></div>
<div class="ec-banner-edit-field full"><label for="ecEditTitulo">Título</label><input type="text" name="titulo" id="ecEditTitulo" value="<?= $ecBannerValue('titulo') ?>" required></div>
<div class="ec-banner-edit-field full"><label for="ecEditDescCorta">Descripción corta</label><input type="text" name="desc_corta" id="ecEditDescCorta" value="<?= $ecBannerValue('desc_corta') ?>"></div>
<div class="ec-banner-edit-field full"><label for="ecEditURL">URL de destino</label><input type="text" name="url" id="ecEditURL" value="<?= $ecBannerValue('url') ?>"><div class="ec-banner-edit-help">Enlace que se abrirá al hacer clic en el banner.</div></div>
<div class="ec-banner-edit-field full"><label for="ecEditEncabezado">Encabezado</label><input type="text" name="encabezado" id="ecEditEncabezado" value="<?= $ecBannerValue('encabezado') ?>"></div>
<div class="ec-banner-edit-field full"><label for="ecEditDescripcion">Descripción</label><input type="text" name="descripcion" id="ecEditDescripcion" value="<?= $ecBannerValue('descripcion') ?>"></div>
</div>
<div class="ec-banner-edit-separator"></div>
<h2 class="ec-banner-edit-section">Imágenes del banner</h2>
<div class="ec-banner-edit-grid">
<div class="ec-banner-edit-field">
<label for="ecEditWeb">Imagen web</label>
<input type="file" name="imagen_web" id="ecEditWeb" accept="image/*">
<input type="hidden" name="imagen_web" value="<?= $ecBannerValue('imagen_web') ?>">
<div class="ec-banner-edit-help">Deja el campo vacío para conservar la imagen existente.</div>
<?php if ($ecWebImage): ?><img class="ec-banner-edit-image" id="ecCurrentWeb" src="<?= $ecBannerEscape($ecWebImage) ?>" alt="Imagen web actual"><a class="ec-banner-edit-image-link" href="<?= $ecBannerEscape($ecWebImage) ?>" target="_blank" rel="noopener noreferrer">Ver imagen actual ↗</a><?php endif; ?>
<img class="ec-banner-edit-image ec-banner-edit-preview" id="ecNewWeb" alt="Vista previa de la nueva imagen web">
</div>
<div class="ec-banner-edit-field">
<label for="ecEditMobile">Imagen móvil</label>
<input type="file" name="imagen_mobile" id="ecEditMobile" accept="image/*">
<input type="hidden" name="imagen_mobile" value="<?= $ecBannerValue('imagen_mobile') ?>">
<div class="ec-banner-edit-help">Deja el campo vacío para conservar la imagen existente.</div>
<?php if ($ecMobileImage): ?><img class="ec-banner-edit-image" id="ecCurrentMobile" src="<?= $ecBannerEscape($ecMobileImage) ?>" alt="Imagen móvil actual"><a class="ec-banner-edit-image-link" href="<?= $ecBannerEscape($ecMobileImage) ?>" target="_blank" rel="noopener noreferrer">Ver imagen actual ↗</a><?php endif; ?>
<img class="ec-banner-edit-image ec-banner-edit-preview" id="ecNewMobile" alt="Vista previa de la nueva imagen móvil">
</div>
</div>
</div>
<footer class="ec-banner-edit-footer"><small>Los cambios se guardarán en el banner de Bolivia.</small><div class="ec-banner-edit-actions"><a class="ec-banner-edit-button" href="/al-control/banner">Cancelar</a><button type="submit" name="enviar" value="Editar" class="ec-banner-edit-button ec-banner-edit-submit">Guardar cambios</button></div></footer>
</form>
</section></div></div>
<script>
(function(){
 function preview(fileId, previewId, currentId){
  const input=document.getElementById(fileId),img=document.getElementById(previewId),current=document.getElementById(currentId);
  if(!input||!img)return;
  input.addEventListener('change',function(){
   if(img.dataset.objectUrl){URL.revokeObjectURL(img.dataset.objectUrl);delete img.dataset.objectUrl;}
   const file=input.files&&input.files[0];
   if(file&&file.type.startsWith('image/')){const url=URL.createObjectURL(file);img.dataset.objectUrl=url;img.src=url;img.style.display='block';if(current)current.style.display='none';}
   else{img.removeAttribute('src');img.style.display='none';if(current)current.style.display='block';}
  });
 }
 preview('ecEditWeb','ecNewWeb','ecCurrentWeb');
 preview('ecEditMobile','ecNewMobile','ecCurrentMobile');
})();
</script>
