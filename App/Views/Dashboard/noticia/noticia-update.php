<!-- Alicorp Bolivia: formulario de edición responsivo, conservando los campos y nombres originales. -->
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
</style>
<div class="container-fluid">
 <div class="ec-edit-page">
  <div class="ec-edit-header">
   <div>
    <div class="ec-edit-eyebrow">Administrador / Noticias</div>
    <h1>Editar noticia</h1>
    <p>Actualiza la información y guarda los cambios cuando termines.</p>
   </div>
   <a class="ec-edit-button ec-edit-button--light" href="/al-control/noticias" aria-label="Volver al listado de noticias">&#8592; Volver al listado</a>
  </div>
  <div class="ec-edit-card">
   <form class="ec-edit-fields" method="post" action="" enctype="multipart/form-data">
   <div class="ec-edit-card-inner">
    <div class="ec-edit-section-title">Información de la publicación</div>

                            <div class="mb-3">
                                <label class="form-label">Idioma</label>
                                <div class="col-md-10">
                                    <?php
                                    $idiomas = [
                                        '1' => 'Español',
                                        '2' => 'Ingles'
                                    ];
                                    ?>
                                    <select name="idIdioma" id="idIdioma" class="form-control">
                                        <?php foreach ($idiomas as $k => $idioma):
                                            $selected = ($k==$noticia['idIdioma']? 'selected' :''); ?>
                                            <option value="<?php echo $k ?>" <?php echo $selected; ?>><?php echo $idioma ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Título</label>
                                <div class="col-md-10">
                                    <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars((string) ($noticia['titulo'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripción corta</label>
                                <div class="col-md-10">
                                    <input type="text" name="desc_corta" class="form-control" value="<?php echo htmlspecialchars((string) ($noticia['desc_corta'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slug (url)</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="text" name="slug" value="<?php echo htmlspecialchars((string) ($noticia['slug'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <div class="col-md-10">
                                    <?php
                                    $categorias = [
                                        '' => 'Seleccionar categoría',
                                        '1' => 'Reconocimientos',
                                        '2' => 'Iniciativas',
                                        '3' => 'Cultura',
                                        '4' => 'Hitos',
                                        '5' => 'Marcas y Productos',
                                        '6' => 'Resultados Anuales',
                                        '7' => 'Novedades',
                                        '8' => 'Reportes Financieros',
                                        '9' => 'Historias',
                                    ];
                                    ?>
                                    <select name="idCat" id="idCat" class="form-control">
                                        <?php foreach ($categorias as $k => $cat):
                                            $selected = ($k==$noticia['idCat']? 'selected' :''); ?>
                                            <option value="<?php echo $k ?>" <?php echo $selected; ?>><?php echo $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contenido</label>
                                <div class="col-lg-12">
                                    <textarea class="ckeditor" rows="50" name="contenido" id="editor" style="width:100%"><?php echo $noticia['contenido'] ?></textarea>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Url Imagen Desk</label>
                                <div class="col-md-10">
                                    <input type="file" name="image_desk" class="form-control" value="<?php echo $noticia['image_desk'] ?>">
                                    <input type="hidden" name="image_desk_hidden" value="<?php echo $noticia['image_desk'] ?>">
                                    <br>
                                    <?php if($noticia['image_desk']): ?>
                                    <span class="help-block"><a href="<?php echo htmlspecialchars(resolve_media_file_url($noticia['image_desk']), ENT_QUOTES, 'UTF-8'); ?>" target="_blank">Ver imagen</a></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Url Imagen Mobile</label>
                                <div class="col-md-10">
                                    <input type="file" name="image_mobile" class="form-control" value="<?php echo $noticia['image_mobile'] ?>">
                                    <input type="hidden" name="image_mobile_hidden" value="<?php echo $noticia['image_mobile'] ?>">
                                    <br>
                                    <?php if($noticia['image_mobile']): ?>
                                        <span class="help-block"><a href="<?php echo htmlspecialchars(resolve_media_file_url($noticia['image_mobile']), ENT_QUOTES, 'UTF-8'); ?>" target="_blank">Ver imagen</a></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fecha de publicación</label>
                                <div class="col-md-10">
                                    <input type="date" name="fch_pub" class="form-control" value="<?php echo date("Y-m-d", strtotime($noticia['fch_publicacion']))  ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="labelfor" class="form-label">Estado</label>
                                <div class="col-md-10">
                                    <?php
                                    $estados = [
                                        ''  => 'Seleccionar',
                                        '1' => 'Activado',
                                        '2' => 'Borrador',
                                        '3' => 'Programado'
                                    ];
                                    ?>
                                    <select name="status" id="status" class="form-control">
                                        <?php foreach ($estados as $k => $estado):
                                            $selected = ($k == $noticia['status']) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo $k; ?>" <?php echo $selected; ?>>
                                                <?php echo $estado; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <?php
                            // Si ya está programado, mostramos el campo
                            $mostrar_fecha = ($noticia['status'] == '3') ? 'block' : 'none';
                            ?>

                            <div class="mb-3" id="programarFechaBox" style="display:<?= $mostrar_fecha ?>;">
                                <label class="form-label">Fecha a Programar</label>
                                <div class="col-md-10">
                                    <input type="datetime-local"
                                           name="fecha_programada"
                                           id="fecha_programada"
                                           class="form-control"
                                           value="<?php echo !empty($noticia['fecha_programada'])
                                               ? date('Y-m-d\TH:i', strtotime($noticia['fecha_programada']))
                                               : '' ?>">
                                </div>
                            </div>

                            
   </div>
   <div class="ec-edit-footer">
    <span class="ec-edit-footer-note">Revisa los datos antes de guardar.</span>
    <div class="ec-edit-footer-actions">
     <a class="ec-edit-button ec-edit-button--light" href="/al-control/noticias">Cancelar</a>
     <button type="submit" name="enviar" value="Editar" class="ec-edit-button ec-edit-button--primary">Guardar cambios</button>
    </div>
   </div>
   </form>
   <?php if (!empty($msj)): ?>
<div class="alert alert-success ec-edit-message" role="status">Cambios guardados correctamente. <a class="alert-link" href="/al-control/noticias">Volver al listado</a></div>
<?php endif; ?>
  </div>
 </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const status = document.getElementById("status");
        const box = document.getElementById("programarFechaBox");
        const fecha = document.getElementById("fecha_programada");

        function toggleFecha() {
            if (status.value === "3") {
                box.style.display = "block";
                fecha.required = true;
            } else {
                box.style.display = "none";
                fecha.required = false;
            }
        }

        toggleFecha();

        status.addEventListener("change", toggleFecha);

        // Forzar minutos = 00 siempre
        fecha.addEventListener("input", function () {
            if (!this.value) return;

            const [datePart, timePart] = this.value.split("T");
            if (!timePart) return;

            const hora = timePart.split(":")[0];
            this.value = `${datePart}T${hora}:00`;
        });
    });
</script>




