<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-exclamation-triangle text-danger"></i> Pagos Vencidos</h2>
            <a href="<?= base_url('/admin/pagos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Pagos
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas de Pagos Vencidos -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle display-4 text-danger"></i>
                <h3 class="text-danger"><?= count($pagos_vencidos ?? []) ?></h3>
                <p class="text-muted mb-0">Pagos Vencidos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="bi bi-currency-dollar display-4 text-warning"></i>
                <h3 class="text-warning">$<?= number_format($total_vencido ?? 0, 2) ?></h3>
                <p class="text-muted mb-0">Monto Total Vencido</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-info"></i>
                <h3 class="text-info"><?= count($clientes_morosos ?? []) ?></h3>
                <p class="text-muted mb-0">Clientes en Mora</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-dark">
            <div class="card-body text-center">
                <i class="bi bi-calendar-x display-4 text-dark"></i>
                <h3 class="text-dark"><?= $dias_promedio_vencido ?? 0 ?></h3>
                <p class="text-muted mb-0">Días Promedio Vencido</p>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Pagos Vencidos -->
<div class="card">
    <div class="card-header">
        <h5>Pagos Vencidos</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($pagos_vencidos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Cuota #</th>
                            <th>Monto</th>
                            <th>Días Vencido</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos_vencidos as $pago): ?>
                        <tr class="table-danger">
                            <td>
                                <strong><?= $pago['nombres'] ?? 'N/A' ?> <?= $pago['apellidos'] ?? '' ?></strong><br>
                                <small class="text-muted"><?= $pago['telefono'] ?? 'N/A' ?></small>
                            </td>
                            <td>
                                <strong><?= $pago['marca'] ?? 'N/A' ?> <?= $pago['modelo'] ?? '' ?></strong>
                            </td>
                            <td><strong># <?= $pago['numero_cuota'] ?></strong></td>
                            <td>
                                <strong>$<?= number_format($pago['monto_cuota'], 2) ?></strong>
                                <?php if ($pago['interes_mora'] > 0): ?>
                                    <br><small class="text-danger">+$<?= number_format($pago['interes_mora'], 2) ?> mora</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $dias = (new DateTime())->diff(new DateTime($pago['fecha_vencimiento']))->days;
                                echo '<span class="badge bg-danger">' . $dias . ' días</span>';
                                ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('/admin/pagos/registrar/' . $pago['id']) ?>"
                                       class="btn btn-success" title="Registrar pago">
                                        <i class="bi bi-cash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-check-circle display-1 text-success"></i>
                <h4 class="text-success mt-3">¡No hay pagos vencidos!</h4>
                <p class="text-muted">Todos los pagos están al día</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>