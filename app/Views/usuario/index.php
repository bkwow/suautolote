<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Área Personal - AutoFinance Pro</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav container">
            <div class="nav-brand">
                <i class="fas fa-car nav-logo"></i>
                <span class="nav-title">AutoFinance Pro</span>
            </div>

            <div class="nav-menu">
                <a href="<?= base_url('usuario') ?>" class="nav-link active">Inicio</a>
                <a href="<?= base_url('usuario/perfil') ?>" class="nav-link">Mi Perfil</a>
                <a href="<?= base_url('usuario/reportes') ?>" class="nav-link">Reportes</a>
                <a href="<?= base_url('usuario/documentos') ?>" class="nav-link">Documentos</a>
            </div>

            <div class="nav-actions">
                <a href="<?= base_url() ?>" class="btn btn--outline">
                    <i class="fas fa-home"></i>
                    Ir al Sitio Web
                </a>
                <a href="<?= base_url('logout') ?>" class="btn btn--secondary">
                    <i class="fas fa-sign-out-alt"></i>
                    Salir
                </a>
            </div>

            <button class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="welcome-section">
                <h1>¡Bienvenido a tu Área Personal!</h1>
                <p>Administra tus finanzas y mantén tus documentos al día</p>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Créditos Activos</h3>
                    <div class="card-value"><?= $creditos_activos ?? 0 ?></div>
                    <p>Financiamientos en proceso</p>
                </div>

                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Pagos Pendientes</h3>
                    <div class="card-value"><?= $pagos_pendientes ?? 0 ?></div>
                    <p>Cuotas por pagar este mes</p>
                </div>

                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-file-upload"></i>
                    </div>
                    <h3>Documentos</h3>
                    <div class="card-value">--</div>
                    <p>Sube tus documentos aquí</p>
                    <a href="<?= base_url('usuario/documentos') ?>" class="btn btn--primary btn--sm">Ver Documentos</a>
                </div>

                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Reportes</h3>
                    <div class="card-value">--</div>
                    <p>Historial de pagos y estados</p>
                    <a href="<?= base_url('usuario/reportes') ?>" class="btn btn--primary btn--sm">Ver Reportes</a>
                </div>
            </div>

            <div class="quick-actions">
                <h2>Acciones Rápidas</h2>
                <div class="actions-grid">
                    <a href="<?= base_url('usuario/perfil') ?>" class="action-card">
                        <i class="fas fa-user-edit"></i>
                        <span>Actualizar Perfil</span>
                    </a>
                    <a href="tel:+18004567890" class="action-card">
                        <i class="fas fa-phone"></i>
                        <span>Contactar Asesor</span>
                    </a>
                    <a href="https://wa.me/+18004567890" target="_blank" class="action-card">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="mailto:info@autofinancepro.com" class="action-card">
                        <i class="fas fa-envelope"></i>
                        <span>Enviar Email</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <i class="fas fa-car"></i>
                        <span>AutoFinance Pro</span>
                    </div>
                    <p class="footer-description">
                        Tu sueño automotriz, nuestra realidad.
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; 2024 AutoFinance Pro. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 200px);
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
        }

        .welcome-section h1 {
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #6b7280;
            font-size: 1.1rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
        }

        .card-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e3a8a;
            margin: 0.5rem 0;
        }

        .dashboard-card h3 {
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .dashboard-card p {
            color: #6b7280;
            margin-bottom: 1rem;
        }

        .quick-actions {
            background: #f8fafc;
            padding: 3rem 0;
            border-radius: 12px;
        }

        .quick-actions h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 2rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .action-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: #374151;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            color: #1e3a8a;
        }

        .action-card i {
            font-size: 1.5rem;
            color: #3b82f6;
        }

        .btn--sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    </style>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>