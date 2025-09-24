<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person-plus"></i> Registrar Nuevo Cliente</h2>
            <a href="<?= base_url('/admin/clientes') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Información Personal</h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/clientes/crear') ?>

                <?php if (session()->getFlashdata('validation')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('validation')->listErrors() ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombres *</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" 
                                   value="<?= old('nombres') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellidos *</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" 
                                   value="<?= old('apellidos') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dui" class="form-label">DUI *</label>
                            <input type="text" class="form-control dui-input" id="dui" name="dui" 
                                   value="<?= old('dui') ?>" placeholder="00000000-0" maxlength="10" required>
                            <div class="form-text">Formato: 00000000-0</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nit" class="form-label">NIT</label>
                            <input type="text" class="form-control" id="nit" name="nit" 
                                   value="<?= old('nit') ?>" placeholder="0000-000000-000-0">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control phone-input" id="telefono" name="telefono" 
                                   value="<?= old('telefono') ?>" placeholder="0000-0000" maxlength="9" required>
                            <div class="form-text">Formato: 0000-0000</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= old('email') ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" 
                                   value="<?= old('fecha_nacimiento') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="estado_civil" class="form-label">Estado Civil *</label>
                            <select class="form-select" id="estado_civil" name="estado_civil" required>
                                <option value="">Seleccionar...</option>
                                <option value="soltero" <?= old('estado_civil') == 'soltero' ? 'selected' : '' ?>>Soltero(a)</option>
                                <option value="casado" <?= old('estado_civil') == 'casado' ? 'selected' : '' ?>>Casado(a)</option>
                                <option value="divorciado" <?= old('estado_civil') == 'divorciado' ? 'selected' : '' ?>>Divorciado(a)</option>
                                <option value="viudo" <?= old('estado_civil') == 'viudo' ? 'selected' : '' ?>>Viudo(a)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección *</label>
                    <textarea class="form-control" id="direccion" name="direccion" rows="2" 
                              placeholder="Dirección completa..." required><?= old('direccion') ?></textarea>
                </div>

            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Información Laboral y Financiera</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="profesion" class="form-label">Profesión/Ocupación</label>
                            <input type="text" class="form-control" id="profesion" name="profesion" 
                                   value="<?= old('profesion') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="empresa_trabajo" class="form-label">Empresa/Lugar de Trabajo</label>
                            <input type="text" class="form-control" id="empresa_trabajo" name="empresa_trabajo" 
                                   value="<?= old('empresa_trabajo') ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="ingresos_mensuales" class="form-label">Ingresos Mensuales (USD)</label>
                    <input type="number" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales" 
                           step="0.01" min="0" value="<?= old('ingresos_mensuales') ?>">
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Referencias</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="referencias_personales" class="form-label">Referencias Personales</label>
                    <textarea class="form-control" id="referencias_personales" name="referencias_personales" rows="3"
                              placeholder="Nombre, teléfono y relación (una por línea)..."><?= old('referencias_personales') ?></textarea>
                    <div class="form-text">Incluya al menos 3 referencias personales</div>
                </div>

                <div class="mb-3">
                    <label for="referencias_familiares" class="form-label">Referencias Familiares</label>
                    <textarea class="form-control" id="referencias_familiares" name="referencias_familiares" rows="3"
                              placeholder="Nombre, teléfono y parentesco (una por línea)..."><?= old('referencias_familiares') ?></textarea>
                    <div class="form-text">Incluya al menos 3 referencias familiares</div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Registrar Cliente
                    </button>
                </div>
            </div>
        </div>

        <?= form_close() ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Documentación Requerida</h6>
            </div>
            <div class="card-body">
                <h6>Para El Salvador:</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle text-success"></i> DUI vigente</li>
                    <li><i class="bi bi-check-circle text-success"></i> Comprobante de ingresos</li>
                    <li><i class="bi bi-check-circle text-success"></i> Solvencia de la PNC</li>
                    <li><i class="bi bi-check-circle text-success"></i> Antecedentes penales</li>
                    <li><i class="bi bi-check-circle text-success"></i> Comprobante de domicilio</li>
                    <li><i class="bi bi-check-circle text-success"></i> Referencias verificables</li>
                </ul>

                <div class="alert alert-info">
                    <small><strong>Importante:</strong> 
                    Para solicitar crédito, el cliente debe ser mayor de 21 años y tener ingresos demostrables.
                    </small>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6>Validaciones del Sistema</h6>
            </div>
            <div class="card-body">
                <small>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-info-circle text-info"></i> DUI: 8 dígitos + guión + 1 dígito</li>
                        <li><i class="bi bi-info-circle text-info"></i> Teléfono: Debe iniciar con 2, 6 o 7</li>
                        <li><i class="bi bi-info-circle text-info"></i> Edad mínima: 18 años</li>
                        <li><i class="bi bi-info-circle text-info"></i> Todos los campos con (*) son obligatorios</li>
                    </ul>
                </small>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Formatear DUI automáticamente
    $('.dui-input').on('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value.length >= 8) {
            this.value = value.substr(0, 8) + '-' + value.substr(8, 1);
        } else {
            this.value = value;
        }
    });

    // Formatear teléfono automáticamente  
    $('.phone-input').on('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value.length >= 4) {
            this.value = value.substr(0, 4) + '-' + value.substr(4, 4);
        } else {
            this.value = value;
        }

        // Validar que inicie con 2, 6 o 7
        const firstDigit = value.charAt(0);
        if (value.length > 0 && !['2', '6', '7'].includes(firstDigit)) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Validar edad mínima
    $('#fecha_nacimiento').on('change', function() {
        const fechaNac = new Date(this.value);
        const hoy = new Date();
        const edad = Math.floor((hoy - fechaNac) / (365.25 * 24 * 60 * 60 * 1000));

        if (edad < 18) {
            $(this).addClass('is-invalid');
            alert('El cliente debe ser mayor de 18 años.');
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
        }
    });
});
</script>
<?= $this->endSection() ?>