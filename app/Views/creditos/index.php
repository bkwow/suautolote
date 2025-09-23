<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-credit-card"></i> Gestión de Créditos</h2>
            <a href="<?= base_url('/admin/creditos/crear') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Solicitud
            </a>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('/admin/creditos', ['method' => 'GET', 'class' => 'row g-3']) ?>
            <div class="col-md-4">
                <label for="estado" class="form-label">Filtrar por Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" <?= ($estado_filtro ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="aprobado" <?= ($estado_filtro ?? '') == 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                    <option value="rechazado" <?= ($estado_filtro ?? '') == 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                    <option value="desembolsado" <?= ($estado_filtro ?? '') == 'desembolsado' ? 'selected' : '' ?>>Desembolsado</option>
                    <option value="finalizado" <?= ($estado_filtro ?? '') == 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter"></i> Filtrar
                    </button>
                    <a href="<?= base_url('/admin/creditos') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>

<!-- Lista de créditos -->
<div class="card">
    <div class="card-header">
        <h5>Solicitudes de Crédito (<?= count($creditos) ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($creditos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Monto</th>
                            <th>Plazo</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($creditos as $credito): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?= $credito['nombres'] ?> <?= $credito['apellidos'] ?></strong><br>
                                    <small class="text-muted">DUI: <?= $credito['dui'] ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= $credito['marca'] ?> <?= $credito['modelo'] ?></strong><br>
                                    <small class="text-muted"><?= $credito['anio'] ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>$<?= number_format($credito['monto_credito'], 2) ?></strong><br>
                                    <small class="text-muted">Prima: $<?= number_format($credito['monto_prima'], 2) ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?= $credito['plazo_meses'] ?> meses</strong><br>
                                    <small class="text-muted">$<?= number_format($credito['cuota_mensual'], 2) ?>/mes</small>
                                </div>
                            </td>
                            <td><?= date('d/m/Y', strtotime($credito['fecha_solicitud'])) ?></td>
                            <td>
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
                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($credito['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('/admin/creditos/ver/' . $credito['id']) ?>" 
                                       class="btn btn-outline-info" title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <?php if ($credito['estado'] == 'pendiente' && in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                                        <a href="<?= base_url('/admin/creditos/aprobar/' . $credito['id']) ?>" 
                                           class="btn btn-outline-success" title="Aprobar">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($credito['estado'] == 'aprobado' && in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                                        <a href="<?= base_url('/admin/ventas/crear/' . $credito['id']) ?>" 
                                           class="btn btn-outline-primary" title="Generar venta">
                                            <i class="bi bi-cart-plus"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-credit-card display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No se encontraron créditos</h4>
                <p class="text-muted">
                    <?php if (!empty($estado_filtro)): ?>
                        No hay créditos con estado "<?= $estado_filtro ?>"
                    <?php else: ?>
                        Comienza creando la primera solicitud de crédito
                    <?php endif; ?>
                </p>
                <a href="<?= base_url('/admin/creditos/crear') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nueva Solicitud
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Estadísticas rápidas -->
<?php if (!empty($creditos)): ?>
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h4><?= count(array_filter($creditos, fn($c) => $c['estado'] == 'pendiente')) ?></h4>
                <small>Pendientes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h4><?= count(array_filter($creditos, fn($c) => $c['estado'] == 'aprobado')) ?></h4>
                <small>Aprobados</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h4><?= count(array_filter($creditos, fn($c) => $c['estado'] == 'desembolsado')) ?></h4>
                <small>Desembolsados</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h4>$<?= number_format(array_sum(array_column($creditos, 'monto_credito')), 0) ?></h4>
                <small>Total en Créditos</small>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>