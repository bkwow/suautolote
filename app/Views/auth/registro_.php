<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow mt-5">
                <div class="card-header bg-success text-white text-center">
                    <h4><i class="bi bi-person-plus-fill"></i> AutoCrédito SV</h4>
                    <p class="mb-0">Registro de Usuario</p>
                </div>
                <div class="card-body">
                    <?= form_open('/auth/registro') ?>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   value="<?= old('nombre') ?>" required>
                            <?php if (isset($validation) && $validation->hasError('nombre')): ?>
                                <div class="text-danger small"><?= $validation->getError('nombre') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= old('email') ?>" required>
                            <?php if (isset($validation) && $validation->hasError('email')): ?>
                                <div class="text-danger small"><?= $validation->getError('email') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <?php if (isset($validation) && $validation->hasError('password')): ?>
                                <div class="text-danger small"><?= $validation->getError('password') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <?php if (isset($validation) && $validation->hasError('confirm_password')): ?>
                                <div class="text-danger small"><?= $validation->getError('confirm_password') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="rol" class="form-label">Rol</label>
                            <select class="form-control" id="rol" name="rol" required>
                                <option value="">Seleccione un rol</option>
                                <option value="vendedor" <?= old('rol') == 'vendedor' ? 'selected' : '' ?>>Vendedor</option>
                                <option value="cobrador" <?= old('rol') == 'cobrador' ? 'selected' : '' ?>>Cobrador</option>
                            </select>
                            <?php if (isset($validation) && $validation->hasError('rol')): ?>
                                <div class="text-danger small"><?= $validation->getError('rol') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small>
                                ¿Ya tienes cuenta?
                                <a href="<?= base_url('/auth/login') ?>">Inicia sesión aquí</a>
                            </small>
                        </div>

                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>