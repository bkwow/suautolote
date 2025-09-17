<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-exclamation-triangle text-danger"></i> Pagos Vencidos</h2>
            <a href="<?= base_url('/pagos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Pagos
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas de morosidad -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h4><?= count($pagos_vencidos) ?></h4>
                <small>Pagos Vencidos</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h4>$<?= number_format($total_mora, 2) ?></h4>
                <small>Total Mora</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h4>$<?= number_format(array_sum(array_column($pagos_vencidos, 'monto_cuota')), 2) ?></h4>
                <small>Total Adeudado</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-secondary text-white">
            <div class="card-body text-center">
                <h4><?= count(array_unique(array_column($pagos_vencidos, 'credito_id'))) ?></h4>
                <small>Clientes Morosos</small>
            </div>
        </div>
    </div>
</div>

<!-- Lista de pagos vencidos -->
<div class="card">
    <div class="card-header">
        <h5>Lista de Pagos Vencidos</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($pagos_vencidos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Cuota #</th>
                            <th>Vencimiento</th>
                            <th>Días Atraso</th>
                            <th>Monto</th>
                            <th>Mora</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos_vencidos as $pago): ?>
                        <?php 
                        $diasAtraso = (new DateTime())->diff(new DateTime($pago['fecha_vencimiento']))->days;
                        $totalConMora = $pago['monto_cuota'] + $pago['mora_calculada'];
                        ?>
                        <tr class="table-danger">
                            <td>
                                <div>
                                    <strong><?= $pago['nombres'] ?> <?= $pago['apellidos'] ?></strong><br>
                                    <small class="text-muted">
                                        <i class="bi bi-telephone"></i> 
                                        <a href="tel:+503<?= str_replace('-', '', $pago['telefono']) ?>">
                                            <?= $pago['telefono'] ?>
                                        </a>
                                    </small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= $pago['marca'] ?> <?= $pago['modelo'] ?></strong><br>
                                    <small class="text-muted">Crédito: $<?= number_format($pago['monto_credito'], 2) ?></small>
                                </div>
                            </td>
                            <td>
                                <strong># <?= $pago['numero_cuota'] ?></strong>
                            </td>
                            <td>
                                <strong><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    <?= $diasAtraso ?> días
                                </span>
                            </td>
                            <td>
                                $<?= number_format($pago['monto_cuota'], 2) ?>
                            </td>
                            <td>
                                <span class="text-danger">
                                    $<?= number_format($pago['mora_calculada'], 2) ?>
                                </span>
                            </td>
                            <td>
                                <strong class="text-danger">
                                    $<?= number_format($totalConMora, 2) ?>
                                </strong>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('/pagos/registrar/' . $pago['id']) ?>" 
                                       class="btn btn-success" title="Registrar pago">
                                        <i class="bi bi-cash"></i>
                                    </a>
                                    <a href="tel:+503<?= str_replace('-', '', $pago['telefono']) ?>" 
                                       class="btn btn-outline-primary" title="Llamar cliente">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                    <a href="<?= base_url('/pagos/credito/' . $pago['credito_id']) ?>" 
                                       class="btn btn-outline-info" title="Ver plan completo">
                                        <i class="bi bi-calendar"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <div class="alert alert-warning">
                    <strong>Nota:</strong> Los intereses de mora se calculan al 0.05% diario sobre el monto de la cuota vencida.
                    Es importante contactar a los clientes morosos lo antes posible para evitar que la mora aumente.
                </div>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-check-circle display-1 text-success"></i>
                <h4 class="text-success mt-3">¡No hay pagos vencidos!</h4>
                <p class="text-muted">Excelente gestión de cobranza. Todos los pagos están al día.</p>
                <a href="<?= base_url('/pagos') ?>" class="btn btn-primary">
                    <i class="bi bi-cash-coin"></i> Ver Todos los Pagos
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>