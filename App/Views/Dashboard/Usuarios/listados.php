<?php
$e = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$usuarios = is_array($data_Usuarios ?? null) ? $data_Usuarios : [];

$rolesMap = [
    '10' => ['SuperAdmin', 'role-super'],
    '20' => ['Admin', 'role-admin'],
    '30' => ['Inversionista', 'role-invest'],
    '40' => ['Editor', 'role-editor'],
    '50' => ['Api', 'role-api'],
];

$statusMap = [
    '0' => ['Desactivado', 'status-off'],
    '1' => ['Activado', 'status-on'],
];
?>
<style>
.user-list-ui{min-width:0;max-width:100%}
.user-list-ui *,.user-list-ui *::before,.user-list-ui *::after{box-sizing:border-box}
.user-list-ui .ux-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.user-list-ui .ux-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:22px 24px 16px}
.user-list-ui .ux-title{margin:0;font-size:18px;font-weight:700;color:#18283e}
.user-list-ui .ux-subtitle{color:#728099;font-size:13px;margin-top:4px}
.user-list-ui .ux-count{display:inline-block;border:1px solid #dce6f6;color:#4c6386;background:#f6f9ff;border-radius:30px;padding:5px 11px;font-size:12px;font-weight:600}
.user-list-ui .ux-toolbar{display:flex;gap:12px;flex-wrap:wrap;align-items:center;padding:0 24px 18px}
.user-list-ui .ux-search{flex:1;min-width:240px;border:1px solid #dce4f0;border-radius:9px;height:43px;padding:9px 13px}
.user-list-ui .ux-select{width:auto;min-width:110px;border:1px solid #dce4f0;border-radius:9px;height:43px;padding:9px 13px;background:#fff}
.user-list-ui .ux-add{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 16px;border-radius:10px;border:1px solid #dce7fc;background:#4f75ff;color:#fff;text-decoration:none;font-size:13px;font-weight:600;white-space:nowrap}
.user-list-ui .ux-add:hover{text-decoration:none;background:#4168f2;color:#fff}
.user-list-ui .ux-list{padding:0 20px 10px}
.user-list-ui .ux-row{display:grid;grid-template-columns:70px minmax(180px,1.1fr) minmax(220px,1.3fr) minmax(140px,.8fr) minmax(120px,.8fr) auto;gap:14px;align-items:center;padding:16px 8px;border-top:1px solid #edf0f5}
.user-list-ui .ux-row.ux-header-row{padding-top:6px;padding-bottom:14px;border-top:none;color:#18283e;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.02em}
.user-list-ui .ux-name{font-size:14px;font-weight:700;color:#243854;line-height:1.45;overflow-wrap:anywhere}
.user-list-ui .ux-email{font-size:13px;color:#5f718b;overflow-wrap:anywhere}
.user-list-ui .ux-actions{display:flex;flex-wrap:wrap;gap:7px}
.user-list-ui .ux-action{display:inline-flex;align-items:center;justify-content:center;min-width:34px;min-height:34px;padding:6px 10px;border-radius:8px;border:1px solid #e1e7f1;background:#fff;color:#44648b;text-decoration:none;font-size:12px;gap:5px}
.user-list-ui .ux-action:hover{background:#f2f6ff;border-color:#b9cafa;color:#2956b2;text-decoration:none}
.user-list-ui .ux-danger:hover{color:#b73737;background:#fff2f2;border-color:#f1c1c1}
.user-list-ui .ux-pill{display:inline-flex;align-items:center;justify-content:center;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;white-space:nowrap}
.user-list-ui .role-super{background:#efe9ff;color:#6447db}
.user-list-ui .role-admin{background:#eaf1ff;color:#315fce}
.user-list-ui .role-invest{background:#e7faf3;color:#0f8c5b}
.user-list-ui .role-editor{background:#fff5e5;color:#ad6b00}
.user-list-ui .role-api{background:#f1f3f5;color:#485467}
.user-list-ui .status-on{background:#e8f7ee;color:#107749}
.user-list-ui .status-off{background:#fff0f0;color:#b73737}
.user-list-ui .ux-empty{text-align:center;padding:40px 16px;color:#65738b}
.user-list-ui .ux-footer{border-top:1px solid #edf0f5;padding:18px 20px 22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
.user-list-ui .ux-pages{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.user-list-ui .ux-page-btn{border:1px solid #dce4f0;background:#fff;color:#44648b;border-radius:8px;padding:8px 12px;font-size:12px;font-weight:600}
.user-list-ui .ux-page-btn:disabled{opacity:.5;cursor:not-allowed}
@media(max-width:1100px){.user-list-ui .ux-row{grid-template-columns:70px minmax(170px,1fr) minmax(220px,1.2fr) minmax(120px,.8fr) minmax(110px,.8fr)}}
@media(max-width:900px){.user-list-ui .ux-head{padding:18px 16px 14px}.user-list-ui .ux-toolbar{padding:0 16px 18px}.user-list-ui .ux-list{padding:0 14px 8px}.user-list-ui .ux-row.ux-header-row{display:none}.user-list-ui .ux-row{grid-template-columns:minmax(0,1fr);gap:10px;padding:16px 4px}.user-list-ui .ux-footer{padding:16px}.user-list-ui .ux-actions{justify-content:flex-start}}
</style>
<div class="container-fluid user-list-ui">
    <div class="ux-panel mb-4">
        <div class="ux-head">
            <div>
                <h2 class="ux-title">Listado de usuarios</h2>
                <div class="ux-subtitle">Gestiona accesos del administrador con una experiencia visual más clara y consistente.</div>
            </div>
            <span class="ux-count" id="userTotalCount"><?php echo count($usuarios); ?> usuarios</span>
        </div>
        <div class="ux-toolbar">
            <input type="search" id="userSearch" class="ux-search" placeholder="Buscar por nombre, correo, rol o estado..." aria-label="Buscar usuarios">
            <select id="userPerPage" class="ux-select" aria-label="Usuarios por página">
                <option value="10">10 por página</option>
                <option value="20">20 por página</option>
                <option value="50">50 por página</option>
                <option value="9999">Todos</option>
            </select>
            <a class="ux-add" href="/al-control/usuarios-agregar">+ Agregar usuario</a>
        </div>
    </div>

    <?php if (isset($_GET['delete']) && $_GET['delete'] === 'ok'): ?>
        <div class="alert alert-success rounded-3">Usuario eliminado correctamente.</div>
    <?php endif; ?>

    <div class="ux-panel mb-4">
        <div class="ux-head">
            <div>
                <h2 class="ux-title">Usuarios registrados</h2>
                <div class="ux-subtitle">Edita o elimina usuarios desde acciones rápidas.</div>
            </div>
        </div>
        <div class="ux-list" id="userListWrap">
            <div class="ux-row ux-header-row">
                <div>Acción</div>
                <div>Nombre</div>
                <div>Email</div>
                <div>Rol</div>
                <div>Estado</div>
                <div></div>
            </div>

            <?php if (!$usuarios): ?>
                <div class="ux-empty">No se encontraron usuarios registrados.</div>
            <?php else: ?>
                <?php foreach ($usuarios as $usuario):
                    $id = (int)($usuario['id'] ?? 0);
                    $role = $rolesMap[(string)($usuario['rol'] ?? '')] ?? ['Sin rol', 'role-api'];
                    $status = $statusMap[(string)($usuario['status'] ?? '')] ?? ['Sin estado', 'status-off'];
                    $searchBase = mb_strtolower(trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['email'] ?? '') . ' ' . $role[0] . ' ' . $status[0]), 'UTF-8');
                ?>
                    <article class="ux-row user-record" data-search="<?php echo $e($searchBase); ?>">
                        <div class="ux-actions">
                            <a class="ux-action" href="/al-control/usuarios-editar/<?php echo $id; ?>" title="Editar">Editar</a>
                            <a class="ux-action ux-danger" href="/al-control/usuarios-eliminar/<?php echo $id; ?>" title="Eliminar" onclick="return confirm('¿Eliminar este usuario?');">Eliminar</a>
                        </div>
                        <div class="ux-name"><?php echo $e($usuario['nombre'] ?? ''); ?></div>
                        <div class="ux-email"><?php echo $e($usuario['email'] ?? ''); ?></div>
                        <div><span class="ux-pill <?php echo $e($role[1]); ?>"><?php echo $e($role[0]); ?></span></div>
                        <div><span class="ux-pill <?php echo $e($status[1]); ?>"><?php echo $e($status[0]); ?></span></div>
                        <div></div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($usuarios): ?>
            <div class="ux-footer">
                <span class="ux-subtitle" id="userPageInfo">Mostrando registros</span>
                <div class="ux-pages">
                    <button type="button" id="userPrev" class="ux-page-btn">Anterior</button>
                    <button type="button" id="userNext" class="ux-page-btn">Siguiente</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if ($usuarios): ?>
<script>
(function(){
    const search = document.getElementById('userSearch');
    const perPage = document.getElementById('userPerPage');
    const prev = document.getElementById('userPrev');
    const next = document.getElementById('userNext');
    const pageInfo = document.getElementById('userPageInfo');
    const totalCount = document.getElementById('userTotalCount');
    const rows = Array.from(document.querySelectorAll('.user-record'));
    let currentPage = 1;

    function filteredRows(){
        const term = (search.value || '').toLowerCase().trim();
        return rows.filter(row => (row.dataset.search || '').includes(term));
    }

    function render(){
        const visible = filteredRows();
        const size = parseInt(perPage.value, 10) || 10;
        const totalPages = Math.max(1, Math.ceil(visible.length / size));
        if (currentPage > totalPages) currentPage = totalPages;
        const start = (currentPage - 1) * size;
        const end = start + size;
        rows.forEach(r => r.style.display = 'none');
        visible.slice(start, end).forEach(r => r.style.display = window.innerWidth <= 900 ? 'grid' : 'grid');
        pageInfo.textContent = 'Página ' + currentPage + ' de ' + totalPages + ' · ' + visible.length + ' resultado(s)';
        totalCount.textContent = visible.length + ' usuarios';
        prev.disabled = currentPage <= 1;
        next.disabled = currentPage >= totalPages;
    }

    search.addEventListener('input', function(){ currentPage = 1; render(); });
    perPage.addEventListener('change', function(){ currentPage = 1; render(); });
    prev.addEventListener('click', function(){ if (currentPage > 1) { currentPage--; render(); } });
    next.addEventListener('click', function(){ if (currentPage < 99999) { currentPage++; render(); } });
    render();
})();
</script>
<?php endif; ?>
