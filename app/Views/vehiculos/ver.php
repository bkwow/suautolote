<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-car-front"></i> Detalles del Vehículo</h2>
            <div>
                <a href="<?= base_url('/admin/vehiculos') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <?php if (in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                <a href="<?= base_url('/admin/vehiculos/editar/' . $vehiculo['id']) ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Editar
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><?= $vehiculo['marca'] ?> <?= $vehiculo['modelo'] ?> <?= $vehiculo['anio'] ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Información General</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Marca:</strong></td>
                                <td><?= $vehiculo['marca'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Modelo:</strong></td>
                                <td><?= $vehiculo['modelo'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Año:</strong></td>
                                <td><?= $vehiculo['anio'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Color:</strong></td>
                                <td><?= $vehiculo['color'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Precio:</strong></td>
                                <td><strong class="text-success">$<?= number_format($vehiculo['precio'], 2) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Especificaciones Técnicas</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>VIN:</strong></td>
                                <td><code><?= $vehiculo['vin'] ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>Placa:</strong></td>
                                <td><?= $vehiculo['placa'] ?: 'No asignada' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Kilometraje:</strong></td>
                                <td><?= $vehiculo['kilometraje'] ? number_format($vehiculo['kilometraje']) . ' km' : 'No especificado' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Combustible:</strong></td>
                                <td><?= ucfirst($vehiculo['combustible']) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Transmisión:</strong></td>
                                <td><?= $vehiculo['transmision'] == 'automatica' ? 'Automática' : 'Manual' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($vehiculo['observaciones']): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Observaciones</h6>
                        <div class="alert alert-info">
                            <?= nl2br($vehiculo['observaciones']) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Estado del Vehículo</h6>
            </div>
            <div class="card-body">
                <?php 
                $badgeClass = match($vehiculo['estado']) {
                    'disponible' => 'bg-success',
                    'reservado' => 'bg-warning',
                    'vendido' => 'bg-secondary',
                    default => 'bg-secondary'
                };

                $estadoTexto = match($vehiculo['estado']) {
                    'disponible' => 'Disponible para venta',
                    'reservado' => 'Reservado (crédito en proceso)',
                    'vendido' => 'Vendido',
                    default => 'Estado no definido'
                };
                ?>
                <div class="text-center">
                    <span class="badge <?= $badgeClass ?> fs-6 p-2">
                        <?= ucfirst($vehiculo['estado']) ?>
                    </span>
                    <p class="text-muted mt-2"><?= $estadoTexto ?></p>
                </div>

                <hr>

                <h6>Acciones Disponibles</h6>
                <div class="d-grid gap-2">
                    <?php if ($vehiculo['estado'] == 'disponible' && in_array(session()->get('rol'), ['admin', 'vendedor'])): ?>
                        <a href="<?= base_url('/admin/creditos/crear?vehiculo_id=' . $vehiculo['id']) ?>" class="btn btn-primary">
                            <i class="bi bi-credit-card"></i> Crear Crédito
                        </a>
                    <?php endif; ?>

                    <button class="btn btn-outline-info" onclick="imprimirDetalles()">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>

                    <?php if ($vehiculo['estado'] == 'disponible' && session()->get('rol') == 'admin'): ?>
                        <a href="<?= base_url('/admin/vehiculos/eliminar/' . $vehiculo['id']) ?>" 
                           class="btn btn-outline-danger delete-confirm">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Información del Sistema</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Registrado:</strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($vehiculo['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Actualizado:</strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($vehiculo['updated_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="imprimible" style="display:none;">
    <div class="text-center mb-4">
        <h3>AutoCrédito SV</h3>
        <h4>Ficha del Vehículo</h4>
    </div>

    <div class="row">
        <div class="col-6">
            <p><strong>Marca:</strong> <?= $vehiculo['marca'] ?></p>
            <p><strong>Modelo:</strong> <?= $vehiculo['modelo'] ?></p>
            <p><strong>Año:</strong> <?= $vehiculo['anio'] ?></p>
            <p><strong>Color:</strong> <?= $vehiculo['color'] ?></p>
            <p><strong>Precio:</strong> $<?= number_format($vehiculo['precio'], 2) ?></p>
        </div>
        <div class="col-6">
            <p><strong>VIN:</strong> <?= $vehiculo['vin'] ?></p>
            <p><strong>Placa:</strong> <?= $vehiculo['placa'] ?: 'No asignada' ?></p>
            <p><strong>Kilometraje:</strong> <?= $vehiculo['kilometraje'] ? number_format($vehiculo['kilometraje']) . ' km' : 'No especificado' ?></p>
            <p><strong>Combustible:</strong> <?= ucfirst($vehiculo['combustible']) ?></p>
            <p><strong>Transmisión:</strong> <?= $vehiculo['transmision'] == 'automatica' ? 'Automática' : 'Manual' ?></p>
        </div>
    </div>

    <?php if ($vehiculo['observaciones']): ?>
    <div class="mt-3">
        <p><strong>Observaciones:</strong></p>
        <p><?= nl2br($vehiculo['observaciones']) ?></p>
    </div>
    <?php endif; ?>

    <div class="mt-4">
        <p><small>Fecha de impresión: <?= date('d/m/Y H:i') ?></small></p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function imprimirDetalles() {
    const contenido = document.getElementById('imprimible').innerHTML;
    const ventana = window.open('', '', 'height=600,width=800');

    ventana.document.write('<html><head><title>Ficha del Vehículo</title>');
    ventana.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">');
    ventana.document.write('<style>body { padding: 20px; } @media print { .no-print { display: none; } }</style>');
    ventana.document.write('</head><body>');
    ventana.document.write(contenido);
    ventana.document.write('</body></html>');

    ventana.document.close();
    ventana.focus();
    ventana.print();
    ventana.close();
}
</script>
<?= $this->endSection() ?>