<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-bar-chart"></i> Estadísticas</h1>
        <p class="text-muted">Análisis detallado del sistema</p>
    </div>
</div>

<!-- Gráfico de ventas por mes -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-graph-up"></i> Ventas por Mes</h5>
            </div>
            <div class="card-body">
                <canvas id="ventasChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas de créditos por estado -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart"></i> Créditos por Estado</h5>
            </div>
            <div class="card-body">
                <canvas id="creditosChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Resumen</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="text-primary"><?= $creditos_por_estado['pendiente'] ?? 0 ?></h3>
                            <small class="text-muted">Pendientes</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="text-success"><?= $creditos_por_estado['aprobado'] ?? 0 ?></h3>
                            <small class="text-muted">Aprobados</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="text-warning"><?= $creditos_por_estado['rechazado'] ?? 0 ?></h3>
                            <small class="text-muted">Rechazados</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-info"><?= $creditos_por_estado['desembolsado'] ?? 0 ?></h3>
                            <small class="text-muted">Desembolsados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de ventas por mes -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-table"></i> Detalle de Ventas por Mes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Mes</th>
                                <th>Cantidad de Ventas</th>
                                <th>Total Vendido</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $meses = [
                                1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                            ];
                            foreach ($ventas_por_mes as $venta): ?>
                            <tr>
                                <td><?= $meses[$venta['mes']] ?> <?= date('Y') ?></td>
                                <td><?= $venta['cantidad'] ?></td>
                                <td>$<?= number_format($venta['total'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de ventas por mes
const ventasCtx = document.getElementById('ventasChart').getContext('2d');
const ventasChart = new Chart(ventasCtx, {
    type: 'line',
    data: {
        labels: [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ],
        datasets: [{
            label: 'Ventas',
            data: [
                <?= implode(',', array_column($ventas_por_mes, 'cantidad')) ?>
            ],
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Gráfico de créditos por estado
const creditosCtx = document.getElementById('creditosChart').getContext('2d');
const creditosChart = new Chart(creditosCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pendiente', 'Aprobado', 'Rechazado', 'Desembolsado'],
        datasets: [{
            data: [
                <?= $creditos_por_estado['pendiente'] ?? 0 ?>,
                <?= $creditos_por_estado['aprobado'] ?? 0 ?>,
                <?= $creditos_por_estado['rechazado'] ?? 0 ?>,
                <?= $creditos_por_estado['desembolsado'] ?? 0 ?>
            ],
            backgroundColor: [
                'rgb(255, 193, 7)',
                'rgb(25, 135, 84)',
                'rgb(220, 53, 69)',
                'rgb(13, 110, 253)'
            ]
        }]
    },
    options: {
        responsive: true
    }
});
</script>

<?= $this->endSection() ?>