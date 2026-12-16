<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-user-plus fs-4"></i>
                    </div>
                    <div>
                        <h4 class="card-title fw-bold mb-0">Agregar usuario</h4>
                        <small class="text-muted">Crea un nuevo usuario del sistema manteniendo la misma línea visual del módulo.</small>
                    </div>
                </div>
                <a href="/al-control/usuarios-listado" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-medium">
                    <i class="ti ti-arrow-left me-1"></i> Volver al listado
                </a>
            </div>

            <?php if (!empty($msj)): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4" role="alert">
                    <i class="ti ti-circle-check-filled fs-4 me-2"></i>
                    <div><strong>¡Éxito!</strong> El usuario se registró correctamente. <a href="/al-control/usuarios-listado" class="alert-link">Ir al listado</a>.</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <style>
                .user-form-section { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; transition: all .3s ease; }
                .user-form-section:hover { box-shadow: 0 4px 12px rgba(0,0,0,.03); border-color: #cbd5e1; }
                .user-form-control:focus, .user-form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); }
                .user-input-group-text { background-color: #fff; border-right: none; color: #64748b; }
                .user-input-group .form-control { border-left: none; padding-left: 0; }
                .user-input-group .form-control:focus { border-color: #dee2e6; box-shadow: none; }
                .user-input-group:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); border-radius: .375rem; }
                .user-input-group:focus-within .user-input-group-text,
                .user-input-group:focus-within .form-control { border-color: #3b82f6; }
            </style>

            <form method="post" action="" id="formAgregarUsuario">
                <div class="user-form-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-user fs-5"></i> 1. Datos del usuario
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nombre <span class="text-danger">*</span></label>
                            <div class="input-group user-input-group">
                                <span class="input-group-text user-input-group-text"><i class="ti ti-user"></i></span>
                                <input type="text" class="form-control user-form-control" id="nombre" name="registroNombre" placeholder="Ej. Renzo Tejada" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Correo electrónico <span class="text-danger">*</span></label>
                            <div class="input-group user-input-group">
                                <span class="input-group-text user-input-group-text"><i class="ti ti-mail"></i></span>
                                <input type="email" class="form-control user-form-control" id="email" name="registroEmail" placeholder="correo@dominio.com" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="user-form-section mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-lock fs-5"></i> 2. Seguridad y acceso
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Contraseña <span class="text-danger">*</span></label>
                            <div class="input-group user-input-group">
                                <span class="input-group-text user-input-group-text"><i class="ti ti-key"></i></span>
                                <input type="password" class="form-control user-form-control" id="pass" name="registroPassword" placeholder="Ingrese una contraseña" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Rol <span class="text-danger">*</span></label>
                            <select name="registrorol" id="rol" class="form-select user-form-select" required>
                                <option value="" hidden>Seleccione un rol</option>
                                <option value="20">Admin</option>
                                <option value="30">Inversionista</option>
                                <option value="40">Editor</option>
                                <option value="50">Api</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top flex-wrap">
                    <a href="/al-control/usuarios-listado" class="btn btn-light btn-lg px-4 fw-medium text-dark border">Cancelar</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold shadow-sm">
                        <i class="ti ti-device-floppy me-1"></i> Agregar usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
