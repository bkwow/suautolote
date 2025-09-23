<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cash-coin"></i> Gestión de Pagos</h2>
            <div>
                <a href="<?= base_url('/admin/pagos/vencidos') ?>" class="btn btn-danger">
                    <i class="bi bi-exclamation-triangle"></i> Pagos Vencidos
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('/admin/pagos', ['method' => 'GET', 'class' => 'row g-3']) ?>
            <div class="col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" <?= ($filtros['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="pagado" <?= ($filtros['estado'] ?? '') == 'pagado' ? 'selected' : '' ?>>Pagado</option>
                    <option value="vencido" <?= ($filtros['estado'] ?? '') == 'vencido' ? 'selected' : '' ?>>Vencido</option>
                    <option value="parcial" <?= ($filtros['estado'] ?? '') == 'parcial' ? 'selected' : '' ?>>Parcial</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="mes" class="form-label">Mes</label>
                <select class="form-select" id="mes" name="mes">
                    <option value="">Todos</option>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= ($filtros['mes'] ?? '') == $i ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="anio" class="form-label">Año</label>
                <select class="form-select" id="anio" name="anio">
                    <option value="">Todos</option>
                    <?php for ($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                        <option value="<?= $i ?>" <?= ($filtros['anio'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter"></i> Filtrar
                    </button>
                    <a href="<?= base_url('/admin/pagos') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>

<!-- Lista de pagos -->
<div class="card">
    <div class="card-header">
        <h5>Lista de Pagos (<?= count($pagos) ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($pagos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Cuota #</th>
                            <th>Monto</th>
                            <th>Vencimiento</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos as $pago): ?>
                        <tr class="<?= $pago['estado'] == 'vencido' ? 'table-danger' : '' ?>">
                            <td>
                                <div>
                                    <strong><?= $pago['nombres'] ?> <?= $pago['apellidos'] ?></strong><br>
                                    <small class="text-muted">
                                        <i class="bi bi-telephone"></i> <?= $pago['telefono'] ?>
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
                                <div>
                                    <strong>$<?= number_format($pago['monto_cuota'], 2) ?></strong>
                                    <?php if ($pago['interes_mora'] > 0): ?>
                                        <br><small class="text-danger">
                                            +$<?= number_format($pago['interes_mora'], 2) ?> mora
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?>
                                <?php if ($pago['estado'] == 'vencido'): ?>
                                    <br><small class="text-danger">
                                        <?php 
                                        $dias = (new DateTime())->diff(new DateTime($pago['fecha_vencimiento']))->days;
                                        echo $dias . ' días vencido';
                                        ?>
                                    </small>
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
                                <?php if ($pago['fecha_pago']): ?>
                                    <br><small class="text-muted">
                                        <?= date('d/m/Y', strtotime($pago['fecha_pago'])) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <?php if ($pago['estado'] != 'pagado'): ?>
                                        <a href="<?= base_url('/admin/pagos/registrar/' . $pago['id']) ?>"
                                           class="btn btn-outline-success" title="Registrar pago">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= base_url('/admin/pagos/credito/' . $pago['credito_id']) ?>"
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
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-cash-coin display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No se encontraron pagos</h4>
                <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>