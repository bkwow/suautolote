<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-process">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Proceso de Financiamiento</h1>
            <p class="hero-subtitle">5 pasos simples para obtener tu vehículo financiado</p>
        </div>
    </div>
</section>

<!-- Proceso Principal -->
<section class="process-main">
    <div class="container">
        <div class="process-timeline">
            <div class="process-step active" data-step="1">
                <div class="step-number">1</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 class="step-title">Pre-Aprobación</h3>
                    <p class="step-description">Completa nuestro formulario en línea con tu información básica. Es rápido, seguro y sin compromiso.</p>
                    <div class="step-details">
                        <ul class="step-list">
                            <li>Información personal y laboral</li>
                            <li>Ingresos y capacidad de pago</li>
                            <li>Vehículo de interés</li>
                        </ul>
                        <div class="step-time">
                            <i class="fas fa-clock"></i>
                            <span>2-5 minutos</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="process-step" data-step="2">
                <div class="step-number">2</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="step-title">Evaluación Crediticia</h3>
                    <p class="step-description">Nuestro equipo especializado evalúa tu perfil crediticio y capacidad de pago para ofrecerte las mejores condiciones.</p>
                    <div class="step-details">
                        <ul class="step-list">
                            <li>Verificación de información</li>
                            <li>Análisis de historial crediticio</li>
                            <li>Evaluación de capacidad de pago</li>
                        </ul>
                        <div class="step-time">
                            <i class="fas fa-clock"></i>
                            <span>2-4 horas</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="process-step" data-step="3">
                <div class="step-number">3</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="step-title">Pre-Aprobación</h3>
                    <p class="step-description">Recibes tu pre-aprobación con el monto, tasa y condiciones personalizadas para tu perfil.</p>
                    <div class="step-details">
                        <ul class="step-list">
                            <li>Monto pre-aprobado</li>
                            <li>Tasa de interés personalizada</li>
                            <li>Plazo y mensualidad</li>
                        </ul>
                        <div class="step-time">
                            <i class="fas fa-clock"></i>
                            <span>24 horas</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="process-step" data-step="4">
                <div class="step-number">4</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3 class="step-title">Selección del Vehículo</h3>
                    <p class="step-description">Elige tu vehículo ideal de nuestro amplio catálogo o del concesionario de tu preferencia.</p>
                    <div class="step-details">
                        <ul class="step-list">
                            <li>Catálogo de vehículos disponibles</li>
                            <li>Inspección y verificación</li>
                            <li>Documentación del vehículo</li>
                        </ul>
                        <div class="step-time">
                            <i class="fas fa-clock"></i>
                            <span>A tu ritmo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="process-step" data-step="5">
                <div class="step-number">5</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="step-title">Formalización y Entrega</h3>
                    <p class="step-description">Firma del contrato, desembolso del crédito y entrega de tu vehículo. ¡Listo para disfrutar!</p>
                    <div class="step-details">
                        <ul class="step-list">
                            <li>Firma de documentos</li>
                            <li>Desembolso del crédito</li>
                            <li>Entrega del vehículo</li>
                        </ul>
                        <div class="step-time">
                            <i class="fas fa-clock"></i>
                            <span>2-3 horas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Documentos Requeridos -->
<section class="documents-section">
    <div class="container">
        <div class="section-header">
            <h2>Documentos Necesarios</h2>
            <p>Prepara estos documentos para agilizar tu proceso</p>
        </div>

        <div class="documents-categories">
            <div class="doc-category">
                <div class="doc-category-header">
                    <div class="doc-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>Identificación</h3>
                </div>
                <ul class="doc-list">
                    <li><i class="fas fa-id-card"></i> DUI o Pasaporte vigente</li>
                    <li><i class="fas fa-file-alt"></i> NIT (si aplica)</li>
                    <li><i class="fas fa-address-card"></i> Licencia de conducir</li>
                </ul>
            </div>

            <div class="doc-category">
                <div class="doc-category-header">
                    <div class="doc-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3>Ingresos</h3>
                </div>
                <ul class="doc-list">
                    <li><i class="fas fa-receipt"></i> Últimas 3 boletas de pago</li>
                    <li><i class="fas fa-file-invoice"></i> Constancia de trabajo</li>
                    <li><i class="fas fa-chart-line"></i> Estados financieros (independientes)</li>
                </ul>
            </div>

            <div class="doc-category">
                <div class="doc-category-header">
                    <div class="doc-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Domicilio</h3>
                </div>
                <ul class="doc-list">
                    <li><i class="fas fa-file-invoice-dollar"></i> Recibo de servicios básicos</li>
                    <li><i class="fas fa-file-contract"></i> Contrato de arrendamiento</li>
                    <li><i class="fas fa-building"></i> Escritura de propiedad</li>
                </ul>
            </div>

            <div class="doc-category">
                <div class="doc-category-header">
                    <div class="doc-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Referencias</h3>
                </div>
                <ul class="doc-list">
                    <li><i class="fas fa-address-book"></i> 2 referencias personales</li>
                    <li><i class="fas fa-user-tie"></i> 1 referencia comercial</li>
                    <li><i class="fas fa-phone"></i> Datos de contacto verificables</li>
                </ul>
            </div>
        </div>

        <div class="documents-note">
            <i class="fas fa-info-circle"></i>
            <p><strong>Nota:</strong> Los documentos pueden variar según tu perfil y el tipo de financiamiento. Nuestro equipo te informará los documentos específicos que necesitas.</p>
        </div>
    </div>
