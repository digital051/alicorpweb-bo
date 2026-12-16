<!-- Alicorp Bolivia: formulario de creación UX/UI consistente con edición v1.4. -->
<?php
$formData = isset($formData) && is_array($formData) ? $formData : [];
$fieldValue = function ($name, $default = '') use ($formData) {
    return isset($formData[$name])
        ? htmlspecialchars((string)$formData[$name], ENT_QUOTES, 'UTF-8')
        : htmlspecialchars((string)$default, ENT_QUOTES, 'UTF-8');
};
$isSelected = function ($name, $value, $default = '') use ($formData) {
    $current = isset($formData[$name]) ? (string)$formData[$name] : (string)$default;
    return $current === (string)$value ? ' selected' : '';
};
?>
<style>
.ec-edit-page {max-width: 1120px; margin: 0 auto; padding: 8px 12px 42px; color: #273348;}
.ec-edit-header {display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px;}
.ec-edit-eyebrow {font-size:12px;font-weight:700;color:#77849a;text-transform:uppercase;letter-spacing:.08em;margin-bottom:5px;}
.ec-edit-header h1 {font-size:26px;line-height:1.2;font-weight:750;color:#19273a;margin:0 0 6px;}
.ec-edit-header p {margin:0;color:#718096;font-size:14px;}
.ec-edit-button {display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:10px 17px;border:1px solid #dae2ed;border-radius:10px;text-decoration:none;font-size:14px;font-weight:650;transition:background .15s,color .15s;cursor:pointer;}
.ec-edit-button--light {background:#fff;color:#33445b;}
.ec-edit-button--light:hover {background:#f1f5f9;color:#243349;text-decoration:none;}
.ec-edit-button--primary {background:#536df4;border-color:#536df4;color:#fff;box-shadow:0 5px 12px rgba(83,109,244,.16);}
.ec-edit-button--primary:hover {background:#3f58dc;color:#fff;}
.ec-edit-card {background:#fff;border:1px solid #e7ebf2;border-radius:15px;box-shadow:0 5px 28px rgba(22,34,57,.045);overflow:hidden;}
.ec-edit-card-inner {padding:26px 30px 10px;}
.ec-edit-section-title {font-size:16px;font-weight:750;margin:4px 0 20px;color:#243147;}
.ec-edit-fields .mb-3 {margin-bottom:20px!important;}
.ec-edit-fields .form-label,.ec-edit-fields .control-label {display:block;font-weight:650;font-size:13px;color:#34445c;margin-bottom:7px;width:auto;max-width:none;}
.ec-edit-fields .col-md-10,.ec-edit-fields .col-lg-12,.ec-edit-fields .col-md-12 {width:100%;max-width:100%;padding-left:0;padding-right:0;flex:none;}
.ec-edit-fields .form-control {max-width:100%;min-height:42px;border-color:#dbe2eb;border-radius:8px;color:#34445c;box-shadow:none;}
.ec-edit-fields .form-control:focus {border-color:#536df4;box-shadow:0 0 0 3px rgba(83,109,244,.1);}
.ec-edit-fields textarea {max-width:100%;}
.ec-edit-fields .note-editor,.ec-edit-fields .cke,.ec-edit-fields .cke_contents {max-width:100%;}
.ec-edit-fields .note-editor,.ec-edit-fields .cke {overflow:hidden;}
.ec-edit-fields input[type=file] {height:auto;padding:9px;}
.ec-edit-footer {position:sticky;bottom:0;z-index:3;background:rgba(255,255,255,.97);border-top:1px solid #e8edf4;padding:16px 30px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;backdrop-filter:blur(8px);}
.ec-edit-footer-note {font-size:12px;color:#7b8697;}
.ec-edit-footer-actions {display:flex;gap:10px;flex-wrap:wrap;}
.ec-edit-message {margin:0 30px 22px;}
@media(max-width:767px){.ec-edit-page{padding:4px 0 28px}.ec-edit-header h1{font-size:22px}.ec-edit-card-inner{padding:20px 16px 4px}.ec-edit-footer{padding:14px 16px}.ec-edit-footer-actions{width:100%}.ec-edit-footer-actions .ec-edit-button{flex:1}.ec-edit-footer-note{display:none}}
.ec-edit-fields .position-relative .list-group{max-width:100%;}
.ec-edit-help{font-size:12px;color:#77849a;margin:-9px 0 18px;}
.ec-edit-card-inner>.ec-edit-section-title:not(:first-child){margin-top:22px;}
.ec-edit-card-inner .col-md-4{width:100%;max-width:100%;}
.ec-edit-fields .cke_contents{min-height:220px;}
.ec-edit-footer .ec-edit-button--primary{font-family:inherit;}
</style>
<div class="container-fluid"><div class="ec-edit-page">
 <header class="ec-edit-header">
  <div><div class="ec-edit-eyebrow">Administrador / Noticias</div><h1>Agregar noticia</h1>
   <p>Completa la información para crear una nueva noticia de Alicorp Bolivia.</p></div>
  <a class="ec-edit-button ec-edit-button--light" href="/al-control/noticias" aria-label="Volver al listado">&#8592; Volver al listado</a>
 </header>
 <div class="ec-edit-card">
  <form class="ec-edit-fields" method="post" action="" enctype="multipart/form-data" name="noticiafrom" id="noticiafrom">
   <div class="ec-edit-card-inner"><div class="ec-edit-section-title">Información de la publicación</div>

                            <div class="mb-3">
                                <label class="col-md-2 form-label">Idioma</label>
                                <div class="col-md-10">
                                    <select name="idIdioma" id="idIdioma" class="form-control">
                                        <option value="1"<?php echo $isSelected('idIdioma', 1, 1); ?>>Español</option>
                                        <option value="2"<?php echo $isSelected('idIdioma', 2); ?>>Inglés</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Título</label>
                                <div class="col-md-10">
                                    <input type="text" name="titulo" class="form-control" value="<?php echo $fieldValue('titulo'); ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Descripción corta</label>
                                <div class="col-md-10">
                                    <input type="text" name="desc_corta" class="form-control" value="<?php echo $fieldValue('desc_corta'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Slug (url)</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="text" name="slug" id="slug" value="<?php echo $fieldValue('slug'); ?>" required>
                                </div>
                                <span id="userCheckLine"></span>
                            </div>
                            <div class="mb-3 position-relative">
                                <label class="col-md-4 form-label">Búsqueda de noticia relacionada</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" name="busqueda" id="busqueda" autocomplete="off" value="<?php echo $fieldValue('busqueda'); ?>">
                                    <input type="hidden" name="slug_traducido" id="slugSeleccionado" value="<?php echo $fieldValue('slug_traducido'); ?>">
                                    <div id="sugerencias" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="col-md-2 form-label">Categoría</label>
                                <div class="col-md-10">
                                    <select name="idCat" id="idCat" class="form-control" required>
                                        <option value="">Seleccionar categoría</option>
                                        <option value="1"<?php echo $isSelected('idCat', 1); ?>>Reconocimientos</option>
                                        <option value="2"<?php echo $isSelected('idCat', 2); ?>>Iniciativas</option>
                                        <option value="3"<?php echo $isSelected('idCat', 3); ?>>Cultura</option>
                                        <option value="4"<?php echo $isSelected('idCat', 4); ?>>Hitos</option>
                                        <option value="5"<?php echo $isSelected('idCat', 5); ?>>Marcas y Productos</option>
                                        <option value="6"<?php echo $isSelected('idCat', 6); ?>>Resultados Anuales</option>
                                        <option value="7"<?php echo $isSelected('idCat', 7); ?>>Novedades</option>
                                        <option value="8"<?php echo $isSelected('idCat', 8); ?>>Reportes Financieros</option>
                                        <option value="9"<?php echo $isSelected('idCat', 9); ?>>Historias</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="col-md-2 form-label">Contenido</label>
                                <div class="col-md-10">
                                    <textarea class="ckeditor" rows="16" name="contenido" id="editor"><?php echo $fieldValue('contenido'); ?></textarea>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Imagen de escritorio</label>
                                <div class="col-md-10">
                                    <input type="file" name="image_desk" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Imagen móvil</label>
                                <div class="col-md-10">
                                    <input type="file" name="image_mobile" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="col-md-2 form-label">Fecha de publicación</label>
                                <div class="col-md-10">
                                    <input type="date" name="fch_pub" class="form-control" value="<?php echo $fieldValue('fch_pub'); ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="labelfor" class="col-md-2 form-label">Estado</label>
                                <div class="col-md-10">
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="">Seleccionar</option>
                                        <option value="1"<?php echo $isSelected('status', 1); ?>>Activado</option>
                                        <option value="2"<?php echo $isSelected('status', 2); ?>>Borrador</option>
                                        <option value="3"<?php echo $isSelected('status', 3); ?>>Programado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3" id="programarFechaBox" style="display:<?php echo ($fieldValue('status') === '3') ? 'block' : 'none'; ?>;">
                                <label class="col-md-2 form-label">Fecha a Programar</label>
                                <div class="col-md-10">
                                    <input type="datetime-local" name="fecha_programada" id="fecha_programada" class="form-control" step="3600" value="<?php echo $fieldValue('fecha_programada'); ?>">
                                </div>
                            </div>
                            
   </div>
   <footer class="ec-edit-footer"><span class="ec-edit-footer-note">Revisa los datos antes de publicar.</span>
    <div class="ec-edit-footer-actions"><a href="/al-control/noticias" class="ec-edit-button ec-edit-button--light">Cancelar</a>
     <button type="submit" name="enviar" value="Agregar" class="ec-edit-button ec-edit-button--primary">Crear noticia</button>
    </div>
   </footer>
  </form>
  <?php if (!empty($error)): ?><div class="alert alert-danger ec-edit-message" role="alert"><?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
<?php if (!empty($msj)): ?><div class="alert alert-success ec-edit-message" role="status">Noticia guardada correctamente. <a href="/al-control/noticias" class="alert-link">Volver al listado</a></div><?php endif; ?>
 </div>
</div></div>
<script>
    const status = document.getElementById("status");
    const box = document.getElementById("programarFechaBox");
    const fecha = document.getElementById("fecha_programada");

    if (status.value === "3") {
        box.style.display = "block";
        fecha.required = true;
    }

    status.addEventListener("change", function () {
        if (this.value === "3") {
            box.style.display = "block";
            fecha.required = true;
        } else {
            box.style.display = "none";
            fecha.required = false;
            fecha.value = "";
        }
    });

    // Forzar minutos a 00 automáticamente
    fecha.addEventListener("change", function () {
        if (!this.value) return;

        let valor = this.value; // 2025-11-26T14:35
        let partes = valor.split("T");

        if (partes.length === 2) {
            let fechaParte = partes[0];
            let horaParte = partes[1].split(":")[0]; // solo hora

            this.value = `${fechaParte}T${horaParte}:00`;
        }
    });
</script>


