<?php
if (empty($_SESSION['csrf_orden_ejecutivo'])) {
    $_SESSION['csrf_orden_ejecutivo'] = bin2hex(random_bytes(32));
}
$porIdioma = ['espaniol' => [], 'ingles' => []];
foreach ($items ?? [] as $documento) {
    if (isset($porIdioma[$documento['idioma'] ?? '']) && in_array((string)($documento['status'] ?? ''), ['1', '2'], true)) {
        $porIdioma[$documento['idioma']][] = $documento;
    }
}
?>
<h5 class="card-title fw-semibold mb-1">Documentos de Inversionista</h5>
<p class="text-muted mb-3">Categoría: Ejecutivo · Orden de aparición en la web pública</p>
<div class="alert alert-light border mb-3">
    <strong>Ordenar gerencia:</strong> arrastra las filas hacia arriba o abajo usando el ícono <i class="ti ti-grip-vertical"></i>.
    Después pulsa <strong>Guardar orden</strong>. Español e Inglés se ordenan de forma independiente.
</div>
<ul class="nav nav-tabs mb-3" role="tablist">
    <?php foreach (['espaniol' => 'Español', 'ingles' => 'Inglés'] as $idioma => $nombre): ?>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link <?php echo $idioma === 'espaniol' ? 'active' : ''; ?>" data-bs-toggle="tab"
                data-bs-target="#orden-<?php echo $idioma; ?>" role="tab">
                <?php echo $nombre; ?> (<?php echo count($porIdioma[$idioma]); ?>)
            </button>
        </li>
    <?php endforeach; ?>
