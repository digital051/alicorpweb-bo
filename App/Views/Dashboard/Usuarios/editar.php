<?php
$roles = [
    '20' => 'Admin',
    '30' => 'Inversionista',
    '40' => 'Editor',
    '50' => 'Api',
];
$status = [
    '0' => 'Desactivado',
    '1' => 'Activado',
];
?>
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-user-edit fs-4"></i>
                    </div>
                    <div>
                        <h4 class="card-title fw-bold mb-0">Editar usuario</h4>
                        <small class="text-muted">Actualiza los datos del usuario con una interfaz más limpia y consistente.</small>
                    </div>
                </div>
                <a href="/al-control/usuarios-listado" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-medium">
                    <i class="ti ti-arrow-left me-1"></i> Volver al listado
                </a>
            </div>

            <?php if (!empty($msj)): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4" role="alert">
                    <i class="ti ti-circle-check-filled fs-4 me-2"></i>
                    <div><strong>¡Listo!</strong> El usuario se editó correctamente. <a href="/al-control/usuarios-listado" class="alert-link">Ir al listado</a>.</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <style>
                .user-edit-section { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; transition: all .3s ease; }
                .user-edit-section:hover { box-shadow: 0 4px 12px rgba(0,0,0,.03); border-color: #cbd5e1; }
                .user-edit-control:focus, .user-edit-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); }
                .user-edit-group-text { background-color: #fff; border-right: none; color: #64748b; }
                .user-edit-group .form-control { border-left: none; padding-left: 0; }
                .user-edit-group .form-control:focus { border-color: #dee2e6; box-shadow: none; }
                .user-edit-group:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); border-radius: .375rem; }
                .user-edit-group:focus-within .user-edit-group-text,
                .user-edit-group:focus-within .form-control { border-color: #3b82f6; }
                .user-help-note { font-size: 12px; color: #64748b; }
            </style>

            <form method="post" action="" id="formEditarUsuario">
                <div class="user-edit-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-user fs-5"></i> 1. Datos del usuario
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nombre <span class="text-danger">*</span></label>
                            <div class="input-group user-edit-group">
                                <span class="input-group-text user-edit-group-text"><i class="ti ti-user"></i></span>
                                <input type="text" class="form-control user-edit-control" id="editarnombre" name="editarnombre" value="<?php echo htmlspecialchars($data_Usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Correo electrónico <span class="text-danger">*</span></label>
                            <div class="input-group user-edit-group">
                                <span class="input-group-text user-edit-group-text"><i class="ti ti-mail"></i></span>
                                <input type="email" class="form-control user-edit-control" id="editaremail" name="editaremail" value="<?php echo htmlspecialchars($data_Usuario['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="user-edit-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-settings fs-5"></i> 2. Seguridad y permisos
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Nueva contraseña</label>
                            <div class="input-group user-edit-group">
                                <span class="input-group-text user-edit-group-text"><i class="ti ti-key"></i></span>
                                <input type="password" class="form-control user-edit-control" id="editarpass" name="editarpass" value="" placeholder="Dejar vacío para mantener la actual">
                            </div>
                            <div class="user-help-note mt-2">Solo completa este campo si deseas cambiar la contraseña.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Rol <span class="text-danger">*</span></label>
                            <select name="editarol" id="editarol" class="form-select user-edit-select" required>
                                <?php foreach ($roles as $k => $rol): ?>
                                    <option value="<?php echo $k; ?>" <?php echo ((string)$k === (string)($data_Usuario['rol'] ?? '')) ? 'selected' : ''; ?>><?php echo $rol; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Estado <span class="text-danger">*</span></label>
                            <select name="editaestado" id="editaestado" class="form-select user-edit-select" required>
                                <?php foreach ($status as $k => $label): ?>
                                    <option value="<?php echo $k; ?>" <?php echo ((string)$k === (string)($data_Usuario['status'] ?? '')) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top flex-wrap">
                    <a href="/al-control/usuarios-listado" class="btn btn-light btn-lg px-4 fw-medium text-dark border">Cancelar</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold shadow-sm">
                        <i class="ti ti-device-floppy me-1"></i> Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
