<!--  Header End -->
<div class="container-fluid">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Subir Archivos Locales </h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Directorio /media por predeterminado <br>
                                    Instrucciones:<br>
                                    1. Si solo desea que este en media deje el cuadro vacio.<br>
                                    2. Solo coloque el nombre correcto del directorio que esta ubicado dentro de /media.<br>
                                    3. Si dentro de /media tienen el directorio pdf y dentro de ese otro directorio por ejemplo(pdf/document)<br> el archivo que suba se colocara dentro de document.<br>
                                </label>
                                <input type="text" class="form-control" id="upload_dir" name="upload_dir">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Archivo (JPG, PNG, WEBP, XSL, PDF)</label>
                                <input type="file" class="form-control" id="upload_file" name="upload_file" required>
                            </div>
                            <input type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2"
                                   style="background-color:#4d4d4d;" value="upload" name="upload">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($api_error): ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Error </h5>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><?php echo $api_error ?></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($file_link): ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Archivo subido </h5>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><a target="_blank"
                                                         href="<?php echo $file_link ?>"><?php echo $file_link ?></a></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
