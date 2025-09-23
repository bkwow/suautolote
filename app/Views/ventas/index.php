<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cart-check"></i> Gestión de Ventas</h2>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('/admin/ventas', ['method' => 'GET', 'class' => 'row g-3']) ?>
            <div class="col-md-4">
                <label for="estado" class="form-label">Filtrar por Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" <?= ($estado_filtro ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="completada" <?= ($estado_filtro ?? '') == 'completada' ? 'selected' : '' ?>>Completada</option>
                    <option value="cancelada" <?= ($estado_filtro ?? '') == 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter"></i> Filtrar
                    </button>
                    <a href="<?= base_url('/admin/ventas') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>

<!-- Lista de ventas -->
<div class="card">
    <div class="card-header">
        <h5>Registro de Ventas (<?= count($ventas) ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($ventas)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Factura</th>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $venta): ?>
                        <tr>
                            <td>
                                <strong><?= $venta['numero_factura'] ?></strong>
                            </td>
                            <td>
                                <div>
                                    <strong><?= $venta['nombres'] ?> <?= $venta['apellidos'] ?></strong><br>
                                    <small class="text-muted">DUI: <?= $venta['dui'] ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= $venta['marca'] ?> <?= $venta['modelo'] ?></strong><br>
                                    <small class="text-muted"><?= $venta['anio'] ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>$<?= number_format($venta['total_venta'], 2) ?></strong>
                                    <?php if ($venta['descuento'] > 0): ?>
                                        <br><small class="text-success">
                                            Desc: $<?= number_format($venta['descuento'], 2) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?= date('d/m/Y', strtotime($venta['fecha_venta'])) ?>
                            </td>
                            <td>
                                <?php 
                                $badgeClass = match($venta['estado']) {
                                    'pendiente' => 'bg-warning',
                                    'completada' => 'bg-success',
                                    'cancelada' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($venta['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('/admin/ventas/ver/' . $venta['id']) ?>" 
                                       class="btn btn-outline-info" title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <?php if ($venta['estado'] == 'pendiente'): ?>
                                        <a href="<?= base_url('/admin/ventas/completar/' . $venta['id']) ?>" 
                                           class="btn btn-outline-success" title="Completar venta">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= base_url('/admin/pagos/credito/' . $venta['credito_id']) ?>" 
                                       class="btn btn-outline-primary" title="Ver plan de pagos">
                                        <i class="bi bi-calendar"></i>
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
                <i class="bi bi-cart-check display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No se encontraron ventas</h4>
                <p class="text-muted">Las ventas aparecerán cuando se aprueben y desembolsen los créditos</p>
                <a href="<?= base_url('/admin/creditos') ?>" class="btn btn-primary">
                    <i class="bi bi-credit-card"></i> Ir a Créditos
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>