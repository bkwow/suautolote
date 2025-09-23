<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Gestión de Clientes</h2>
            <a href="<?= base_url('/admin/clientes/crear') ?>" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Nuevo Cliente
            </a>
        </div>
    </div>
</div>

<!-- Búsqueda -->
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('/admin/clientes', ['method' => 'GET', 'class' => 'row g-3']) ?>
            <div class="col-md-10">
                <label for="buscar" class="form-label">Buscar Cliente</label>
                <input type="text" class="form-control" id="buscar" name="buscar" 
                       value="<?= $termino_busqueda ?? '' ?>" 
                       placeholder="Buscar por nombre, apellido o DUI...">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>

<!-- Lista de clientes -->
<div class="card">
    <div class="card-header">
        <h5>Lista de Clientes (<?= count($clientes) ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($clientes)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>DUI</th>
                            <th>Contacto</th>
                            <th>Información</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?= $cliente['nombres'] ?> <?= $cliente['apellidos'] ?></strong>
                                    <br><small class="text-muted">
                                        <?= ucfirst($cliente['estado_civil']) ?>
                                        <?php if ($cliente['profesion']): ?>
                                            - <?= $cliente['profesion'] ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </td>
                            <td>
                                <code><?= $cliente['dui'] ?></code>
                                <?php if ($cliente['nit']): ?>
                                    <br><small class="text-muted">NIT: <?= $cliente['nit'] ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div>
                                    <i class="bi bi-telephone"></i> <?= $cliente['telefono'] ?>
                                    <?php if ($cliente['email']): ?>
                                        <br><i class="bi bi-envelope"></i> <small><?= $cliente['email'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    Edad: <?= date('Y') - date('Y', strtotime($cliente['fecha_nacimiento'])) ?> años<br>
                                    <?php if ($cliente['ingresos_mensuales']): ?>
                                        Ingresos: $<?= number_format($cliente['ingresos_mensuales'], 2) ?>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('/admin/clientes/ver/' . $cliente['id']) ?>"
                                       class="btn btn-outline-info" title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('/admin/clientes/editar/' . $cliente['id']) ?>"
                                       class="btn btn-outline-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= base_url('/admin/creditos/crear?cliente_id=' . $cliente['id']) ?>"
                                       class="btn btn-outline-success" title="Crear crédito">
                                        <i class="bi bi-credit-card"></i>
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
                <i class="bi bi-people display-1 text-muted"></i>
                <h4 class="text-muted mt-3">No se encontraron clientes</h4>
                <p class="text-muted">
                    <?php if (!empty($termino_busqueda)): ?>
                        Intenta ajustar los términos de búsqueda
                    <?php else: ?>
                        Comienza registrando tu primer cliente
                    <?php endif; ?>
                </p>
                <a href="<?= base_url('/admin/clientes/crear') ?>" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Registrar Cliente
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>