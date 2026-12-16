<div class="container-fluid">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <?php
                $categoriaActual = isset($categoria) ? trim((string)$categoria) : '';
                $esKits = ($categoriaActual === 'kits');

                $estados = [
                    '1' => ['label' => 'Activado', 'class' => 'bg-success'],
                    '2' => ['label' => 'Borrador', 'class' => 'bg-warning text-dark'],
                    '3' => ['label' => 'Eliminado', 'class' => 'bg-danger'],
                ];

                if (!function_exists('normalizarClaveDocumento')) {
                    function normalizarClaveDocumento($texto)
                    {
                        $texto = trim((string)$texto);
                        $texto = mb_strtolower($texto, 'UTF-8');

                        $reemplazos = [
                            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
                            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
                            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
                            'ñ' => 'n'
                        ];

                        $texto = strtr($texto, $reemplazos);
                        $texto = preg_replace('/[^a-z0-9]+/u', '-', $texto);
                        $texto = trim($texto, '-');

                        return $texto ?: 'sin-clave';
                    }
                }
                ?>

                <?php if ($esKits): ?>
                    <h5 class="card-title fw-semibold mb-1">Orden de Inversionista</h5>
                    <p class="text-muted mb-4">
                        Categoría: <?php echo htmlspecialchars(ucfirst($categoriaActual)); ?>
                    </p>

                <?php
                $grupos = [];

                if (!empty($items)) {
                    foreach ($items as $item) {
                        $clave = !empty($item['grupo_traduccion'])
                            ? trim($item['grupo_traduccion'])
                            : normalizarClaveDocumento($item['titulo'] ?? '');

                        if (!isset($grupos[$clave])) {
                            $grupos[$clave] = [
                                'clave' => $clave,
                                'titulo_base' => $item['titulo'] ?? '',
                                'orden' => isset($item['orden']) ? (int)$item['orden'] : 0,
                                'es' => null,
                                'en' => [],
                            ];
                        }

                        if (isset($item['orden']) && (int)$item['orden'] > 0) {
                            $grupos[$clave]['orden'] = (int)$item['orden'];
                        }

                        if (($item['idioma'] ?? '') === 'espaniol') {
                            $grupos[$clave]['es'] = $item;
                        }

                        if (($item['idioma'] ?? '') === 'ingles') {
                            $grupos[$clave]['en'][] = $item;
                        }
                    }

                    uasort($grupos, function ($a, $b) {
                        $ordenA = (int)($a['orden'] ?? 0);
                        $ordenB = (int)($b['orden'] ?? 0);

                        if ($ordenA === $ordenB) {
                            return strcmp($a['titulo_base'] ?? '', $b['titulo_base'] ?? '');
                        }

                        if ($ordenA === 0) return 1;
                        if ($ordenB === 0) return -1;

                        return $ordenA <=> $ordenB;
                    });
                }
                ?>

                    <div class="card mb-4">
                        <div class="card-body py-3">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <div class="alert alert-light border mb-0">
                                        <strong>Modo ordenamiento:</strong> arrastra una fila desde el ícono de mover.
                                        Al guardar, se actualizará el mismo orden para Español e Inglés del mismo grupo.
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                                    <a href="<?php echo URL_PATH; ?>/al-control/document-inversionista-ubicaciones/<?php echo (int)$id; ?>" class="btn btn-outline-secondary">
                                        Recargar
                                    </a>

                                    <button type="button" id="btnGuardarOrden" class="btn btn-primary">
                                        Guardar orden
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small id="estadoGuardado" class="text-muted"></small>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="text-dark">
                                <tr>
                                    <th class="border-bottom-0 text-center" style="width: 60px;"><h6 class="fw-semibold mb-0">Mover</h6></th>
                                    <th class="border-bottom-0 text-center" style="width: 80px;"><h6 class="fw-semibold mb-0">Orden</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Español</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Inglés</h6></th>
                                    <th class="border-bottom-0 text-center" style="width: 140px;"><h6 class="fw-semibold mb-0">Estado ES</h6></th>
                                    <th class="border-bottom-0 text-center" style="width: 140px;"><h6 class="fw-semibold mb-0">Estado EN</h6></th>
                                    <th class="border-bottom-0 text-center" style="width: 150px;"><h6 class="fw-semibold mb-0">Acciones</h6></th>
                                </tr>
                                </thead>
                                <tbody id="sortable-list">
                                <?php if (!empty($grupos)): ?>
                                    <?php
                                    $contadorOrden = 1;
                                    foreach ($grupos as $grupo):
                                        $es = $grupo['es'] ?? null;
                                        $enLista = $grupo['en'] ?? [];
                                        $enPrincipal = !empty($enLista) ? $enLista[0] : null;

                                        $estadoEs = $es && isset($estados[$es['status']]) ? $estados[$es['status']] : ['label' => '-', 'class' => 'bg-secondary'];
                                        $estadoEn = $enPrincipal && isset($estados[$enPrincipal['status']]) ? $estados[$enPrincipal['status']] : ['label' => '-', 'class' => 'bg-secondary'];

                                        $idsGrupo = [];
                                        if (!empty($es['id'])) $idsGrupo[] = (int)$es['id'];
                                        if (!empty($enLista)) {
                                            foreach ($enLista as $enTmp) {
                                                if (!empty($enTmp['id'])) $idsGrupo[] = (int)$enTmp['id'];
                                            }
                                        }
                                        ?>
                                        <tr data-clave="<?php echo htmlspecialchars($grupo['clave']); ?>" data-ids="<?php echo htmlspecialchars(implode(',', $idsGrupo)); ?>">
                                            <td class="text-center align-middle">
                                                <span class="drag-handle d-inline-flex align-items-center justify-content-center" style="cursor: grab; width: 32px; height: 32px; border-radius: 6px; border: 1px solid #dee2e6;"><i class="ti ti-grip-vertical"></i></span>
                                            </td>
                                            <td class="text-center align-middle"><span class="fw-semibold orden-visible"><?php echo $contadorOrden; ?></span></td>
                                            <td class="align-middle">
                                                <?php if ($es): ?>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($es['titulo']); ?></div>
                                                    <?php if (!empty($es['subtitulo'])): ?><small class="text-muted"><?php echo htmlspecialchars($es['subtitulo']); ?></small><?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin registro ES</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle">
                                                <?php if ($enPrincipal): ?>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($enPrincipal['titulo']); ?></div>
                                                    <?php if (!empty($enPrincipal['subtitulo'])): ?><small class="text-muted"><?php echo htmlspecialchars($enPrincipal['subtitulo']); ?></small><?php endif; ?>
                                                    <?php if (count($enLista) > 1): ?>
                                                        <div class="mt-1"><small class="text-danger">Hay <?php echo count($enLista); ?> registros en inglés para este título.</small></div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin registro EN</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center align-middle"><span class="badge <?php echo $estadoEs['class']; ?>"><?php echo htmlspecialchars($estadoEs['label']); ?></span></td>
                                            <td class="text-center align-middle"><span class="badge <?php echo $estadoEn['class']; ?>"><?php echo htmlspecialchars($estadoEn['label']); ?></span></td>
                                            <td class="text-center align-middle">
                                                <?php if ($es): ?>
                                                    <a class="ti ti-pencil me-2 text-primary" href="/al-control/document-inversionista/<?php echo (int)$es['id']; ?>" title="Editar Español"></a>
                                                    <a class="ti ti-trash me-2 text-danger" href="/al-control/document-inversionista-eliminar/<?php echo (int)$es['id']; ?>" title="Eliminar Español" onclick="return confirm('¿Seguro que deseas eliminar el registro en Español?');"></a>
                                                <?php endif; ?>
                                                <?php if ($enPrincipal): ?>
                                                    <a class="ti ti-language me-2 text-info" href="/al-control/document-inversionista/<?php echo (int)$enPrincipal['id']; ?>" title="Editar Inglés"></a>
                                                    <a class="ti ti-trash text-warning" href="/al-control/document-inversionista-eliminar/<?php echo (int)$enPrincipal['id']; ?>" title="Eliminar Inglés" onclick="return confirm('¿Seguro que deseas eliminar el registro en Inglés?');"></a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php $contadorOrden++; endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron registros para ordenar.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.3/Sortable.min.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const tbody = document.getElementById('sortable-list');
                            const btnGuardar = document.getElementById('btnGuardarOrden');
                            const estadoGuardado = document.getElementById('estadoGuardado');
                            if (!tbody || !btnGuardar) return;

                            function actualizarOrdenVisible() {
                                const filas = tbody.querySelectorAll('tr[data-clave]');
                                filas.forEach((fila, index) => {
                                    const celdaOrden = fila.querySelector('.orden-visible');
                                    if (celdaOrden) celdaOrden.textContent = index + 1;
                                });
                            }

                            function construirPayload() {
                                const filas = tbody.querySelectorAll('tr[data-clave]');
                                const items = [];
                                filas.forEach((fila, index) => {
                                    items.push({ clave: fila.getAttribute('data-clave') || '', orden: index + 1, ids: fila.getAttribute('data-ids') || '' });
                                });
                                return { categoria: '<?php echo htmlspecialchars($categoriaActual, ENT_QUOTES, 'UTF-8'); ?>', categoria_id: <?php echo isset($id) ? (int)$id : 0; ?>, items: items };
                            }

                            function guardarOrden() {
                                const payload = construirPayload();
                                estadoGuardado.textContent = 'Guardando orden...';
                                btnGuardar.disabled = true;

                                fetch('<?php echo URL_PATH; ?>/al-control/document-inversionista-guardar-orden', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                                    body: JSON.stringify(payload)
                                })
                                    .then(async function (response) {
                                        const text = await response.text();
                                        let data = null;
                                        try { data = JSON.parse(text); } catch (e) { throw new Error('Respuesta no válida del servidor: ' + text); }
                                        if (!response.ok) throw new Error(data.message || 'Error al guardar.');
                                        return data;
                                    })
                                    .then(function (data) { estadoGuardado.textContent = data.message || 'Orden guardado correctamente.'; })
                                    .catch(function (error) { estadoGuardado.textContent = error.message || 'Error al guardar el orden.'; })
                                    .finally(function () { btnGuardar.disabled = false; });
                            }

                            Sortable.create(tbody, { animation: 180, handle: '.drag-handle', onEnd: function () { actualizarOrdenVisible(); } });
                            actualizarOrdenVisible();
                            btnGuardar.addEventListener('click', guardarOrden);
                        });
                    </script>
                <?php elseif ($categoriaActual === 'ejecutivo'): ?>
                    <?php include __DIR__ . '/docu-orden-ejecutivo.php'; ?>
                <?php else: ?>

                    <h5 class="card-title fw-semibold mb-1">Documentos de Inversionista</h5>
                    <p class="text-muted mb-4">
                        Categoría: <?php echo htmlspecialchars(ucfirst($categoriaActual)); ?>
                    </p>

                <?php
                $itemsEspaniol = [];
                $itemsIngles = [];

                if (!empty($items)) {
                    foreach ($items as $item) {
                        if (($item['idioma'] ?? '') === 'espaniol') {
                            $itemsEspaniol[] = $item;
                        } elseif (($item['idioma'] ?? '') === 'ingles') {
                            $itemsIngles[] = $item;
                        }
                    }
                }
                ?>

                    <style>
                        .nav-tabs .nav-link { color: #5a6a85; font-weight: 500; cursor: pointer; }
                        .nav-tabs .nav-link.active { color: #5d87ff; border-bottom: 2px solid #5d87ff; }
                        .tab-content { padding-top: 20px; }
                    </style>

                    <ul class="nav nav-tabs mb-4 border-bottom" id="idiomaTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active border-0 bg-transparent" id="es-tab" data-bs-toggle="tab" data-bs-target="#es-panel" type="button" role="tab" aria-controls="es-panel" aria-selected="true" style="color: #5d87ff; font-weight: 500;">
                                Español (<?php echo count($itemsEspaniol); ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link border-0 bg-transparent" id="en-tab" data-bs-toggle="tab" data-bs-target="#en-panel" type="button" role="tab" aria-controls="en-panel" aria-selected="false">
                                Inglés (<?php echo count($itemsIngles); ?>)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="idiomaTabsContent">

                        <div class="tab-pane fade show active" id="es-panel" role="tabpanel" aria-labelledby="es-tab">

                            <div class="row mb-3 align-items-center">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <label class="d-flex align-items-center gap-2 mb-0 text-muted">
                                        Mostrar
                                        <select class="form-select form-select-sm w-auto custom-per-page" data-target="tbodyEspaniol">
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="50">50</option>
                                            <option value="10000">Todos</option>
                                        </select>
                                        registros
                                    </label>
                                </div>
                                <div class="col-sm-6 d-flex justify-content-end mt-2 mt-sm-0">
                                    <input type="text" class="form-control form-control-sm w-auto custom-search" data-target="tbodyEspaniol" placeholder="Buscar documento...">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0 w-100 table-hover">
                                    <thead class="text-dark bg-light border-bottom">
                                    <tr>
                                        <th class="border-bottom-0 text-center" style="width: 80px;"><h6 class="fw-semibold mb-0">ID</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Título</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Subtítulo</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 120px;"><h6 class="fw-semibold mb-0">Año</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 140px;"><h6 class="fw-semibold mb-0">Estado</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 120px;"><h6 class="fw-semibold mb-0">Acciones</h6></th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbodyEspaniol">
                                    <?php foreach ($itemsEspaniol as $item): ?>
                                        <?php $estado = isset($estados[$item['status']]) ? $estados[$item['status']] : ['label' => '-', 'class' => 'bg-secondary']; ?>
                                        <tr class="custom-row">
                                            <td class="text-center align-middle"><?php echo (int)$item['id']; ?></td>
                                            <td class="align-middle fw-semibold"><?php echo htmlspecialchars($item['titulo'] ?? '-'); ?></td>
                                            <td class="align-middle text-muted"><?php echo !empty($item['subtitulo']) ? htmlspecialchars($item['subtitulo']) : '-'; ?></td>
                                            <td class="text-center align-middle"><?php echo !empty($item['anio']) ? htmlspecialchars($item['anio']) : '-'; ?></td>
                                            <td class="text-center align-middle"><span class="badge <?php echo $estado['class']; ?>"><?php echo htmlspecialchars($estado['label']); ?></span></td>
                                            <td class="text-center align-middle">
                                                <a class="btn btn-sm btn-light-primary text-primary me-1" href="/al-control/document-inversionista/<?php echo (int)$item['id']; ?>" title="Editar"><i class="ti ti-pencil"></i></a>
                                                <a class="btn btn-sm btn-light-danger text-danger" href="/al-control/document-inversionista-eliminar/<?php echo (int)$item['id']; ?>" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este registro?');"><i class="ti ti-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                                <div class="text-muted small custom-info" data-target="tbodyEspaniol"></div>
                                <ul class="pagination pagination-sm mb-0 custom-pagination" data-target="tbodyEspaniol"></ul>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="en-panel" role="tabpanel" aria-labelledby="en-tab">

                            <div class="row mb-3 align-items-center">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <label class="d-flex align-items-center gap-2 mb-0 text-muted">
                                        Mostrar
                                        <select class="form-select form-select-sm w-auto custom-per-page" data-target="tbodyIngles">
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="50">50</option>
                                            <option value="10000">Todos</option>
                                        </select>
                                        registros
                                    </label>
                                </div>
                                <div class="col-sm-6 d-flex justify-content-end mt-2 mt-sm-0">
                                    <input type="text" class="form-control form-control-sm w-auto custom-search" data-target="tbodyIngles" placeholder="Buscar documento...">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0 w-100 table-hover">
                                    <thead class="text-dark bg-light border-bottom">
                                    <tr>
                                        <th class="border-bottom-0 text-center" style="width: 80px;"><h6 class="fw-semibold mb-0">ID</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Título</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Subtítulo</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 120px;"><h6 class="fw-semibold mb-0">Año</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 140px;"><h6 class="fw-semibold mb-0">Estado</h6></th>
                                        <th class="border-bottom-0 text-center" style="width: 120px;"><h6 class="fw-semibold mb-0">Acciones</h6></th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbodyIngles">
                                    <?php foreach ($itemsIngles as $item): ?>
                                        <?php $estado = isset($estados[$item['status']]) ? $estados[$item['status']] : ['label' => '-', 'class' => 'bg-secondary']; ?>
                                        <tr class="custom-row">
                                            <td class="text-center align-middle"><?php echo (int)$item['id']; ?></td>
                                            <td class="align-middle fw-semibold"><?php echo htmlspecialchars($item['titulo'] ?? '-'); ?></td>
                                            <td class="align-middle text-muted"><?php echo !empty($item['subtitulo']) ? htmlspecialchars($item['subtitulo']) : '-'; ?></td>
                                            <td class="text-center align-middle"><?php echo !empty($item['anio']) ? htmlspecialchars($item['anio']) : '-'; ?></td>
                                            <td class="text-center align-middle"><span class="badge <?php echo $estado['class']; ?>"><?php echo htmlspecialchars($estado['label']); ?></span></td>
                                            <td class="text-center align-middle">
                                                <a class="btn btn-sm btn-light-info text-info me-1" href="/al-control/document-inversionista/<?php echo (int)$item['id']; ?>" title="Editar"><i class="ti ti-pencil"></i></a>
                                                <a class="btn btn-sm btn-light-danger text-danger" href="/al-control/document-inversionista-eliminar/<?php echo (int)$item['id']; ?>" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este registro?');"><i class="ti ti-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                                <div class="text-muted small custom-info" data-target="tbodyIngles"></div>
                                <ul class="pagination pagination-sm mb-0 custom-pagination" data-target="tbodyIngles"></ul>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            function initCustomTable(tbodyId) {
                                const tbody = document.getElementById(tbodyId);
                                if (!tbody) return;

                                const perPageSelect = document.querySelector(`.custom-per-page[data-target="${tbodyId}"]`);
                                const searchInput = document.querySelector(`.custom-search[data-target="${tbodyId}"]`);
                                const infoText = document.querySelector(`.custom-info[data-target="${tbodyId}"]`);
                                const paginationList = document.querySelector(`.custom-pagination[data-target="${tbodyId}"]`);

                                let allRows = Array.from(tbody.querySelectorAll('tr.custom-row'));
                                let filteredRows = [...allRows];
                                let currentPage = 1;
                                let rowsPerPage = parseInt(perPageSelect.value);

                                function renderTable() {
                                    const totalRows = filteredRows.length;
                                    const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;
                                    if (currentPage > totalPages) currentPage = totalPages;

                                    const startIndex = (currentPage - 1) * rowsPerPage;
                                    const endIndex = Math.min(startIndex + rowsPerPage, totalRows);

                                    // Ocultar todo
                                    allRows.forEach(row => row.style.display = 'none');

                                    // Mostrar solo los de la página actual
                                    for (let i = startIndex; i < endIndex; i++) {
                                        filteredRows[i].style.display = '';
                                    }

                                    // Actualizar texto info
                                    infoText.innerHTML = `Mostrando del ${totalRows === 0 ? 0 : startIndex + 1} al ${endIndex} de ${totalRows} registros`;

                                    // Renderizar botones de paginado
                                    renderPagination(totalPages);
                                }

                                function renderPagination(totalPages) {
                                    paginationList.innerHTML = '';

                                    if (totalPages <= 1) return; // Si solo hay una página, ocultar paginador

                                    // Botón Anterior
                                    const prevLi = document.createElement('li');
                                    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                                    prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Anterior</a>`;
                                    paginationList.appendChild(prevLi);

                                    // Lógica de números (con puntos suspensivos si son muchos)
                                    let maxVisibleButtons = 5;
                                    let startPage = Math.max(1, currentPage - Math.floor(maxVisibleButtons / 2));
                                    let endPage = Math.min(totalPages, startPage + maxVisibleButtons - 1);

                                    if (endPage - startPage + 1 < maxVisibleButtons) {
                                        startPage = Math.max(1, endPage - maxVisibleButtons + 1);
                                    }

                                    if (startPage > 1) {
                                        paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                                        if (startPage > 2) paginationList.innerHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                                    }

                                    for (let i = startPage; i <= endPage; i++) {
                                        const li = document.createElement('li');
                                        li.className = `page-item ${currentPage === i ? 'active' : ''}`;
                                        li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                                        paginationList.appendChild(li);
                                    }

                                    if (endPage < totalPages) {
                                        if (endPage < totalPages - 1) paginationList.innerHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                                        paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                                    }

                                    // Botón Siguiente
                                    const nextLi = document.createElement('li');
                                    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
                                    nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Siguiente</a>`;
                                    paginationList.appendChild(nextLi);
                                }

                                // Listeners de eventos
                                perPageSelect.addEventListener('change', (e) => {
                                    rowsPerPage = parseInt(e.target.value);
                                    currentPage = 1;
                                    renderTable();
                                });

                                searchInput.addEventListener('input', (e) => {
                                    const term = e.target.value.toLowerCase().trim();
                                    filteredRows = allRows.filter(row => {
                                        // Buscar en todo el texto de la fila (Título, subtitulo, año, etc)
                                        return row.textContent.toLowerCase().includes(term);
                                    });
                                    currentPage = 1;
                                    renderTable();
                                });

                                paginationList.addEventListener('click', (e) => {
                                    e.preventDefault();
                                    if (e.target.tagName === 'A' && !e.target.parentElement.classList.contains('disabled')) {
                                        currentPage = parseInt(e.target.getAttribute('data-page'));
                                        renderTable();
                                    }
                                });

                                // Iniciar la tabla
                                renderTable();
                            }

                            // Inicializamos ambas tablas
                            initCustomTable('tbodyEspaniol');
                            initCustomTable('tbodyIngles');

                            // Efectos visuales de los tabs (pestañas)
                            const tabs = document.querySelectorAll('button[data-bs-toggle="tab"]');
                            tabs.forEach(tab => {
                                tab.addEventListener('shown.bs.tab', function (event) {
                                    event.target.style.color = '#5d87ff';

                                    if(event.relatedTarget) {
                                        event.relatedTarget.style.color = '#5a6a85';
                                    }
                                });
                            });
                        });
                    </script>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="<?php echo URL_PATH; ?>/al-control/document-inversionista" class="btn btn-outline-secondary">
                        Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>