<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cash"></i> Registrar Pago</h2>
            <a href="<?= base_url('/admin/pagos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Pagos
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Registrar Pago de Cuota</h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/pagos/registrar/' . ($pago['id'] ?? '')) ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fecha_pago" class="form-label">Fecha de Pago *</label>
                            <input type="date" class="form-control" id="fecha_pago" name="fecha_pago"
                                   value="<?= old('fecha_pago', date('Y-m-d')) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="monto_pagado" class="form-label">Monto Pagado *</label>
                            <input type="number" class="form-control" id="monto_pagado" name="monto_pagado"
                                   step="0.01" min="0" value="<?= $pago['monto_cuota'] ?? 0 ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago *</label>
                            <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                <option value="">Seleccionar...</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="cheque">Cheque</option>
                                <option value="tarjeta">Tarjeta</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="numero_recibo" class="form-label">Número de Recibo</label>
                            <input type="text" class="form-control" id="numero_recibo" name="numero_recibo"
                                   value="REC-<?= date('Ymd') ?>-<?= str_pad($pago['id'] ?? 1, 4, '0', STR_PAD_LEFT) ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Registrar Pago
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información de la Cuota</h6>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-6">Número:</dt>
                    <dd class="col-sm-6">#<?= $pago['numero_cuota'] ?? 'N/A' ?></dd>

                    <dt class="col-sm-6">Monto:</dt>
                    <dd class="col-sm-6">$<?= number_format($pago['monto_cuota'] ?? 0, 2) ?></dd>

                    <dt class="col-sm-6">Vencimiento:</dt>
                    <dd class="col-sm-6"><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'] ?? 'now')) ?></dd>

                    <dt class="col-sm-6">Estado:</dt>
                    <dd class="col-sm-6">
                        <span class="badge bg-warning"><?= ucfirst($pago['estado'] ?? 'Pendiente') ?></span>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Cliente</h6>
            </div>
            <div class="card-body">
                <p><strong><?= ($cliente['nombres'] ?? 'N/A') . ' ' . ($cliente['apellidos'] ?? '') ?></strong></p>
                <p class="text-muted mb-1">DUI: <?= $cliente['dui'] ?? 'N/A' ?></p>
                <p class="text-muted mb-0">Tel: <?= $cliente['telefono'] ?? 'N/A' ?></p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Vehículo</h6>
            </div>
            <div class="card-body">
                <p><strong><?= ($vehiculo['marca'] ?? 'N/A') . ' ' . ($vehiculo['modelo'] ?? '') ?></strong></p>
                <p class="text-muted mb-1">Año: <?= $vehiculo['anio'] ?? 'N/A' ?></p>
                <p class="text-muted mb-0">VIN: <?= $vehiculo['vin'] ?? 'N/A' ?></p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>