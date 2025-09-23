<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-services">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Nuestros Servicios de Financiamiento</h1>
            <p class="hero-subtitle">Soluciones completas para hacer realidad tu sueño automotriz</p>
        </div>
    </div>
</section>

<!-- Servicios Detallados -->
<section class="services-detailed">
    <div class="container">
        <div class="services-grid">
            <div class="service-card featured">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Vehículos Nuevos</h3>
                    <div class="service-badge">Más Popular</div>
                </div>
                <div class="service-content">
                    <p>Financia tu vehículo nuevo con las mejores condiciones del mercado.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Tasas desde 8.9% anual</li>
                        <li><i class="fas fa-check"></i> Hasta 72 meses de plazo</li>
                        <li><i class="fas fa-check"></i> Enganche desde 10%</li>
                        <li><i class="fas fa-check"></i> Aprobación en 24 horas</li>
                        <li><i class="fas fa-check"></i> Seguro incluido</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-from">Desde</span>
                        <span class="price-value">8.9%</span>
                        <span class="price-period">anual</span>
                    </div>
                </div>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="fas fa-car-alt"></i>
                    </div>
                    <h3>Vehículos Seminuevos</h3>
                </div>
                <div class="service-content">
                    <p>La mejor opción para obtener un excelente vehículo a precio accesible.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Vehículos verificados</li>
                        <li><i class="fas fa-check"></i> Tasas desde 12.5%</li>
                        <li><i class="fas fa-check"></i> Hasta 60 meses</li>
                        <li><i class="fas fa-check"></i> Garantía extendida</li>
                        <li><i class="fas fa-check"></i> Historial vehicular</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-from">Desde</span>
                        <span class="price-value">12.5%</span>
                        <span class="price-period">anual</span>
                    </div>
                </div>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3>Refinanciamiento</h3>
                </div>
                <div class="service-content">
                    <p>Mejora las condiciones de tu crédito actual y reduce tus pagos.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Tasas más competitivas</li>
                        <li><i class="fas fa-check"></i> Plazos extendidos</li>
                        <li><i class="fas fa-check"></i> Sin penalizaciones</li>
                        <li><i class="fas fa-check"></i> Trámite rápido</li>
                        <li><i class="fas fa-check"></i> Ahorro inmediato</li>
                    </ul>
                    <div class="service-price">
                        <span class="price-from">Ahorra hasta</span>
                        <span class="price-value">30%</span>
                        <span class="price-period">mensual</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proceso Simple -->
<section class="simple-process">
    <div class="container">
        <div class="section-header">
            <h2>Proceso Simple en 4 Pasos</h2>
            <p>Obtén tu financiamiento de manera rápida y sencilla</p>
        </div>
        <div class="process-steps">
            <div class="step">
                <div class="step-number">1</div>
                <h4>Solicita</h4>
                <p>Llena nuestra solicitud en línea</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h4>Evalúa</h4>
                <p>Revisamos tu información</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h4>Aprueba</h4>
                <p>Recibe tu pre-aprobación</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h4>Disfruta</h4>
                <p>Conduce tu nuevo vehículo</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿Listo para obtener tu vehículo?</h2>
            <p>Inicia tu proceso de pre-aprobación ahora</p>
            <button class="btn btn--primary btn--lg" onclick="scrollToSection('pre-aprobacion')">
                Solicitar Pre-Aprobación
            </button>
        </div>
    </div>
</section>

<?= $this->endSection() ?>