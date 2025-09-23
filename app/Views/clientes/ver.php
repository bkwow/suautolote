<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person"></i> Perfil del Cliente</h2>
            <div>
                <a href="<?= base_url('/admin/clientes') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <a href="<?= base_url('/admin/clientes/editar/' . $cliente['id']) ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Editar
                </a>
                <a href="<?= base_url('/admin/creditos/crear?cliente_id=' . $cliente['id']) ?>" class="btn btn-success">
                    <i class="bi bi-credit-card"></i> Crear Crédito
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><?= $cliente['nombres'] ?> <?= $cliente['apellidos'] ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Información Personal</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Nombres:</strong></td>
                                <td><?= $cliente['nombres'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Apellidos:</strong></td>
                                <td><?= $cliente['apellidos'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>DUI:</strong></td>
                                <td><code><?= $cliente['dui'] ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>NIT:</strong></td>
                                <td><?= $cliente['nit'] ?: 'No registrado' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Fecha de Nacimiento:</strong></td>
                                <td><?= date('d/m/Y', strtotime($cliente['fecha_nacimiento'])) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Edad:</strong></td>
                                <td><?= $edad ?> años</td>
                            </tr>
                            <tr>
                                <td><strong>Estado Civil:</strong></td>
                                <td><?= ucfirst($cliente['estado_civil']) ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Información de Contacto</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Teléfono:</strong></td>
                                <td>
                                    <i class="bi bi-telephone"></i> <?= $cliente['telefono'] ?>
                                    <a href="tel:+503<?= str_replace('-', '', $cliente['telefono']) ?>" class="btn btn-sm btn-outline-primary ms-2">
                                        <i class="bi bi-telephone"></i> Llamar
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>
                                    <?php if ($cliente['email']): ?>
                                        <i class="bi bi-envelope"></i> <?= $cliente['email'] ?>
                                        <a href="mailto:<?= $cliente['email'] ?>" class="btn btn-sm btn-outline-primary ms-2">
                                            <i class="bi bi-envelope"></i> Enviar
                                        </a>
                                    <?php else: ?>
                                        No registrado
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Dirección:</strong></td>
                                <td><?= nl2br($cliente['direccion']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Información Laboral</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Profesión:</strong></td>
                                <td><?= $cliente['profesion'] ?: 'No especificada' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Empresa:</strong></td>
                                <td><?= $cliente['empresa_trabajo'] ?: 'No especificada' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Ingresos Mensuales:</strong></td>
                                <td>
                                    <?php if ($cliente['ingresos_mensuales']): ?>
                                        <strong class="text-success">$<?= number_format($cliente['ingresos_mensuales'], 2) ?></strong>
                                    <?php else: ?>
                                        No especificados
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Capacidad Crediticia Estimada</h6>
                        <?php 
                        $capacidadCredito = $cliente['ingresos_mensuales'] ? $cliente['ingresos_mensuales'] * 0.30 : 0;
                        $montoMaximo = $capacidadCredito * 60; // 5 años aprox
                        ?>
                        <div class="alert alert-info">
                            <?php if ($capacidadCredito > 0): ?>
                                <strong>Cuota máxima sugerida:</strong> $<?= number_format($capacidadCredito, 2) ?><br>
                                <strong>Monto máximo estimado:</strong> $<?= number_format($montoMaximo, 2) ?><br>
                                <small class="text-muted">*Basado en 30% de ingresos y 60 meses de plazo</small>
                            <?php else: ?>
                                <strong>Capacidad no determinada</strong><br>
                                <small>Requiere información de ingresos</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($cliente['referencias_personales'] || $cliente['referencias_familiares']): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h5>Referencias</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if ($cliente['referencias_personales']): ?>
                    <div class="col-md-6">
                        <h6>Referencias Personales</h6>
                        <div class="alert alert-light">
                            <?= nl2br($cliente['referencias_personales']) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($cliente['referencias_familiares']): ?>
                    <div class="col-md-6">
                        <h6>Referencias Familiares</h6>
                        <div class="alert alert-light">
                            <?= nl2br($cliente['referencias_familiares']) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Estado del Cliente</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <span class="badge <?= $cliente['activo'] ? 'bg-success' : 'bg-danger' ?> fs-6 p-2">
                        <?= $cliente['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                    <p class="text-muted mt-2">
                        <?= $cliente['activo'] ? 'Cliente habilitado para créditos' : 'Cliente deshabilitado' ?>
                    </p>
                </div>

                <hr>

                <h6>Acciones Disponibles</h6>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('/admin/creditos/crear?cliente_id=' . $cliente['id']) ?>" class="btn btn-success">
                        <i class="bi bi-credit-card"></i> Solicitar Crédito
                    </a>

                    <button class="btn btn-outline-info" onclick="imprimirPerfil()">
                        <i class="bi bi-printer"></i> Imprimir Perfil
                    </button>

                    <!-- Historial de créditos si los hay -->
                    <a href="<?= base_url('/admin/creditos?cliente_id=' . $cliente['id']) ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history"></i> Ver Historial
                    </a>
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
                        <td><strong>ID Cliente:</strong></td>
                        <td><?= $cliente['id'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Registrado:</strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($cliente['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Actualizado:</strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($cliente['updated_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="imprimible" style="display:none;">
    <div class="text-center mb-4">
        <h3>AutoCrédito SV</h3>
        <h4>Perfil del Cliente</h4>
    </div>

    <div class="row">
        <div class="col-6">
            <h5><?= $cliente['nombres'] ?> <?= $cliente['apellidos'] ?></h5>
            <p><strong>DUI:</strong> <?= $cliente['dui'] ?></p>
            <p><strong>Teléfono:</strong> <?= $cliente['telefono'] ?></p>
            <p><strong>Email:</strong> <?= $cliente['email'] ?: 'No registrado' ?></p>
            <p><strong>Edad:</strong> <?= $edad ?> años</p>
            <p><strong>Estado Civil:</strong> <?= ucfirst($cliente['estado_civil']) ?></p>
        </div>
        <div class="col-6">
            <p><strong>Profesión:</strong> <?= $cliente['profesion'] ?: 'No especificada' ?></p>
            <p><strong>Empresa:</strong> <?= $cliente['empresa_trabajo'] ?: 'No especificada' ?></p>
            <p><strong>Ingresos:</strong> $<?= $cliente['ingresos_mensuales'] ? number_format($cliente['ingresos_mensuales'], 2) : '0.00' ?></p>
            <p><strong>Dirección:</strong> <?= $cliente['direccion'] ?></p>
        </div>
    </div>

    <div class="mt-4">
        <p><small>Fecha de impresión: <?= date('d/m/Y H:i') ?></small></p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function imprimirPerfil() {
    const contenido = document.getElementById('imprimible').innerHTML;
    const ventana = window.open('', '', 'height=600,width=800');

    ventana.document.write('<html><head><title>Perfil del Cliente</title>');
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