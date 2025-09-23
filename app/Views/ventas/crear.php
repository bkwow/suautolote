<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cart-plus"></i> Generar Venta</h2>
            <a href="<?= base_url('/admin/ventas') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información de la Venta</h5>
            </div>
            <div class="card-body">
                <?= form_open('/ventas/crear/' . $credito['id']) ?>

                <!-- Información del crédito (readonly) -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Cliente</label>
                            <input type="text" class="form-control" 
                                   value="<?= $credito['nombres'] ?> <?= $credito['apellidos'] ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Vehículo</label>
                            <input type="text" class="form-control" 
                                   value="<?= $credito['marca'] ?> <?= $credito['modelo'] ?> <?= $credito['anio'] ?>" readonly>
                        </div>
                    </div>
                </div>

                <!-- Detalles de la venta -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="precio_venta" class="form-label">Precio de Venta *</label>
                            <input type="number" class="form-control" id="precio_venta" name="precio_venta" 
                                   step="0.01" min="0" value="<?= old('precio_venta', $credito['precio']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="descuento" class="form-label">Descuento</label>
                            <input type="number" class="form-control" id="descuento" name="descuento" 
                                   step="0.01" min="0" value="<?= old('descuento', 0) ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= old('observaciones') ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cart-plus"></i> Generar Venta
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Resumen del Crédito</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Monto del crédito:</strong></td>
                        <td>$<?= number_format($credito['monto_credito'], 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Prima pagada:</strong></td>
                        <td>$<?= number_format($credito['monto_prima'], 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Cuota mensual:</strong></td>
                        <td>$<?= number_format($credito['cuota_mensual'], 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>