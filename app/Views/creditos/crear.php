<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-credit-card"></i> Nueva Solicitud de Crédito</h2>
            <a href="<?= base_url('/admin/creditos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información del Crédito</h5>
            </div>
            <div class="card-body">
                <?= form_open('/creditos/crear', ['id' => 'formCredito']) ?>

                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <!-- Selección de Cliente -->
                <div class="mb-3">
                    <label for="cliente_id" class="form-label">Cliente *</label>
                    <select class="form-select" id="cliente_id" name="cliente_id" required>
                        <option value="">Seleccionar cliente...</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?= $cliente['id'] ?>" 
                                    data-ingresos="<?= $cliente['ingresos_mensuales'] ?>"
                                    <?= old('cliente_id') == $cliente['id'] ? 'selected' : '' ?>>
                                <?= $cliente['nombres'] ?> <?= $cliente['apellidos'] ?> - <?= $cliente['dui'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Selección de Vehículo -->
                <div class="mb-3">
                    <label for="vehiculo_id" class="form-label">Vehículo *</label>
                    <select class="form-select" id="vehiculo_id" name="vehiculo_id" required>
                        <option value="">Seleccionar vehículo...</option>
                        <?php foreach ($vehiculos as $vehiculo): ?>
                            <option value="<?= $vehiculo['id'] ?>" 
                                    data-precio="<?= $vehiculo['precio'] ?>"
                                    <?= old('vehiculo_id') == $vehiculo['id'] ? 'selected' : '' ?>>
                                <?= $vehiculo['marca'] ?> <?= $vehiculo['modelo'] ?> <?= $vehiculo['anio'] ?> - $<?= number_format($vehiculo['precio'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="precio_vehiculo" class="form-label">Precio del Vehículo *</label>
                            <input type="number" class="form-control" id="precio_vehiculo" name="precio_vehiculo" 
                                   step="0.01" min="0" value="<?= old('precio_vehiculo') ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="monto_prima" class="form-label">Prima (USD) *</label>
                            <input type="number" class="form-control" id="monto_prima" name="monto_prima" 
                                   step="0.01" min="0" value="<?= old('monto_prima') ?>" required>
                            <div class="form-text">Monto inicial que pagará el cliente</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="monto_credito" class="form-label">Monto a Financiar</label>
                    <input type="number" class="form-control" id="monto_credito" name="monto_credito" 
                           step="0.01" value="<?= old('monto_credito') ?>" readonly>
                    <div class="form-text">Se calcula automáticamente: Precio - Prima</div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="plazo_meses" class="form-label">Plazo (meses) *</label>
                            <select class="form-select" id="plazo_meses" name="plazo_meses" required>
                                <option value="">Seleccionar plazo...</option>
                                <option value="12" <?= old('plazo_meses') == '12' ? 'selected' : '' ?>>12 meses (1 año)</option>
                                <option value="24" <?= old('plazo_meses') == '24' ? 'selected' : '' ?>>24 meses (2 años)</option>
                                <option value="36" <?= old('plazo_meses') == '36' ? 'selected' : '' ?>>36 meses (3 años)</option>
                                <option value="48" <?= old('plazo_meses') == '48' ? 'selected' : '' ?>>48 meses (4 años)</option>
                                <option value="60" <?= old('plazo_meses') == '60' ? 'selected' : '' ?>>60 meses (5 años)</option>
                                <option value="72" <?= old('plazo_meses') == '72' ? 'selected' : '' ?>>72 meses (6 años)</option>
                                <option value="84" <?= old('plazo_meses') == '84' ? 'selected' : '' ?>>84 meses (7 años)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tasa_interes" class="form-label">Tasa de Interés Anual (%) *</label>
                            <input type="number" class="form-control" id="tasa_interes" name="tasa_interes" 
                                   step="0.01" min="0" max="50" value="<?= old('tasa_interes', '18.00') ?>" required>
                            <div class="form-text">Tasa de interés anual</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cuota_mensual" class="form-label">Cuota Mensual Estimada</label>
                    <input type="number" class="form-control" id="cuota_mensual" name="cuota_mensual" 
                           step="0.01" value="<?= old('cuota_mensual') ?>" readonly>
                    <div class="form-text">Se calcula automáticamente</div>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= old('observaciones') ?></textarea>
                    <div class="form-text">Información adicional sobre la solicitud</div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Crear Solicitud
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información del Cliente</h6>
            </div>
            <div class="card-body">
                <div id="info-cliente">
                    <p class="text-muted">Seleccione un cliente para ver su información</p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Calculadora de Crédito</h6>
            </div>
            <div class="card-body">
                <div id="resumen-credito">
                    <p class="text-muted">Complete los datos para ver el resumen</p>
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="calcularCuota()">
                        <i class="bi bi-calculator"></i> Calcular Cuota
                    </button>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Requisitos del Crédito</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle text-success"></i> Cliente mayor de 21 años</li>
                    <li><i class="bi bi-check-circle text-success"></i> Ingresos demostrables</li>
                    <li><i class="bi bi-check-circle text-success"></i> Prima mínima del 10%</li>
                    <li><i class="bi bi-check-circle text-success"></i> Capacidad de pago del 30%</li>
                    <li><i class="bi bi-check-circle text-success"></i> Referencias verificables</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {

    // Cuando cambia el vehículo, actualizar precio
    $('#vehiculo_id').on('change', function() {
        const precio = parseFloat($(this).find(':selected').data('precio')) || 0;
        $('#precio_vehiculo').val(precio.toFixed(2));
        calcularMontoCredito();
    });

    // Cuando cambia la prima, recalcular
    $('#monto_prima').on('input', function() {
        calcularMontoCredito();
    });

    // Cuando cambian los parámetros del crédito, recalcular cuota
    $('#plazo_meses, #tasa_interes').on('change input', function() {
        calcularCuota();
    });

    // Cuando cambia el cliente, mostrar su información
    $('#cliente_id').on('change', function() {
        mostrarInfoCliente();
    });

});

function calcularMontoCredito() {
    const precio = parseFloat($('#precio_vehiculo').val()) || 0;
    const prima = parseFloat($('#monto_prima').val()) || 0;
    const montoCredito = precio - prima;

    $('#monto_credito').val(montoCredito.toFixed(2));

    // Validar prima mínima (10%)
    const primaMinima = precio * 0.10;
    if (prima > 0 && prima < primaMinima) {
        alert(`La prima mínima debe ser $${primaMinima.toFixed(2)} (10% del precio)`);
        $('#monto_prima').focus();
    }

    calcularCuota();
}

function calcularCuota() {
    const monto = parseFloat($('#monto_credito').val()) || 0;
    const tasa = parseFloat($('#tasa_interes').val()) || 0;
    const plazo = parseInt($('#plazo_meses').val()) || 0;

    if (monto > 0 && tasa > 0 && plazo > 0) {
        const tasaMensual = (tasa / 100) / 12;
        let cuota;

        if (tasaMensual === 0) {
            cuota = monto / plazo;
        } else {
            cuota = monto * (tasaMensual * Math.pow(1 + tasaMensual, plazo)) / 
                    (Math.pow(1 + tasaMensual, plazo) - 1);
        }

        $('#cuota_mensual').val(cuota.toFixed(2));

        // Mostrar resumen
        actualizarResumen(monto, cuota, plazo);

        // Validar capacidad de pago
        validarCapacidadPago(cuota);
    }
}

function mostrarInfoCliente() {
    const clienteSelect = $('#cliente_id');
    const clienteId = clienteSelect.val();

    if (clienteId) {
        const ingresos = parseFloat(clienteSelect.find(':selected').data('ingresos')) || 0;
        const capacidadPago = ingresos * 0.30;

        const html = `
            <p><strong>Ingresos mensuales:</strong> $${ingresos.toFixed(2)}</p>
            <p><strong>Capacidad de pago (30%):</strong> $${capacidadPago.toFixed(2)}</p>
            <p><strong>Monto máximo estimado:</strong> $${(capacidadPago * 60).toFixed(2)}</p>
            <small class="text-muted">*Basado en 30% de ingresos y 60 meses</small>
        `;

        $('#info-cliente').html(html);
    } else {
        $('#info-cliente').html('<p class="text-muted">Seleccione un cliente</p>');
    }
}

function actualizarResumen(monto, cuota, plazo) {
    const totalPagos = cuota * plazo;
    const totalIntereses = totalPagos - monto;

    const html = `
        <p><strong>Monto a financiar:</strong> $${monto.toFixed(2)}</p>
        <p><strong>Cuota mensual:</strong> $${cuota.toFixed(2)}</p>
        <p><strong>Total a pagar:</strong> $${totalPagos.toFixed(2)}</p>
        <p><strong>Total intereses:</strong> $${totalIntereses.toFixed(2)}</p>
    `;

    $('#resumen-credito').html(html);
}

function validarCapacidadPago(cuota) {
    const clienteSelect = $('#cliente_id');
    const ingresos = parseFloat(clienteSelect.find(':selected').data('ingresos')) || 0;

    if (ingresos > 0) {
        const capacidadPago = ingresos * 0.30;

        if (cuota > capacidadPago) {
            $('#cuota_mensual').addClass('is-invalid');
            alert(`ADVERTENCIA: La cuota ($${cuota.toFixed(2)}) excede la capacidad de pago recomendada ($${capacidadPago.toFixed(2)})`);
        } else {
            $('#cuota_mensual').removeClass('is-invalid').addClass('is-valid');
        }
    }
}
</script>
<?= $this->endSection() ?>