</section>

<!-- FAQ Proceso -->
<section class="process-faq">
    <div class="container">
        <div class="section-header">
            <h2>Preguntas Frecuentes sobre el Proceso</h2>
            <p>Resolvemos las dudas más comunes</p>
        </div>

        <div class="faq-grid">
            <div class="faq-item">
                <h4>¿Cuánto tiempo toma todo el proceso?</h4>
                <p>Desde la solicitud hasta la entrega del vehículo, el proceso completo toma entre 3 a 7 días hábiles, dependiendo de la complejidad de tu caso.</p>
            </div>

            <div class="faq-item">
                <h4>¿Puedo aplicar si tengo mal historial crediticio?</h4>
                <p>Sí, evaluamos cada caso individualmente. Tenemos programas especiales para personas con historial crediticio limitado o en proceso de mejora.</p>
            </div>

            <div class="faq-item">
                <h4>¿Necesito fiador o aval?</h4>
                <p>Depende de tu perfil crediticio y el monto solicitado. En muchos casos no es necesario, pero puede ayudar a obtener mejores condiciones.</p>
            </div>

            <div class="faq-item">
                <h4>¿Puedo elegir cualquier vehículo?</h4>
                <p>Puedes elegir de nuestro catálogo o de concesionarios aliados. Para vehículos de terceros, realizamos una evaluación previa.</p>
            </div>

            <div class="faq-item">
                <h4>¿Qué pasa si me rechazan la solicitud?</h4>
                <p>Te proporcionamos un reporte detallado con las razones y recomendaciones para mejorar tu perfil y aplicar nuevamente en el futuro.</p>
            </div>

            <div class="faq-item">
                <h4>¿Hay cargos por el trámite?</h4>
                <p>La evaluación y pre-aprobación son completamente gratuitas. Los únicos costos son los gastos notariales y de formalización.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="process-cta">
    <div class="container">
        <div class="cta-content">
            <h2>¿Listo para Comenzar?</h2>
            <p>Inicia tu proceso de pre-aprobación ahora y obtén tu respuesta en 24 horas</p>
            <div class="cta-actions">
                <button class="btn btn--primary btn--lg" onclick="scrollToSection('pre-aprobacion')">
                    <i class="fas fa-rocket"></i>
                    Iniciar Pre-Aprobación
                </button>
                <a href="tel:+18004567890" class="btn btn--outline btn--lg">
                    <i class="fas fa-phone"></i>
                    Hablar con un Asesor
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación del timeline al hacer scroll
    const processSteps = document.querySelectorAll('.process-step');

    function animateSteps() {
        const windowHeight = window.innerHeight;

        processSteps.forEach((step, index) => {
            const stepTop = step.getBoundingClientRect().top;

            if (stepTop < windowHeight * 0.8) {
                setTimeout(() => {
                    step.classList.add('animated');
                }, index * 200);
            }
        });
    }

    // Ejecutar al cargar y al hacer scroll
    animateSteps();
    window.addEventListener('scroll', animateSteps);

    // Interacción con los pasos
    processSteps.forEach(step => {
        step.addEventListener('click', function() {
            // Remover active de todos
            processSteps.forEach(s => s.classList.remove('active'));
            // Agregar active al clickeado
            this.classList.add('active');
        });
    });
});
</script>

<style>
.process-step {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.process-step.animated {
    opacity: 1;
    transform: translateY(0);
}

.process-step.active {
    transform: scale(1.05);
}
</style>

<?= $this->endSection() ?>