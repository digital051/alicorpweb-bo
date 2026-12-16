<!-- Header End -->
<div class="container-fluid">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Listado de Archivos</h5>
                <?php if ($api_error): ?>
                    <div class="alert alert-danger">
                        <?php echo $api_error; ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0 align-middle">
                            <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Archivos</h6>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($objects): ?>
                                <?php foreach ($objects as $object) : ?>
                                    <tr>
                                        <td><a href="<?php echo URL_PATH . '/' . ltrim($object, '/'); ?>" target="_blank"><?php echo basename($object); ?></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td>No hay archivos disponibles.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
