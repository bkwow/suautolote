<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AutoFinance Pro - Financiamiento Automotriz' ?></title>
    <meta name="description" content="<?= $meta_description ?? 'Financia tu vehículo nuevo o usado con AutoFinance Pro. Aprobación rápida, tasas competitivas y planes flexibles.' ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
 

    <!-- Header -->
    <header class="header" id="header">
        <nav class="nav container">
            <div class="nav-brand">
               <!--  <i class="fas fa-car nav-logo"></i> -->
                <span class="nav-title">SUAutoLote</span>
            </div>

            <div class="nav-menu" id="navMenu">
                <a href="<?= base_url() ?>" class="nav-link <?= ($current_section ?? '') == 'inicio' ? 'active' : '' ?>">Inicio</a>
                <a href="<?= base_url('servicios') ?>" class="nav-link <?= ($current_section ?? '') == 'servicios' ? 'active' : '' ?>">Servicios</a>
                <a href="<?= base_url('catalogo') ?>" class="nav-link <?= ($current_section ?? '') == 'catalogo' ? 'active' : '' ?>">Catálogo</a>
                <a href="<?= base_url('calculadora') ?>" class="nav-link <?= ($current_section ?? '') == 'calculadora' ? 'active' : '' ?>">Calculadora</a>
                <a href="<?= base_url('proceso') ?>" class="nav-link <?= ($current_section ?? '') == 'proceso' ? 'active' : '' ?>">Proceso</a>
                 
                <a href="#contacto" class="nav-link <?= ($current_section ?? '') == 'contacto' ? 'active' : '' ?>">Contacto</a>
            </div>

            <div class="nav-actions">
                <a href="tel:+18004567890" class="nav-phone">
                    <i class="fab fa-whatsapp"></i>
                    <span>+1 800-456-7890</span>
                </a>
                <button class="btn btn--primary" onclick="scrollToSection('pre-aprobacion')">
                    Pre-Aprobación
                </button>
                <a href="<?= base_url('usuario') ?>" class="btn btn--outline">
                    <i class="fas fa-user"></i>
                    Área de Usuario
                </a>
            </div>

            <button class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Contenido principal -->
    <?= $this->renderSection('content') ?>

    <!-- Footer -->
    <footer id="contacto" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <i class="fas fa-car"></i>
                        <span>AutoFinance Pro</span>
                    </div>
                    <p class="footer-description">
                        Tu sueño automotriz, nuestra realidad. Más de 15 años financiando vehículos con las mejores condiciones del mercado.
                    </p>
                    <div class="footer-stats">
                        <div class="stat">
                            <strong>25,000+</strong>
                            <span>Vehículos Financiados</span>
                        </div>
                        <div class="stat">
                            <strong>12,500+</strong>
                            <span>Clientes Satisfechos</span>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Servicios</h4>
                    <ul class="footer-links">
                        <li><a href="<?= base_url('servicios') ?>">Vehículos Nuevos</a></li>
                        <li><a href="<?= base_url('servicios') ?>">Vehículos Usados</a></li>
                        <li><a href="<?= base_url('servicios') ?>">Refinanciamiento</a></li>
                        <li><a href="<?= base_url('servicios') ?>">Renting Corporativo</a></li>
                        <li><a href="<?= base_url('servicios') ?>">CrediAuto</a></li>
                        <li><a href="<?= base_url('servicios') ?>">Seguros</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Recursos</h4>
                    <ul class="footer-links">
                        <li><a href="<?= base_url('calculadora') ?>">Calculadora de Crédito</a></li>
                        <li><a href="<?= base_url('catalogo') ?>">Catálogo de Vehículos</a></li>
                        <li><a href="<?= base_url('proceso') ?>">Cómo Funciona</a></li>
                        <li><a href="#" target="_blank">Blog</a></li>
                        <li><a href="#" target="_blank">Preguntas Frecuentes</a></li>
                        <li><a href="#" target="_blank">Términos y Condiciones</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contacto</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <span>Teléfono</span>
                                <a href="tel:+18004567890">+1 800-456-7890</a>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span>Email</span>
                                <a href="mailto:info@autofinancepro.com">info@autofinancepro.com</a>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp"></i>
                            <div>
                                <span>WhatsApp</span>
                                <a href="https://wa.me/+18004567890" target="_blank">Chat directo</a>
                            </div>
                        </div>
                    </div>

                    <div class="social-media">
                        <a href="#" target="_blank" class="social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" target="_blank" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" target="_blank" class="social-link">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" target="_blank" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; 2024 AutoFinance Pro. Todos los derechos reservados.</p>
                </div>
                <div class="footer-legal">
                    <a href="#" target="_blank">Política de Privacidad</a>
                    <a href="#" target="_blank">Términos de Servicio</a>
                    <a href="#" target="_blank">Aviso Legal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chat Widget -->
    <div class="chat-widget" id="chatWidget">
        <button class="chat-button" id="chatButton">
            <i class="fas fa-comments"></i>
            <span class="chat-badge">1</span>
        </button>
        <div class="chat-popup hidden" id="chatPopup">
            <div class="chat-header">
                <h4>¿En qué podemos ayudarte?</h4>
                <button class="chat-close" id="chatClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chat-content">
                <div class="chat-message bot">
                    <div class="message-content">
                        ¡Hola! 👋 Soy tu asistente virtual. ¿Te gustaría información sobre nuestros servicios de financiamiento?
                    </div>
                    <div class="message-time">Ahora</div>
                </div>
            </div>
            <div class="chat-actions">
                <button class="chat-action" onclick="scrollToSection('pre-aprobacion')">
                    Pre-aprobación
                </button>
                <button class="chat-action" onclick="scrollToSection('calculadora')">
                    Calculadora
                </button>
                <a href="https://wa.me/+18004567890" target="_blank" class="chat-action whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>