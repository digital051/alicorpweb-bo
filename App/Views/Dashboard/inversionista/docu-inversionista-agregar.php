<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-file-plus fs-4"></i>
                    </div>
                    <div>
                        <h4 class="card-title fw-bold mb-0">Agregar documento</h4>
                        <small class="text-muted">Nuevo registro del módulo de inversionistas con la misma línea visual del resto del administrador.</small>
                    </div>
                </div>
                <a href="/al-control/document-inversionista" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-medium">
                    <i class="ti ti-arrow-left me-1"></i> Volver
                </a>
            </div>

            <?php if(isset($msj) && $msj): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4" role="alert">
                    <i class="ti ti-circle-check-filled fs-4 me-2"></i>
                    <div><strong>¡Éxito!</strong> El documento se guardó correctamente. <a href="/al-control/document-inversionista" class="alert-link">Ir al listado</a>.</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <style>
                .form-section { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; transition: all 0.3s ease; }
                .form-section:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-color: #cbd5e1; }
                .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15); }
                .input-group-text { background-color: #fff; border-right: none; color: #64748b; }
                .input-group .form-control { border-left: none; padding-left: 0; }
                .input-group .form-control:focus { border-color: #dee2e6; box-shadow: none; }
                .input-group:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15); border-radius: 0.375rem; }
                .input-group:focus-within .input-group-text, .input-group:focus-within .form-control { border-color: #3b82f6; }
            </style>

            <form method="post" name="form_agregar" id="form_agregar" action="" enctype="multipart/form-data">

                <div class="form-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-category fs-5"></i> 1. Clasificación y estado
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Idioma <span class="text-danger">*</span></label>
                            <select name="idioma" id="idioma" class="form-select" required>
                                <option value="" selected disabled>Seleccionar idioma...</option>
                                <option value="espaniol">Español</option>
                                <option value="ingles">Inglés</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Ubicación <span class="text-danger">*</span></label>
                            <select name="lugardocu" id="lugardocu" class="form-select" required>
                                <option value="" selected disabled>Seleccionar categoría...</option>
                                <option value="kits">Kit para Inversionistas</option>
                                <option value="presentaciones">Otras Presentaciones</option>
                                <option value="acuerdos">Junta de Accionistas (Acuerdos)</option>
                                <option value="convocatoria">Junta de Accionistas (Convocatorias)</option>
                                <option value="directorio">Directorio</option>
                                <option value="ejecutivo">Gerencia</option>
                                <option value="estados">Información Financiera (Estados Financieros)</option>
                                <option value="conferencia">Información Financiera (Conference Calls)</option>
                                <option value="documento">Nuestros Documentos</option>
                                <option value="politicas">Nuestras Políticas</option>
                                <option value="procedimientos">Nuestros Procedimientos</option>
                                <option value="reglamentos">Nuestros Reglamentos</option>
                                <option value="otros">Otros Documentos</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Estado <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" selected disabled>Seleccionar estado...</option>
                                <option value="1">Activado (Visible)</option>
                                <option value="2">Borrador (Oculto)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-file-description fs-5"></i> 2. Información del documento
                    </h6>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold text-dark">Título</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-heading"></i></span>
                                <input type="text" name="titulo" class="form-control" placeholder="Ej. Reporte Trimestral Q1">
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-dark">Año</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                <input type="number" name="anio" class="form-control" placeholder="Ej. 2024" min="1900" max="2100">
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-dark">Subtítulo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-quote"></i></span>
                                <input type="text" name="subtitulo" class="form-control" placeholder="Información adicional breve">
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-dark">Contenido / descripción</label>
                            <textarea name="contenido" class="form-control" rows="4" placeholder="Escribe un resumen o descripción detallada del documento..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section mb-3" style="border-left: 4px solid #3b82f6;">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-cloud-upload fs-5"></i> 3. Archivo adjunto o enlace
                    </h6>

                    <div class="mb-4 bg-white p-3 rounded border">
                        <label class="form-label fw-semibold text-dark d-block mb-2">¿Qué tipo de fuente usarás?</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_archivo_radio" id="radioArchivo" value="archivo" checked>
                            <label class="form-check-label text-dark" for="radioArchivo">Subir archivo interno (PDF, Word)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_archivo_radio" id="radioEnlace" value="enlace">
                            <label class="form-check-label text-dark" for="radioEnlace">Vincular enlace externo (URL)</label>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12" id="boxArchivo">
                            <label class="form-label fw-semibold text-dark">Seleccionar archivo</label>
                            <input type="file" name="urlpdf" id="fileInput" class="form-control form-control-lg">
                            <small class="text-muted d-block mt-2">Si subes un archivo, se guardará según la ubicación seleccionada.</small>
                        </div>

                        <div class="col-md-12" id="boxEnlace" style="display:none;">
                            <label class="form-label fw-semibold text-dark">URL del documento externo</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="ti ti-link"></i></span>
                                <input type="url" name="urlpdf_link" id="linkInput" class="form-control" placeholder="https://ejemplo.com/documento.pdf" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top flex-wrap">
                    <a href="/al-control/document-inversionista" class="btn btn-light btn-lg px-4 fw-medium text-dark border">Cancelar</a>
                    <button type="button" id="btnGuardarDocumento" class="btn btn-primary btn-lg px-5 fw-bold shadow-sm">
                        <i class="ti ti-device-floppy me-1"></i> Guardar Documento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form_agregar');
    const radioArchivo = document.getElementById('radioArchivo');
    const radioEnlace = document.getElementById('radioEnlace');
    const boxArchivo = document.getElementById('boxArchivo');
    const boxEnlace = document.getElementById('boxEnlace');
    const fileInput = document.getElementById('fileInput');
    const linkInput = document.getElementById('linkInput');
    const btnGuardar = document.getElementById('btnGuardarDocumento');

    function toggleInputs() {
        if (radioArchivo.checked) {
            boxArchivo.style.display = 'block';
            boxEnlace.style.display = 'none';
            fileInput.disabled = false;
            fileInput.setAttribute('name', 'urlpdf');
            linkInput.disabled = true;
            linkInput.removeAttribute('name');
        } else {
            boxArchivo.style.display = 'none';
            boxEnlace.style.display = 'block';
            linkInput.disabled = false;
            linkInput.setAttribute('name', 'urlpdf');
            fileInput.disabled = true;
            fileInput.removeAttribute('name');
        }
    }

    radioArchivo.addEventListener('change', toggleInputs);
    radioEnlace.addEventListener('change', toggleInputs);
    toggleInputs();

    btnGuardar.addEventListener('click', function () {
        const idioma = document.getElementById('idioma');
        const lugardocu = document.getElementById('lugardocu');
        const status = document.getElementById('status');

        if (!idioma.value) { alert('Selecciona el idioma.'); idioma.focus(); return; }
        if (!lugardocu.value) { alert('Selecciona la ubicación.'); lugardocu.focus(); return; }
        if (!status.value) { alert('Selecciona el estado.'); status.focus(); return; }

        btnGuardar.disabled = true;
        btnGuardar.innerHTML = '<i class="ti ti-loader me-1"></i> Guardando...';
        form.submit();
    });
});
</script>
