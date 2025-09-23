<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-credit-card"></i> Detalles del Crédito</h2>
            <div>
                <a href="<?= base_url('/admin/creditos') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>

                <?php if ($credito['estado'] == 'pendiente' && in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAprobar">
                        <i class="bi bi-check-circle"></i> Aprobar
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalRechazar">
                        <i class="bi bi-x-circle"></i> Rechazar
                    </button>
                <?php endif; ?>

                <?php if ($credito['estado'] == 'aprobado' && in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                    <a href="<?= base_url('/admin/ventas/crear/' . $credito['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-cart-plus"></i> Generar Venta
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Información del Crédito #<?= $credito['id'] ?></h5>
                <?php 
                $badgeClass = match($credito['estado']) {
                    'pendiente' => 'bg-warning',
                    'aprobado' => 'bg-success',
                    'rechazado' => 'bg-danger',
                    'desembolsado' => 'bg-info',
                    'finalizado' => 'bg-secondary',
                    default => 'bg-secondary'
                };
                ?>
                <span class="badge <?= $badgeClass ?> fs-6">
                    <?= ucfirst($credito['estado']) ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Cliente</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Nombre:</strong></td>
                                <td><?= $credito['nombres'] ?> <?= $credito['apellidos'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>DUI:</strong></td>
                                <td><code><?= $credito['dui'] ?></code></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Vehículo</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Vehículo:</strong></td>
                                <td><?= $credito['marca'] ?> <?= $credito['modelo'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Año:</strong></td>
                                <td><?= $credito['anio'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Precio:</strong></td>
                                <td><strong>$<?= number_format($credito['precio'], 2) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Detalles Financieros</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Prima:</strong></td>
                                <td>$<?= number_format($credito['monto_prima'], 2) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Monto a financiar:</strong></td>
                                <td><strong>$<?= number_format($credito['monto_credito'], 2) ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Tasa de interés:</strong></td>
                                <td><?= $credito['tasa_interes'] ?>% anual</td>
                            </tr>
                            <tr>
                                <td><strong>Plazo:</strong></td>
                                <td><?= $credito['plazo_meses'] ?> meses</td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>Cuota mensual:</strong></td>
                                <td><strong>$<?= number_format($credito['cuota_mensual'], 2) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Resumen del Crédito</h6>
                        <?php 
                        $totalPagos = $credito['cuota_mensual'] * $credito['plazo_meses'];
                        $totalIntereses = $totalPagos - $credito['monto_credito'];
                        ?>
                        <div class="alert alert-info">
                            <p><strong>Total a pagar:</strong> $<?= number_format($totalPagos, 2) ?></p>
                            <p><strong>Total intereses:</strong> $<?= number_format($totalIntereses, 2) ?></p>
                            <p class="mb-0"><strong>Ahorro con prima:</strong> $<?= number_format($credito['monto_prima'], 2) ?></p>
                        </div>
                    </div>
                </div>

                <?php if ($credito['observaciones']): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Observaciones</h6>
                        <div class="alert alert-light">
                            <?= nl2br($credito['observaciones']) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Historial de pagos si existe -->
        <?php if (!empty($pagos)): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h5>Plan de Pagos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fecha Venc.</th>
                                <th>Monto</th>
                                <th>Estado</th>
                                <th>Fecha Pago</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagos as $pago): ?>
                            <tr>
                                <td><?= $pago['numero_cuota'] ?></td>
                                <td><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?></td>
                                <td>$<?= number_format($pago['monto_cuota'], 2) ?></td>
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
                                    <?php if ($pago['estado'] != 'pagado'): ?>
                                        <a href="<?= base_url('/admin/pagos/registrar/' . $pago['id']) ?>" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-cash"></i> Pagar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información del Proceso</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Fecha solicitud:</strong></td>
                        <td><?= date('d/m/Y', strtotime($credito['fecha_solicitud'])) ?></td>
                    </tr>
                    <?php if ($credito['fecha_aprobacion']): ?>
                    <tr>
                        <td><strong>Fecha aprobación:</strong></td>
                        <td><?= date('d/m/Y', strtotime($credito['fecha_aprobacion'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($credito['fecha_desembolso']): ?>
                    <tr>
                        <td><strong>Fecha desembolso:</strong></td>
                        <td><?= date('d/m/Y', strtotime($credito['fecha_desembolso'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Gestor:</strong></td>
                        <td><?= $credito['vendedor'] ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Acciones</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-info" onclick="imprimirCredito()">
                        <i class="bi bi-printer"></i> Imprimir Detalles
                    </button>

                    <?php if (!empty($pagos)): ?>
                    <a href="<?= base_url('/admin/pagos/credito/' . $credito['id']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-calendar"></i> Ver Plan de Pagos
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Aprobar -->
<div class="modal fade" id="modalAprobar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aprobar Crédito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea <strong>APROBAR</strong> este crédito?</p>
                <p class="text-muted">Esta acción cambiará el estado del crédito y permitirá generar la venta correspondiente.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="<?= base_url('/admin/creditos/aprobar/' . $credito['id']) ?>" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Confirmar Aprobación
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rechazar -->
<div class="modal fade" id="modalRechazar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <?= form_open('/creditos/rechazar/' . $credito['id']) ?>
            <div class="modal-header">
                <h5 class="modal-title">Rechazar Crédito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea <strong>RECHAZAR</strong> este crédito?</p>
                <div class="mb-3">
                    <label for="observaciones_rechazo" class="form-label">Motivo del rechazo *</label>
                    <textarea class="form-control" name="observaciones" id="observaciones_rechazo" 
                              rows="3" required placeholder="Especifique el motivo del rechazo..."></textarea>
                </div>
                <p class="text-muted">Esta acción liberará el vehículo y notificará al cliente.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-x-circle"></i> Confirmar Rechazo
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function imprimirCredito() {
    window.print();
}
</script>
<?= $this->endSection() ?>