</ul>
<div class="tab-content">
    <?php foreach (['espaniol' => 'Español', 'ingles' => 'Inglés'] as $idioma => $nombre): ?>
        <div class="tab-pane fade <?php echo $idioma === 'espaniol' ? 'show active' : ''; ?>" id="orden-<?php echo $idioma; ?>" role="tabpanel">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <input class="form-control form-control-sm js-buscar-orden" type="search" style="max-width:300px" placeholder="Buscar documento..." aria-label="Buscar <?php echo $nombre; ?>">
                <button type="button" class="btn btn-primary js-guardar-orden" data-idioma="<?php echo $idioma; ?>" disabled>Guardar orden</button>
            </div>
            <p class="small text-muted js-aviso-orden" role="status" aria-live="polite">El orden actual se muestra completo para permitir mover registros entre posiciones.</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light"><tr>
                        <th style="width:55px">Mover</th><th style="width:65px">Orden</th><th>ID</th><th>Título</th><th>Subtítulo</th><th>Estado</th><th>Acciones</th>
                    </tr></thead>
                    <tbody class="js-orden-filas" data-idioma="<?php echo $idioma; ?>">
                        <?php foreach ($porIdioma[$idioma] as $index => $item): ?>
                            <tr data-id="<?php echo (int)$item['id']; ?>">
                                <td><span class="js-arrastrar-orden" draggable="true" role="button" tabindex="0" aria-label="Mover <?php echo htmlspecialchars($item['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" title="Arrastrar para ordenar" style="cursor:grab; touch-action:none; display:inline-block; padding:7px; border:1px solid #dde2e7; border-radius:5px"><i class="ti ti-grip-vertical"></i></span></td>
                                <td class="js-posicion-orden fw-semibold"><?php echo $index + 1; ?></td>
                                <td><?php echo (int)$item['id']; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($item['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($item['subtitulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><span class="badge <?php echo ($item['status'] ?? '') === '1' ? 'bg-success' : (($item['status'] ?? '') === '2' ? 'bg-warning text-dark' : 'bg-danger'); ?>"><?php echo htmlspecialchars(($estados[$item['status'] ?? '']['label'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-light-info text-info" href="<?php echo URL_PATH; ?>/al-control/document-inversionista/<?php echo (int)$item['id']; ?>" title="Editar"><i class="ti ti-pencil"></i></a>
                                    <a class="btn btn-sm btn-light-danger text-danger" href="<?php echo URL_PATH; ?>/al-control/document-inversionista-eliminar/<?php echo (int)$item['id']; ?>" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este registro?');"><i class="ti ti-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<style>
    .js-orden-filas tr.orden-en-movimiento {opacity:.45;background:#e7f0ff}
    .js-orden-filas tr.orden-destino {outline:2px dashed #5d87ff;outline-offset:-2px}
    .js-orden-filas .js-arrastrar-orden:focus {outline:2px solid #5d87ff}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#orden-espaniol, #orden-ingles').forEach(function (panel) {
        var tbody = panel.querySelector('.js-orden-filas');
        var buscar = panel.querySelector('.js-buscar-orden');
        var guardar = panel.querySelector('.js-guardar-orden');
        var aviso = panel.querySelector('.js-aviso-orden');
        var arrastrada = null;
        var guardando = false;
        function renumerar() {
            Array.from(tbody.querySelectorAll('tr[data-id]')).forEach(function (fila, index) {
                fila.querySelector('.js-posicion-orden').textContent = index + 1;
            });
        }
        function cambio() {
            renumerar();
            guardar.disabled = false;
            aviso.textContent = 'Hay cambios pendientes. Pulsa Guardar orden para aplicarlos en la web.';
        }
        buscar.addEventListener('input', function () {
            var texto = buscar.value.trim().toLocaleLowerCase();
            tbody.querySelectorAll('tr[data-id]').forEach(function (fila) {
                fila.hidden = !fila.textContent.toLocaleLowerCase().includes(texto);
                fila.style.display = fila.hidden ? 'none' : '';
            });
            aviso.textContent = texto ? 'Limpia la búsqueda para arrastrar filas sin alterar posiciones ocultas.' :
                (guardar.disabled ? 'Arrastra las filas para cambiar el orden.' : 'Cambios pendientes de guardar.');
        });
        tbody.addEventListener('dragstart', function (evento) {
            var handle = evento.target.closest('.js-arrastrar-orden');
            if (!handle || buscar.value.trim() || guardando) { evento.preventDefault(); return; }
            arrastrada = handle.closest('tr[data-id]');
            arrastrada.classList.add('orden-en-movimiento');
            evento.dataTransfer.effectAllowed = 'move';
            evento.dataTransfer.setData('text/plain', arrastrada.dataset.id);
        });
        tbody.addEventListener('dragover', function (evento) {
            if (!arrastrada) return;
            var destino = evento.target.closest('tr[data-id]');
            if (!destino || destino === arrastrada) return;
            evento.preventDefault();
            evento.dataTransfer.dropEffect = 'move';
            destino.classList.add('orden-destino');
        });
        tbody.addEventListener('dragleave', function (evento) {
            var fila = evento.target.closest('tr[data-id]');
            if (fila) fila.classList.remove('orden-destino');
        });
        tbody.addEventListener('drop', function (evento) {
            if (!arrastrada) return;
            evento.preventDefault();
            var destino = evento.target.closest('tr[data-id]');
            if (destino && destino !== arrastrada) {
                var anterior = Array.from(tbody.children).indexOf(arrastrada);
                var objetivo = Array.from(tbody.children).indexOf(destino);
                tbody.insertBefore(arrastrada, anterior < objetivo ? destino.nextSibling : destino);
                cambio();
            }
            limpiar();
        });
        function limpiar() {
            tbody.querySelectorAll('.orden-en-movimiento, .orden-destino').forEach(function (fila) {
                fila.classList.remove('orden-en-movimiento', 'orden-destino');
            });
            arrastrada = null;
        }
        tbody.addEventListener('dragend', limpiar);
        // Teclado: espacio/enter sobre el asa, luego flechas arriba/abajo para mover.
        tbody.addEventListener('keydown', function (evento) {
            var handle = evento.target.closest('.js-arrastrar-orden');
            if (!handle || buscar.value.trim() || guardando) return;
            if (evento.key !== 'ArrowUp' && evento.key !== 'ArrowDown') return;
            evento.preventDefault();
            var fila = handle.closest('tr[data-id]');
            var vecina = evento.key === 'ArrowUp' ? fila.previousElementSibling : fila.nextElementSibling;
            if (!vecina) return;
            tbody.insertBefore(fila, evento.key === 'ArrowUp' ? vecina : vecina.nextSibling);
            handle.focus();
            cambio();
        });
        guardar.addEventListener('click', async function () {
            if (guardando || buscar.value.trim()) return;
            guardando = true;
            guardar.disabled = true;
            aviso.textContent = 'Guardando...';
            var ids = Array.from(tbody.querySelectorAll('tr[data-id]')).map(function (fila) { return Number(fila.dataset.id); });
            try {
                var respuesta = await fetch('<?php echo URL_PATH; ?>/al-control/document-inversionista-guardar-orden-ejecutivo', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': <?php echo json_encode($_SESSION['csrf_orden_ejecutivo']); ?>},
                    body: JSON.stringify({idioma: tbody.dataset.idioma, ids: ids})
                });
                var datos = await respuesta.json();
                if (!respuesta.ok || !datos.success) throw new Error(datos.message || 'No se pudo guardar.');
                aviso.textContent = datos.message;
            } catch (error) {
                aviso.textContent = (error.message || 'Error de conexión') + ' Intenta guardar nuevamente.';
                guardar.disabled = false;
            } finally { guardando = false; }
        });
    });
});
</script>
