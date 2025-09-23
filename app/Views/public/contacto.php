<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-contact">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Contacto</h1>
            <p class="hero-subtitle">Estamos aquí para ayudarte con tu financiamiento automotriz</p>
        </div>
    </div>
</section>

<!-- Información de Contacto y Formulario -->
<section class="contact-main">
    <div class="container">
        <div class="contact-wrapper">
            <!-- Información de Contacto -->
            <div class="contact-info-section">
                <div class="section-header">
                    <h2>Información de Contacto</h2>
                    <p>Múltiples formas de comunicarte con nosotros</p>
                </div>

                <div class="contact-methods">
                    <div class="contact-method-card">
                        <div class="method-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="method-info">
                            <h4>Teléfono</h4>
                            <p><a href="tel:+50325551234">+503 2555-1234</a></p>
                            <span class="method-hours">Lunes a Viernes: 8:00 AM - 6:00 PM<br>Sábados: 8:00 AM - 2:00 PM</span>
                        </div>
                    </div>

                    <div class="contact-method-card">
                        <div class="method-icon whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="method-info">
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/50375551234" target="_blank">+503 7555-1234</a></p>
                            <span class="method-hours">Disponible 24/7<br>Respuesta inmediata</span>
                        </div>
                    </div>

                    <div class="contact-method-card">
                        <div class="method-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="method-info">
                            <h4>Correo Electrónico</h4>
                            <p><a href="mailto:info@suautolote.com">info@suautolote.com</a></p>
                            <span class="method-hours">Respuesta en menos de 24 horas<br>Lunes a Viernes</span>
                        </div>
                    </div>

                    <div class="contact-method-card">
                        <div class="method-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="method-info">
                            <h4>Oficina Principal</h4>
                            <p>Col. Escalón, Pasaje Los Pinos #123<br>San Salvador, El Salvador</p>
                            <span class="method-hours">Lunes a Viernes: 8:00 AM - 6:00 PM<br>Sábados: 8:00 AM - 2:00 PM</span>
                        </div>
                    </div>
                </div>

                <!-- Horarios Extendidos -->
                <div class="extended-hours">
                    <h3>Horarios de Atención</h3>
                    <div class="hours-grid">
                        <div class="hours-item">
                            <span class="day">Lunes - Viernes</span>
                            <span class="time">8:00 AM - 6:00 PM</span>
                        </div>
                        <div class="hours-item">
                            <span class="day">Sábados</span>
                            <span class="time">8:00 AM - 2:00 PM</span>
                        </div>
                        <div class="hours-item">
                            <span class="day">Domingos</span>
                            <span class="time">Cerrado</span>
                        </div>
                        <div class="hours-item special">
                            <span class="day">WhatsApp</span>
                            <span class="time">24/7</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulario de Contacto -->
            <div class="contact-form-section">
                <div class="form-header">
                    <h2>Envíanos un Mensaje</h2>
                    <p>Te contactaremos en las próximas horas</p>
                </div>

                <form id="contactForm" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Teléfono *</label>
                            <input type="tel" name="telefono" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Correo Electrónico *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tipo de Consulta *</label>
                        <select name="tipo_consulta" class="form-control" required>
                            <option value="">Selecciona el tipo</option>
                            <option value="financiamiento">Solicitar Financiamiento</option>
                            <option value="refinanciamiento">Refinanciamiento</option>
                            <option value="informacion_general">Información General</option>
                            <option value="soporte_cliente">Soporte al Cliente</option>
                            <option value="reclamo">Reclamo o Sugerencia</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mensaje *</label>
                        <textarea name="mensaje" class="form-control" rows="5" placeholder="Cuéntanos en qué podemos ayudarte..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">¿Cómo prefieres que te contactemos?</label>
                        <div class="checkbox-group">
                            <label class="checkbox-item">
                                <input type="checkbox" name="contacto_telefono" value="1">
                                <span class="checkmark"></span>
                                Llamada telefónica
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="contacto_whatsapp" value="1">
                                <span class="checkmark"></span>
                                WhatsApp
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="contacto_email" value="1" checked>
                                <span class="checkmark"></span>
                                Correo electrónico
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Horario Preferido para Contacto</label>
                        <select name="horario_preferido" class="form-control">
                            <option value="">Sin preferencia</option>
                            <option value="manana">Mañana (8:00 AM - 12:00 PM)</option>
                            <option value="tarde">Tarde (12:00 PM - 6:00 PM)</option>
                            <option value="cualquier_momento">Cualquier momento</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn--primary btn--full-width">
                            <i class="fas fa-paper-plane"></i>
                            Enviar Mensaje
                        </button>
                    </div>

                    <div class="form-disclaimer">
                        <i class="fas fa-shield-alt"></i>
                        <span>Tus datos están protegidos y no serán compartidos con terceros.</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Mapa y Ubicaciones -->
