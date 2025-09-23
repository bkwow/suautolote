<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow mt-5">
                <div class="card-header bg-primary text-white text-center">
                    <h4><i class="bi bi-car-front-fill"></i> AutoCrédito SV</h4>
                    <p class="mb-0">Iniciar Sesión</p>
                </div>
                <div class="card-body">
                    <?= form_open('/login') ?>

                        <div class="mb-3">
                            <label for="login" class="form-label">Usuario o Email</label>
                            <input type="text" class="form-control" id="login" name="login"
                                   value="<?= old('login') ?>" placeholder="Ingrese su usuario o email" required>
                            <div class="form-text">Puede usar su nombre de usuario o dirección de email</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small>
                                ¿No tienes cuenta? 
                                <a href="<?= base_url('/registro') ?>">Regístrate aquí</a>
                            </small>
                        </div>

                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>