<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-car-front"></i> Vehículos Disponibles</h1>
        <p class="text-muted">Lista de vehículos disponibles para venta</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Vehículos Disponibles</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($vehiculos)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Marca/Modelo</th>
                                    <th>Año</th>
                                    <th>VIN</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vehiculos as $vehiculo): ?>
                                <tr>
                                    <td>
                                        <strong><?= $vehiculo['marca'] ?> <?= $vehiculo['modelo'] ?></strong>
                                    </td>
                                    <td><?= $vehiculo['anio'] ?></td>
                                    <td><small><?= $vehiculo['vin'] ?></small></td>
                                    <td>$<?= number_format($vehiculo['precio'], 2) ?></td>
                                    <td>
                                        <a href="<?= base_url('/admin/vehiculos/ver/' . $vehiculo['id']) ?>" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <a href="<?= base_url('/admin/creditos/crear?vehiculo_id=' . $vehiculo['id']) ?>" class="btn btn-sm btn-success">
                                            <i class="bi bi-plus-circle"></i> Crear Crédito
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No hay vehículos disponibles en este momento.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <a href="<?= base_url('/admin/vehiculos') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver a Vehículos
        </a>
    </div>
</div>

<?= $this->endSection() ?>