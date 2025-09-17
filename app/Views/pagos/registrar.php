<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cash"></i> Registrar Pago</h2>
            <a href="<?= base_url('/pagos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Registrar Pago de Cuota #<?= $pago['numero_cuota'] ?></h5>
            </div>
            <div class="card-body">
                <?= form_open('/pagos/registrar/' . $pago['id']) ?>

                <!-- Información del cliente y vehículo -->
                <div class="row">
                    <div class="col-md-6">
                        <h6>Cliente</h6>
                        <p><strong><?= $pago['nombres'] ?> <?= $pago['apellidos'] ?></strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Vehículo</h6>
                        <p><strong><?= $pago['marca'] ?> <?= $pago['modelo'] ?></strong></p>
                    </div>
                </div>

                <hr>

                <!-- Detalles del pago -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Monto de la Cuota</label>
                            <input type="number" class="form-control" 
                                   value="<?= number_format($pago['monto_cuota'], 2) ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Interés de Mora</label>
                            <input type="number" class="form-control text-danger" 
                                   value="<?= number_format($pago['interes_mora'], 2) ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Total a Pagar</label>
                            <input type="number" class="form-control fw-bold" 
                                   value="<?= number_format($monto_total, 2) ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="monto_pagado" class="form-label">Monto Pagado *</label>
                            <input type="number" class="form-control" id="monto_pagado" name="monto_pagado" 
                                   step="0.01" min="0" max="<?= $monto_total ?>" 
                                   value="<?= old('monto_pagado', $monto_total) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago *</label>
                            <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                <option value="">Seleccionar método...</option>
                                <option value="efectivo" <?= old('metodo_pago') == 'efectivo' ? 'selected' : '' ?>>Efectivo</option>
                                <option value="transferencia" <?= old('metodo_pago') == 'transferencia' ? 'selected' : '' ?>>Transferencia</option>
                                <option value="cheque" <?= old('metodo_pago') == 'cheque' ? 'selected' : '' ?>>Cheque</option>
                                <option value="tarjeta" <?= old('metodo_pago') == 'tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="numero_recibo" class="form-label">Número de Recibo/Referencia</label>
                    <input type="text" class="form-control" id="numero_recibo" name="numero_recibo" 
                           value="<?= old('numero_recibo') ?>">
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= old('observaciones') ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-cash"></i> Registrar Pago
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información del Pago</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Cuota #:</td>
                        <td><strong><?= $pago['numero_cuota'] ?></strong></td>
                    </tr>
                    <tr>
                        <td>Fecha vencimiento:</td>
                        <td><?= date('d/m/Y', strtotime($pago['fecha_vencimiento'])) ?></td>
                    </tr>
                    <tr>
                        <td>Estado actual:</td>
                        <td>
                            <?php 
                            $badgeClass = match($pago['estado']) {
                                'pendiente' => 'bg-warning',
                                'vencido' => 'bg-danger',
                                'parcial' => 'bg-info',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?>">
                                <?= ucfirst($pago['estado']) ?>
                            </span>
                        </td>
                    </tr>
                </table>

                <?php if ($pago['estado'] == 'vencido'): ?>
                <div class="alert alert-warning">
                    <small><strong>Pago Vencido:</strong>
                    Este pago tiene <?= (new DateTime())->diff(new DateTime($pago['fecha_vencimiento']))->days ?> días de atraso.
                    </small>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Resumen del Crédito</h6>
            </div>
            <div class="card-body">
                <p><strong>Monto total:</strong> $<?= number_format($pago['monto_credito'], 2) ?></p>
                <a href="<?= base_url('/pagos/credito/' . $pago['credito_id']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-calendar"></i> Ver Plan Completo
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>