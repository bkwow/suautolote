<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
        <p class="text-muted">Bienvenido, <?= $usuario_actual['nombre'] ?> (<?= ucfirst($usuario_actual['rol']) ?>)</p>
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $total_vehiculos ?></h4>
                        <small>Total Vehículos</small>
                    </div>
                    <div>
                        <i class="bi bi-car-front display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $vehiculos_disponibles ?></h4>
                        <small>Disponibles</small>
                    </div>
                    <div>
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $total_clientes ?></h4>
                        <small>Clientes</small>
                    </div>
                    <div>
                        <i class="bi bi-people display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $creditos_pendientes ?></h4>
                        <small>Créditos Pendientes</small>
                    </div>
                    <div>
                        <i class="bi bi-clock display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Vehículos recientes -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-car-front"></i> Vehículos Recientes</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($vehiculos_recientes)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Marca/Modelo</th>
                                    <th>Año</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vehiculos_recientes as $vehiculo): ?>
                                <tr>
                                    <td>
                                        <strong><?= $vehiculo['marca'] ?></strong><br>
                                        <small><?= $vehiculo['modelo'] ?></small>
                                    </td>
                                    <td><?= $vehiculo['anio'] ?></td>
                                    <td>$<?= number_format($vehiculo['precio'], 2) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $vehiculo['estado'] == 'disponible' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($vehiculo['estado']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No hay vehículos registrados</p>
                <?php endif; ?>

                <div class="text-end">
                    <a href="<?= base_url('/admin/vehiculos') ?>" class="btn btn-primary btn-sm">
                        Ver todos los vehículos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Créditos pendientes -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-credit-card"></i> Créditos Pendientes</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($creditos_recientes)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Vehículo</th>
                                    <th>Monto</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($creditos_recientes, 0, 5) as $credito): ?>
                                <tr>
                                    <td>
                                        <strong><?= $credito['nombres'] ?></strong><br>
                                        <small><?= $credito['dui'] ?></small>
                                    </td>
                                    <td>
                                        <?= $credito['marca'] ?> <?= $credito['modelo'] ?><br>
                                        <small><?= $credito['anio'] ?></small>
                                    </td>
                                    <td>$<?= number_format($credito['monto_credito'], 2) ?></td>
                                    <td><?= date('d/m/Y', strtotime($credito['fecha_solicitud'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No hay créditos pendientes</p>
                <?php endif; ?>

                <div class="text-end">
                    <a href="<?= base_url('/admin/creditos') ?>" class="btn btn-primary btn-sm">
                        Ver todos los créditos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>