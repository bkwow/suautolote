<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-car-front"></i> Gestión de Vehículos</h2>
            <a href="<?= base_url('/admin/vehiculos/crear') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Vehículo
            </a>
        </div>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('/admin/vehiculos', ['method' => 'GET', 'class' => 'row g-3']) ?>
            <div class="col-md-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca" 
                       value="<?= $filtros['marca'] ?? '' ?>" placeholder="Buscar por marca">
            </div>
            <div class="col-md-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo" 
                       value="<?= $filtros['modelo'] ?? '' ?>" placeholder="Buscar por modelo">
            </div>
            <div class="col-md-2">
                <label for="anio" class="form-label">Año</label>
                <input type="number" class="form-control" id="anio" name="anio" 
                       value="<?= $filtros['anio'] ?? '' ?>" min="1990" max="2030">
            </div>
            <div class="col-md-2">
                <label for="precio_min" class="form-label">Precio Mín.</label>
                <input type="number" class="form-control" id="precio_min" name="precio_min" 
                       value="<?= $filtros['precio_min'] ?? '' ?>" step="100">
            </div>
            <div class="col-md-2">
                <label for="precio_max" class="form-label">Precio Máx.</label>
                <input type="number" class="form-control" id="precio_max" name="precio_max" 
                       value="<?= $filtros['precio_max'] ?? '' ?>" step="100">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="<?= base_url('/admin/vehiculos') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
            </div>
        <?= form_close() ?>
    </div>
</div>

<!-- Lista de vehículos -->
<div class="card">
    <div class="card-header">
        <h5>Lista de Vehículos (<?= count($vehiculos) ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($vehiculos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vehículo</th>
                            <th>Año</th>
                            <th>VIN</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehiculos as $vehiculo): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?= $vehiculo['marca'] ?> <?= $vehiculo['modelo'] ?></strong><br>
                                    <small class="text-muted">Color: <?= $vehiculo['color'] ?></small>
                                    <?php if ($vehiculo['kilometraje']): ?>
                                        <br><small class="text-muted"><?= number_format($vehiculo['kilometraje']) ?> km</small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= $vehiculo['anio'] ?></td>
                            <td>
                                <small class="font-monospace"><?= $vehiculo['vin'] ?></small>
                                <?php if ($vehiculo['placa']): ?>
                                    <br><small class="text-muted">Placa: <?= $vehiculo['placa'] ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong>$<?= number_format($vehiculo['precio'], 2) ?></strong>
                            </td>
                            <td>
                                <?php 
                                $badgeClass = match($vehiculo['estado']) {
                                    'disponible' => 'bg-success',
                                    'reservado' => 'bg-warning',
                                    'vendido' => 'bg-secondary',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($vehiculo['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('/admin/vehiculos/ver/' . $vehiculo['id']) ?>" 
                                       class="btn btn-outline-info" title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('/admin/vehiculos/editar/' . $vehiculo['id']) ?>" 
                                       class="btn btn-outline-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($vehiculo['estado'] == 'disponible'): ?>
                                    <a href="<?= base_url('/admin/vehiculos/eliminar/' . $vehiculo['id']) ?>" 
                                       class="btn btn-outline-danger delete-confirm" title="Eliminar">
                                        <i class="bi bi-trash"></i>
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
                <i class="bi bi-car-front display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No se encontraron vehículos</h4>
                <p class="text-muted">
                    <?php if (!empty($filtros)): ?>
                        Intenta ajustar los filtros de búsqueda
                    <?php else: ?>
                        Comienza registrando tu primer vehículo
                    <?php endif; ?>
                </p>
                <a href="<?= base_url('/admin/vehiculos/crear') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Registrar Vehículo
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>