<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-calendar"></i> Plan de Pagos</h2>
            <a href="<?= base_url('/admin/pagos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Pagos
            </a>
        </div>
    </div>
</div>

<!-- Información del Crédito -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6>Información del Cliente</h6>
            </div>
            <div class="card-body">
                <p><strong><?= ($credito['nombres'] ?? 'N/A') . ' ' . ($credito['apellidos'] ?? '') ?></strong></p>
                <p class="text-muted mb-1">DUI: <?= $credito['dui'] ?? 'N/A' ?></p>
                <p class="text-muted mb-0">Tel: <?= $credito['telefono'] ?? 'N/A' ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6>Detalles del Crédito</h6>
            </div>
            <div class="card-body">
                <p><strong>Vehículo:</strong> <?= ($credito['marca'] ?? 'N/A') . ' ' . ($credito['modelo'] ?? '') ?></p>
                <p><strong>Monto:</strong> $<?= number_format($credito['monto_credito'] ?? 0, 2) ?></p>
                <p><strong>Cuota:</strong> $<?= number_format($credito['cuota_mensual'] ?? 0, 2) ?></p>
                <p><strong>Plazo:</strong> <?= ($credito['plazo_meses'] ?? 0) ?> meses</p>
            </div>
        </div>
    </div>
</div>

<!-- Plan de Pagos -->
<div class="card">
    <div class="card-header">
        <h5>Plan de Pagos</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($pagos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Fecha Vencimiento</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Fecha Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos as $pago): ?>
                        <tr class="<?= $pago['estado'] == 'pagado' ? 'table-success' : ($pago['estado'] == 'vencido' ? 'table-danger' : '') ?>">
                            <td><strong><?= $pago['numero_cuota'] ?></strong></td>
                            <td><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?></td>
                            <td>$<?= number_format($pago['monto_cuota'], 2) ?></td>
                            <td>
                                <span class="badge <?= $pago['estado'] == 'pagado' ? 'bg-success' : ($pago['estado'] == 'vencido' ? 'bg-danger' : 'bg-warning') ?>">
                                    <?= ucfirst($pago['estado']) ?>
                                </span>
                            </td>
                            <td><?= $pago['fecha_pago'] ? date('d/m/Y', strtotime($pago['fecha_pago'])) : '-' ?></td>
                            <td>
                                <?php if ($pago['estado'] != 'pagado'): ?>
                                    <a href="<?= base_url('/admin/pagos/registrar/' . $pago['id']) ?>"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-cash"></i> Pagar
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No hay plan de pagos generado</h4>
                <p class="text-muted">Este crédito aún no tiene cuotas generadas</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>