<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-calendar"></i> Plan de Pagos</h2>
            <div>
                <a href="<?= base_url('/pagos') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <button class="btn btn-outline-info" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Información del crédito -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información del Crédito</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Cliente:</strong> <?= $credito['nombres'] ?> <?= $credito['apellidos'] ?></p>
                        <p><strong>DUI:</strong> <?= $credito['dui'] ?></p>
                        <p><strong>Vehículo:</strong> <?= $credito['marca'] ?> <?= $credito['modelo'] ?> <?= $credito['anio'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Monto del crédito:</strong> $<?= number_format($credito['monto_credito'], 2) ?></p>
                        <p><strong>Plazo:</strong> <?= $credito['plazo_meses'] ?> meses</p>
                        <p><strong>Cuota mensual:</strong> $<?= number_format($credito['cuota_mensual'], 2) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Resumen de Pagos</h6>
            </div>
            <div class="card-body">
                <?php 
                $pagosPagados = count(array_filter($pagos, fn($p) => $p['estado'] == 'pagado'));
                $pagosPendientes = count(array_filter($pagos, fn($p) => in_array($p['estado'], ['pendiente', 'vencido'])));
                $totalPagado = array_sum(array_map(fn($p) => $p['estado'] == 'pagado' ? $p['monto_pagado'] : 0, $pagos));
                ?>
                <p><strong>Pagados:</strong> <?= $pagosPagados ?>/<?= count($pagos) ?></p>
                <p><strong>Pendientes:</strong> <?= $pagosPendientes ?></p>
                <p><strong>Total pagado:</strong> $<?= number_format($totalPagado, 2) ?></p>

                <div class="progress">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: <?= count($pagos) > 0 ? ($pagosPagados / count($pagos)) * 100 : 0 ?>%">
                        <?= count($pagos) > 0 ? round(($pagosPagados / count($pagos)) * 100) : 0 ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Plan de pagos -->
<div class="card">
    <div class="card-header">
        <h5>Cronograma de Pagos</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($pagos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cuota #</th>
                            <th>Fecha Vencimiento</th>
                            <th>Monto Cuota</th>
                            <th>Mora</th>
                            <th>Estado</th>
                            <th>Fecha Pago</th>
                            <th>Monto Pagado</th>
                            <th>Método</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos as $pago): ?>
                        <tr class="<?= $pago['estado'] == 'vencido' ? 'table-danger' : ($pago['estado'] == 'pagado' ? 'table-success' : '') ?>">
                            <td><strong><?= $pago['numero_cuota'] ?></strong></td>
                            <td><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?></td>
                            <td>$<?= number_format($pago['monto_cuota'], 2) ?></td>
                            <td>
                                <?php if ($pago['interes_mora'] > 0): ?>
                                    <span class="text-danger">$<?= number_format($pago['interes_mora'], 2) ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                $badgeClass = match($pago['estado']) {
                                    'pendiente' => 'bg-warning',
                                    'pagado' => 'bg-success',
                                    'vencido' => 'bg-danger',
                                    'parcial' => 'bg-info',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($pago['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $pago['fecha_pago'] ? date('d/m/Y', strtotime($pago['fecha_pago'])) : '-' ?>
                            </td>
                            <td>
                                <?= $pago['monto_pagado'] ? '$' . number_format($pago['monto_pagado'], 2) : '-' ?>
                            </td>
                            <td>
                                <?= $pago['metodo_pago'] ? ucfirst($pago['metodo_pago']) : '-' ?>
                            </td>
                            <td>
                                <?php if ($pago['estado'] != 'pagado'): ?>
                                    <a href="<?= base_url('/pagos/registrar/' . $pago['id']) ?>" 
                                       class="btn btn-sm btn-success" title="Registrar pago">
                                        <i class="bi bi-cash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-success">
                                        <i class="bi bi-check-circle"></i>
                                    </span>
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
                <p class="text-muted">El plan de pagos se genera automáticamente al completar la venta.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>