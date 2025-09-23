<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-graph-up"></i> Centro de Reportes</h2>
        <p class="text-muted">Accede a los diferentes reportes del sistema</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cart-check display-4 text-primary"></i>
                <h5 class="card-title mt-3">Reporte de Ventas</h5>
                <p class="card-text">Consulta ventas por período, vendedor y estado</p>
                <a href="<?= base_url('/admin/reportes/ventas') ?>" class="btn btn-primary">
                    <i class="bi bi-eye"></i> Ver Reporte
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-credit-card display-4 text-success"></i>
                <h5 class="card-title mt-3">Reporte de Créditos</h5>
                <p class="card-text">Análisis de solicitudes y aprobaciones de crédito</p>
                <a href="<?= base_url('/admin/reportes/creditos') ?>" class="btn btn-success">
                    <i class="bi bi-eye"></i> Ver Reporte
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cash-coin display-4 text-warning"></i>
                <h5 class="card-title mt-3">Reporte de Cobranza</h5>
                <p class="card-text">Control de pagos, morosidad y eficiencia</p>
                <a href="<?= base_url('/admin/reportes/cobranza') ?>" class="btn btn-warning">
                    <i class="bi bi-eye"></i> Ver Reporte
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-car-front display-4 text-info"></i>
                <h5 class="card-title mt-3">Reporte de Inventario</h5>
                <p class="card-text">Estado y valorización del inventario de vehículos</p>
                <a href="<?= base_url('/admin/reportes/inventario') ?>" class="btn btn-info">
                    <i class="bi bi-eye"></i> Ver Reporte
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>