<section class="locations-section">
    <div class="container">
        <div class="section-header">
            <h2>Nuestras Ubicaciones</h2>
            <p>Encuéntranos en nuestras oficinas</p>
        </div>

        <div class="locations-grid">
            <div class="location-card">
                <div class="location-header">
                    <h3>Oficina Principal</h3>
                    <div class="location-badge">Principal</div>
                </div>
                <div class="location-info">
                    <div class="location-address">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Col. Escalón, Pasaje Los Pinos #123<br>San Salvador, El Salvador</span>
                    </div>
                    <div class="location-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+503 2555-1234</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp"></i>
                            <span>+503 7555-1234</span>
                        </div>
                    </div>
                    <div class="location-hours">
                        <h4>Horarios:</h4>
                        <p>Lunes - Viernes: 8:00 AM - 6:00 PM<br>Sábados: 8:00 AM - 2:00 PM</p>
                    </div>
                </div>
                <div class="location-actions">
                    <a href="https://maps.google.com" target="_blank" class="btn btn--outline btn--sm">
                        <i class="fas fa-directions"></i>
                        Cómo llegar
                    </a>
                </div>
            </div>

            <div class="location-card">
                <div class="location-header">
                    <h3>Sucursal Santa Ana</h3>
                    <div class="location-badge">Sucursal</div>
                </div>
                <div class="location-info">
                    <div class="location-address">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Centro Comercial Metrocentro<br>Santa Ana, El Salvador</span>
                    </div>
                    <div class="location-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+503 2555-5678</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp"></i>
                            <span>+503 7555-5678</span>
                        </div>
                    </div>
                    <div class="location-hours">
                        <h4>Horarios:</h4>
                        <p>Lunes - Viernes: 9:00 AM - 5:00 PM<br>Sábados: 9:00 AM - 1:00 PM</p>
                    </div>
                </div>
                <div class="location-actions">
                    <a href="https://maps.google.com" target="_blank" class="btn btn--outline btn--sm">
                        <i class="fas fa-directions"></i>
                        Cómo llegar
                    </a>
                </div>
            </div>

            <div class="location-card">
                <div class="location-header">
                    <h3>Sucursal La Libertad</h3>
                    <div class="location-badge">Sucursal</div>
                </div>
                <div class="location-info">
                    <div class="location-address">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Centro La Libertad<br>Puerto de La Libertad, El Salvador</span>
                    </div>
                    <div class="location-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+503 2555-9012</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp"></i>
                            <span>+503 7555-9012</span>
                        </div>
                    </div>
                    <div class="location-hours">
                        <h4>Horarios:</h4>
                        <p>Lunes - Viernes: 8:30 AM - 4:30 PM<br>Sábados: 8:30 AM - 12:30 PM</p>
                    </div>
                </div>
                <div class="location-actions">
                    <a href="https://maps.google.com" target="_blank" class="btn btn--outline btn--sm">
                        <i class="fas fa-directions"></i>
                        Cómo llegar
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Rápidas -->
<section class="quick-faq">
    <div class="container">
        <div class="section-header">
            <h2>Preguntas Frecuentes</h2>
            <p>Respuestas rápidas a consultas comunes</p>
        </div>

        <div class="faq-grid">
            <div class="faq-item">
                <h4>¿Cuánto tiempo toma la respuesta?</h4>
                <p>Respondemos consultas por correo en menos de 24 horas y por WhatsApp de forma inmediata durante horario laboral.</p>
            </div>

            <div class="faq-item">
                <h4>¿Puedo visitarlos sin cita?</h4>
                <p>Sí, pero recomendamos agendar una cita para garantizar que un asesor especializado te atienda sin esperas.</p>
            </div>

            <div class="faq-item">
                <h4>¿Qué documentos debo llevar?</h4>
                <p>Para una primera consulta solo necesitas tu DUI. Para el proceso completo te orientaremos sobre todos los documentos.</p>
            </div>

            <div class="faq-item">
                <h4>¿Tienen financiamiento para extranjeros?</h4>
                <p>Sí, tenemos programas especiales para residentes extranjeros con documentación en regla.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="contact-cta">
    <div class="container">
        <div class="cta-content">
            <h2>¿Prefieres Hablar Directamente?</h2>
            <p>Nuestros asesores están listos para ayudarte</p>
            <div class="cta-actions">
                <a href="tel:+50325551234" class="btn btn--primary btn--lg">
                    <i class="fas fa-phone"></i>
                    Llamar Ahora
                </a>
                <a href="https://wa.me/50375551234" target="_blank" class="btn btn--success btn--lg">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Simulación de envío de formulario
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        // Cambiar texto del botón
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        submitBtn.disabled = true;

        // Simular envío (3 segundos)
        setTimeout(() => {
            // Mostrar mensaje de éxito
            showSuccessMessage();

            // Resetear formulario
            contactForm.reset();

            // Restaurar botón
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 3000);
    });

    function showSuccessMessage() {
        // Crear mensaje de éxito
        const successMessage = document.createElement('div');
        successMessage.className = 'success-message';
        successMessage.innerHTML = `
            <div class="success-content">
                <i class="fas fa-check-circle"></i>
                <h3>¡Mensaje Enviado Exitosamente!</h3>
                <p>Hemos recibido tu consulta. Te contactaremos en las próximas horas.</p>
                <button onclick="this.parentElement.parentElement.remove()" class="btn btn--primary btn--sm">
                    Entendido
                </button>
            </div>
        `;

        // Agregar estilos
        successMessage.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        `;

        const successContent = successMessage.querySelector('.success-content');
        successContent.style.cssText = `
            background: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        `;

        document.body.appendChild(successMessage);
    }

    // Animación de las tarjetas al hacer scroll
    const cards = document.querySelectorAll('.contact-method-card, .location-card');

    function animateCards() {
        cards.forEach((card, index) => {
            const cardTop = card.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (cardTop < windowHeight * 0.8) {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    }

    // Inicializar estilos de las tarjetas
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
    });

    animateCards();
    window.addEventListener('scroll', animateCards);
});
</script>

<?= $this->endSection() ?>