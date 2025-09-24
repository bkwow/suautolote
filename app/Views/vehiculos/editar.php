<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-pencil"></i> Editar Vehículo</h2>
            <div>
                <a href="<?= base_url('/admin/vehiculos/ver/' . $vehiculo['id']) ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Modificar Información del Vehículo</h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/vehiculos/editar/' . $vehiculo['id'], ['enctype' => 'multipart/form-data']) ?>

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
                                   value="<?= old('marca', $vehiculo['marca']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="modelo" class="form-label">Modelo *</label>
                            <input type="text" class="form-control" id="modelo" name="modelo" 
                                   value="<?= old('modelo', $vehiculo['modelo']) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="anio" class="form-label">Año *</label>
                            <input type="number" class="form-control" id="anio" name="anio" 
                                   min="1990" max="2030" value="<?= old('anio', $vehiculo['anio']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="color" class="form-label">Color *</label>
                            <input type="text" class="form-control" id="color" name="color" 
                                   value="<?= old('color', $vehiculo['color']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio (USD) *</label>
                            <input type="number" class="form-control" id="precio" name="precio" 
                                   step="0.01" min="0" value="<?= old('precio', $vehiculo['precio']) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vin" class="form-label">VIN (17 caracteres) *</label>
                            <input type="text" class="form-control" id="vin" name="vin" 
                                   maxlength="17" value="<?= old('vin', $vehiculo['vin']) ?>" required>
                            <div class="form-text">Número de identificación del vehículo</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="placa" class="form-label">Placa</label>
                            <input type="text" class="form-control" id="placa" name="placa" 
                                   value="<?= old('placa', $vehiculo['placa']) ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kilometraje" class="form-label">Kilometraje</label>
                            <input type="number" class="form-control" id="kilometraje" name="kilometraje" 
                                   min="0" value="<?= old('kilometraje', $vehiculo['kilometraje']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="combustible" class="form-label">Combustible</label>
                            <select class="form-select" id="combustible" name="combustible">
                                <option value="gasolina" <?= old('combustible', $vehiculo['combustible']) == 'gasolina' ? 'selected' : '' ?>>Gasolina</option>
                                <option value="diesel" <?= old('combustible', $vehiculo['combustible']) == 'diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="hibrido" <?= old('combustible', $vehiculo['combustible']) == 'hibrido' ? 'selected' : '' ?>>Híbrido</option>
                                <option value="electrico" <?= old('combustible', $vehiculo['combustible']) == 'electrico' ? 'selected' : '' ?>>Eléctrico</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="transmision" class="form-label">Transmisión</label>
                            <select class="form-select" id="transmision" name="transmision">
                                <option value="manual" <?= old('transmision', $vehiculo['transmision']) == 'manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="automatica" <?= old('transmision', $vehiculo['transmision']) == 'automatica' ? 'selected' : '' ?>>Automática</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="estado" class="form-label">Estado del Vehículo</label>
                    <select class="form-select" id="estado" name="estado" required>
                        <option value="disponible" <?= old('estado', $vehiculo['estado']) == 'disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="reservado" <?= old('estado', $vehiculo['estado']) == 'reservado' ? 'selected' : '' ?>>Reservado</option>
                        <option value="vendido" <?= old('estado', $vehiculo['estado']) == 'vendido' ? 'selected' : '' ?>>Vendido</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= old('observaciones', $vehiculo['observaciones']) ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Actualizar Vehículo
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Información del Vehículo</h6>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> <?= $vehiculo['id'] ?></p>
                <p><strong>Registrado:</strong> <?= date('d/m/Y', strtotime($vehiculo['created_at'])) ?></p>
                <p><strong>Última modificación:</strong> <?= date('d/m/Y', strtotime($vehiculo['updated_at'])) ?></p>

                <hr>

                <div class="alert alert-warning">
                    <small><strong>Importante:</strong> 
                    <?php if ($vehiculo['estado'] != 'disponible'): ?>
                        Este vehículo tiene estado "<?= ucfirst($vehiculo['estado']) ?>". Tenga cuidado al modificar la información.
                    <?php else: ?>
                        Todos los campos marcados con (*) son obligatorios.
                    <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Validar VIN en tiempo real
    $('#vin').on('input', function() {
        let vin = $(this).val().toUpperCase();
        $(this).val(vin);

        if (vin.length === 17) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else if (vin.length > 0) {
            $(this).removeClass('is-valid').addClass('is-invalid');
        } else {
            $(this).removeClass('is-valid is-invalid');
        }
    });

    // Formatear precio
    $('#precio').on('blur', function() {
        let value = parseFloat($(this).val());
        if (!isNaN(value)) {
            $(this).val(value.toFixed(2));
        }
    });

    // Advertencia al cambiar estado
    $('#estado').on('change', function() {
        const estadoOriginal = '<?= $vehiculo['estado'] ?>';
        const estadoNuevo = $(this).val();

        if (estadoOriginal !== estadoNuevo) {
            const mensaje = `¿Está seguro de cambiar el estado de "${estadoOriginal}" a "${estadoNuevo}"?`;
            if (!confirm(mensaje)) {
                $(this).val(estadoOriginal);
            }
        }
    });
});
</script>
<?= $this->endSection() ?>