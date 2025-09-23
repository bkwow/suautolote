<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-receipt"></i> Detalles de la Venta</h2>
            <div>
                <a href="<?= base_url('/admin/ventas') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <button class="btn btn-outline-info" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Factura #<?= $venta['numero_factura'] ?></h5>
                <?php 
                $badgeClass = match($venta['estado']) {
                    'pendiente' => 'bg-warning',
                    'completada' => 'bg-success',
                    'cancelada' => 'bg-danger',
                    default => 'bg-secondary'
                };
                ?>
                <span class="badge <?= $badgeClass ?> fs-6">
                    <?= ucfirst($venta['estado']) ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Cliente</h6>
                        <p><strong><?= $venta['nombres'] ?> <?= $venta['apellidos'] ?></strong></p>
                        <p>DUI: <?= $venta['dui'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Vehículo</h6>
                        <p><strong><?= $venta['marca'] ?> <?= $venta['modelo'] ?> <?= $venta['anio'] ?></strong></p>
                        <p>VIN: <code><?= $venta['vin'] ?></code></p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Detalles Financieros</h6>
                        <table class="table table-sm">
                            <tr>
                                <td>Precio de venta:</td>
                                <td>$<?= number_format($venta['precio_venta'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Descuento:</td>
                                <td>$<?= number_format($venta['descuento'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Impuestos (IVA 13%):</td>
                                <td>$<?= number_format($venta['impuestos'], 2) ?></td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>Total:</strong></td>
                                <td><strong>$<?= number_format($venta['total_venta'], 2) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Información de Fechas</h6>
                        <table class="table table-sm">
                            <tr>
                                <td>Fecha de venta:</td>
                                <td><?= date('d/m/Y', strtotime($venta['fecha_venta'])) ?></td>
                            </tr>
                            <?php if ($venta['fecha_entrega']): ?>
                            <tr>
                                <td>Fecha de entrega:</td>
                                <td><?= date('d/m/Y', strtotime($venta['fecha_entrega'])) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Registrado:</td>
                                <td><?= date('d/m/Y H:i', strtotime($venta['created_at'])) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($venta['observaciones']): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Observaciones</h6>
                        <div class="alert alert-light">
                            <?= nl2br($venta['observaciones']) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Plan de pagos -->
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
                <h6>Acciones</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($venta['estado'] == 'pendiente'): ?>
                        <a href="<?= base_url('/admin/ventas/completar/' . $venta['id']) ?>" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Completar Venta
                        </a>
                    <?php endif; ?>

                    <a href="<?= base_url('/admin/pagos/credito/' . $venta['credito_id']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-calendar"></i> Ver Plan de Pagos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>