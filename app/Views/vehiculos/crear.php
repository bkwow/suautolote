<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-car-front"></i> Registrar Nuevo Vehículo</h2>
            <a href="<?= base_url('/admin/vehiculos') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información del Vehículo</h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/vehiculos/crear', ['enctype' => 'multipart/form-data']) ?>

                <?php if (session()->getFlashdata('validation')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('validation')->listErrors() ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="marca" class="form-label">Marca *</label>
                            <input type="text" class="form-control" id="marca" name="marca" 
                                   value="<?= old('marca') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="modelo" class="form-label">Modelo *</label>
                            <input type="text" class="form-control" id="modelo" name="modelo" 
                                   value="<?= old('modelo') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="anio" class="form-label">Año *</label>
                            <input type="number" class="form-control" id="anio" name="anio" 
                                   min="1990" max="2030" value="<?= old('anio') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="color" class="form-label">Color *</label>
                            <input type="text" class="form-control" id="color" name="color" 
                                   value="<?= old('color') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio (USD) *</label>
                            <input type="number" class="form-control money-input" id="precio" name="precio" 
                                   step="0.01" min="0" value="<?= old('precio') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vin" class="form-label">VIN (17 caracteres) *</label>
                            <input type="text" class="form-control" id="vin" name="vin" 
                                   maxlength="17" value="<?= old('vin') ?>" required>
                            <div class="form-text">Número de identificación del vehículo</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="placa" class="form-label">Placa</label>
                            <input type="text" class="form-control" id="placa" name="placa" 
                                   value="<?= old('placa') ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kilometraje" class="form-label">Kilometraje</label>
                            <input type="number" class="form-control" id="kilometraje" name="kilometraje" 
                                   min="0" value="<?= old('kilometraje') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="combustible" class="form-label">Combustible</label>
                            <select class="form-select" id="combustible" name="combustible">
                                <option value="gasolina" <?= old('combustible') == 'gasolina' ? 'selected' : '' ?>>Gasolina</option>
                                <option value="diesel" <?= old('combustible') == 'diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="hibrido" <?= old('combustible') == 'hibrido' ? 'selected' : '' ?>>Híbrido</option>
                                <option value="electrico" <?= old('combustible') == 'electrico' ? 'selected' : '' ?>>Eléctrico</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="transmision" class="form-label">Transmisión</label>
                            <select class="form-select" id="transmision" name="transmision">
                                <option value="manual" <?= old('transmision') == 'manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="automatica" <?= old('transmision') == 'automatica' ? 'selected' : '' ?>>Automática</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= old('observaciones') ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Registrar Vehículo
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información Importante</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><i class="bi bi-info-circle text-info"></i> <strong>VIN:</strong> Debe tener exactamente 17 caracteres</li>
                    <li><i class="bi bi-info-circle text-info"></i> <strong>Precio:</strong> Se registra en dólares estadounidenses</li>
                    <li><i class="bi bi-info-circle text-info"></i> <strong>Estado:</strong> Se establecerá como "Disponible" automáticamente</li>
                </ul>

                <hr>

                <h6>Verificación de Robo</h6>
                <p class="text-muted small">
                    Recuerde verificar que el vehículo no tenga reporte de robo antes de registrarlo en el sistema.
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>