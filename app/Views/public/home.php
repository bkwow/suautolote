<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="inicio" class="hero">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <span>15 años de experiencia</span>
                </div>
                <h1 class="hero-title">
                    Tu Sueño Automotriz,<br>
                    <span class="text-primary">Nuestra Realidad</span>
                </h1>
                <p class="hero-subtitle">
                    Financia tu vehículo nuevo o usado con las mejores condiciones del mercado.
                    Aprobación en 24 horas y tasas desde 8.9% anual.
                </p>

                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">25,000+</div>
                        <div class="stat-label">Vehículos Financiados</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">12,500+</div>
                        <div class="stat-label">Clientes Satisfechos</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24h</div>
                        <div class="stat-label">Aprobación Rápida</div>
                    </div>
                </div>

                <div class="hero-actions">
                    <button class="btn btn--primary btn--lg" onclick="scrollToSection('pre-aprobacion')">
                        <i class="fas fa-check-circle"></i>
                        Solicitar Pre-Aprobación
                    </button>
                    <button class="btn btn--outline btn--lg" onclick="scrollToSection('catalogo')">
                        <i class="fas fa-car"></i>
                        Ver Catálogo
                    </button>
                </div>
            </div>

            <div class="hero-form">
                <div class="form-card">
                    <h3>Pre-Aprobación Rápida</h3>
                    <p>Recibe tu respuesta en minutos</p>

                    <form id="preApprovalForm" class="quick-form">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Nombre completo" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" class="form-control" placeholder="Teléfono" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Correo electrónico" required>
                        </div>
                        <div class="form-group">
                            <select class="form-control" required>
                                <option value="">Ingresos mensuales</option>
                                <option value="10000-20000">$10,000 - $20,000</option>
                                <option value="20000-35000">$20,000 - $35,000</option>
                                <option value="35000-50000">$35,000 - $50,000</option>
                                <option value="50000+">Más de $50,000</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn--primary btn--full-width">
                            Solicitar Ahora
                        </button>
                    </form>

                    <div class="trust-badges">
                        <div class="badge-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>100% Seguro</span>
                        </div>
                        <div class="badge-item">
                            <i class="fas fa-clock"></i>
                            <span>Respuesta Inmediata</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Servicios -->
<section id="servicios" class="services">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Nuestros Servicios</div>
            <h2 class="section-title">Soluciones de Financiamiento para Cada Necesidad</h2>
            <p class="section-subtitle">
                Ofrecemos una amplia gama de productos financieros diseñados para hacer realidad tu sueño automotriz
            </p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="service-title">Vehículos Nuevos</h3>
                <p class="service-description">Financiamiento hasta del 90% del valor comercial con las mejores tasas del mercado</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Tasa desde 8.9% anual</li>
                    <li><i class="fas fa-check"></i> Hasta 72 meses de plazo</li>
                    <li><i class="fas fa-check"></i> Enganche desde 10%</li>
                </ul>
                <button class="btn btn--outline service-btn">Más información</button>
            </div>

            <div class="service-card featured">
                <div class="service-badge">Más Popular</div>
                <div class="service-icon">
                    <i class="fas fa-car-alt"></i>
                </div>
                <h3 class="service-title">Vehículos Usados</h3>
                <p class="service-description">La forma más fácil y segura de comprar tu auto seminuevo con financiamiento garantizado</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Vehículos verificados</li>
                    <li><i class="fas fa-check"></i> Tasa desde 12.5%</li>
                    <li><i class="fas fa-check"></i> Hasta 60 meses</li>
                </ul>
                <button class="btn btn--primary service-btn">Solicitar Ahora</button>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <h3 class="service-title">Refinanciamiento</h3>
                <p class="service-description">Mejora las condiciones de tu crédito actual y reduce tus mensualidades</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Tasas más bajas</li>
                    <li><i class="fas fa-check"></i> Plazos extendidos</li>
                    <li><i class="fas fa-check"></i> Sin penalizaciones</li>
                </ul>
                <button class="btn btn--outline service-btn">Consultar</button>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="service-title">Renting Corporativo</h3>
                <p class="service-description">Soluciones de movilidad para empresas con beneficios fiscales incluidos</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Todo incluido</li>
                    <li><i class="fas fa-check"></i> Beneficios fiscales</li>
                    <li><i class="fas fa-check"></i> Mantenimiento cubierto</li>
                </ul>
                <button class="btn btn--outline service-btn">Para empresas</button>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3 class="service-title">CrediAuto</h3>
                <p class="service-description">Préstamos sobre tu vehículo usado, sigues manejándolo mientras pagas</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Hasta $500,000</li>
                    <li><i class="fas fa-check"></i> Aprobación rápida</li>
                    <li><i class="fas fa-check"></i> Sin cambio de propietario</li>
                </ul>
                <button class="btn btn--outline service-btn">Cotizar</button>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="service-title">Seguros Integrados</h3>
                <p class="service-description">Protección completa para tu inversión con las mejores aseguradoras del país</p>
                <ul class="service-benefits">
                    <li><i class="fas fa-check"></i> Cobertura amplia</li>
                    <li><i class="fas fa-check"></i> Precios preferenciales</li>
                    <li><i class="fas fa-check"></i> Servicio integral</li>
                </ul>
                <button class="btn btn--outline service-btn">Ver seguros</button>
            </div>
        </div>
    </div>
</section>

<!-- Catálogo de Vehículos -->
<section id="catalogo" class="catalog">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Inventario Disponible</div>
            <h2 class="section-title">Encuentra tu Vehículo Ideal</h2>
            <p class="section-subtitle">
                Explora nuestro catálogo de vehículos nuevos y seminuevos con financiamiento pre-aprobado
            </p>
        </div>

        <div class="catalog-filters">
            <div class="filter-group">
                <select class="form-control" id="marcaFilter">
                    <option value="">Todas las marcas</option>
                </select>
            </div>
            <div class="filter-group">
                <select class="form-control" id="categoriaFilter">
                    <option value="">Todas las categorías</option>
                    <option value="Sedan">Sedan</option>
                    <option value="SUV">SUV</option>
                    <option value="Hatchback">Hatchback</option>
                </select>
            </div>
            <div class="filter-group">
                <select class="form-control" id="precioFilter">
                    <option value="">Todos los precios</option>
                    <option value="0-300000">Menos de $300,000</option>
                    <option value="300000-400000">$300,000 - $400,000</option>
                    <option value="400000-500000">$400,000 - $500,000</option>
                    <option value="500000+">Más de $500,000</option>
                </select>
            </div>
            <button class="btn btn--secondary" id="clearFilters">
                <i class="fas fa-times"></i>
                Limpiar filtros
            </button>
        </div>

        <div class="vehicles-grid" id="vehiclesGrid">
            <!-- Vehículos se cargan dinámicamente -->
        </div>

        <div class="catalog-cta">
            <button class="btn btn--primary btn--lg" onclick="scrollToSection('contacto')">
                Ver Todo el Inventario
            </button>
        </div>
    </div>
</section>

<!-- Calculadora de Crédito -->
<section id="calculadora" class="calculator">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Herramienta Gratuita</div>
            <h2 class="section-title">Calcula tu Mensualidad</h2>
            <p class="section-subtitle">
                Estima tu pago mensual y compara diferentes opciones de financiamiento
            </p>
        </div>

        <div class="calculator-container">
            <div class="calculator-form">
                <div class="calc-group">
                    <label class="calc-label">Precio del Vehículo</label>
                    <div class="calc-input-group">
                        <span class="calc-prefix">$</span>
                        <input type="number" id="vehiclePrice" class="calc-input" value="350000" min="100000" max="1000000" step="10000">
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">Enganche: <span id="downPaymentAmount">$70,000</span></label>
                    <input type="range" id="downPayment" class="calc-range" min="10000" max="200000" value="70000" step="5000">
                    <div class="calc-range-labels">
                        <span>$10,000</span>
                        <span>$200,000</span>
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">Plazo: <span id="termMonths">48 meses</span></label>
                    <input type="range" id="term" class="calc-range" min="12" max="72" value="48" step="12">
                    <div class="calc-range-labels">
                        <span>12 meses</span>
                        <span>72 meses</span>
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">Tasa de Interés: <span id="interestRateValue">12%</span></label>
                    <input type="range" id="interestRate" class="calc-range" min="8" max="20" value="12" step="0.5">
                    <div class="calc-range-labels">
                        <span>8%</span>
                        <span>20%</span>
                    </div>
                </div>
            </div>

            <div class="calculator-results">
                <div class="result-card">
                    <h3>Resultado de tu Simulación</h3>

                    <div class="result-grid">
                        <div class="result-item">
                            <div class="result-label">Monto a financiar</div>
                            <div class="result-value" id="loanAmount">$280,000</div>
                        </div>
                        <div class="result-item highlight">
                            <div class="result-label">Pago mensual</div>
                            <div class="result-value primary" id="monthlyPayment">$7,350</div>
                        </div>
                        <div class="result-item">
                            <div class="result-label">Total a pagar</div>
                            <div class="result-value" id="totalPayment">$422,800</div>
                        </div>
                        <div class="result-item">
                            <div class="result-label">Total de intereses</div>
                            <div class="result-value" id="totalInterest">$72,800</div>
                        </div>
                    </div>

                    <button class="btn btn--primary btn--full-width calc-cta">
                        <i class="fas fa-paper-plane"></i>
                        Solicitar esta Cotización
                    </button>

                    <div class="calc-disclaimer">
                        <i class="fas fa-info-circle"></i>
                        <span>Cálculo estimativo. Tasa y condiciones sujetas a aprobación crediticia.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proceso de Financiamiento -->
<section id="proceso" class="process">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Proceso Simple</div>
            <h2 class="section-title">Cómo Funciona Nuestro Proceso</h2>
            <p class="section-subtitle">
                En solo 5 sencillos pasos tendrás tu vehículo financiado y listo para disfrutar
            </p>
        </div>

        <div class="process-timeline">
            <div class="process-step">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3 class="step-title">Pre-Aprobación</h3>
                <p class="step-description">Completa el formulario en línea en solo 2 minutos</p>
                <div class="step-time">2 minutos</div>
            </div>

            <div class="process-step">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="step-title">Revisión de Documentos</h3>
                <p class="step-description">Nuestros asesores verifican tu información</p>
                <div class="step-time">24 horas</div>
            </div>

            <div class="process-step">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="step-title">Aprobación Final</h3>
                <p class="step-description">Recibe la confirmación de tu crédito autorizado</p>
                <div class="step-time">48 horas</div>
            </div>

            <div class="process-step">
                <div class="step-number">4</div>
                <div class="step-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="step-title">Elección del Vehículo</h3>
                <p class="step-description">Selecciona tu auto ideal de nuestro inventario</p>
                <div class="step-time">A tu ritmo</div>
            </div>

            <div class="process-step">
                <div class="step-number">5</div>
                <div class="step-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="step-title">Entrega</h3>
                <p class="step-description">Recibe tu auto en concesionario o a domicilio</p>
                <div class="step-time">Mismo día</div>
            </div>
        </div>

        <div class="process-cta">
            <button class="btn btn--primary btn--lg" onclick="scrollToSection('pre-aprobacion')">
                <i class="fas fa-rocket"></i>
                Comenzar Proceso Ahora
            </button>
        </div>
    </div>
</section>

<!-- Beneficios -->
<section class="benefits">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Ventajas Exclusivas</div>
            <h2 class="section-title">¿Por Qué Elegir AutoFinance Pro?</h2>
            <p class="section-subtitle">
                Somos líderes en financiamiento automotriz con beneficios únicos para nuestros clientes
            </p>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <h3 class="benefit-title">Aprobación Rápida</h3>
                <p class="benefit-description">Respuesta en máximo 24 horas</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <h3 class="benefit-title">Tasas Competitivas</h3>
                <p class="benefit-description">Las mejores tasas del mercado garantizadas</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3 class="benefit-title">Planes Flexibles</h3>
                <p class="benefit-description">Plazos y condiciones que se adaptan a ti</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <h3 class="benefit-title">Sin Penalizaciones</h3>
                <p class="benefit-description">Paga anticipado sin cargos adicionales</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3 class="benefit-title">Asesoría Personalizada</h3>
                <p class="benefit-description">Expertos te acompañan en todo el proceso</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-network-wired"></i>
                </div>
                <h3 class="benefit-title">Red de Aliados</h3>
                <p class="benefit-description">Más de 200 concesionarios en todo el país</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonios -->
<section id="testimonios" class="testimonials">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Clientes Satisfechos</div>
            <h2 class="section-title">Lo que Dicen Nuestros Clientes</h2>
            <p class="section-subtitle">
                Miles de personas han cumplido su sueño automotriz con nosotros
            </p>
        </div>

        <div class="testimonials-slider" id="testimonialsSlider">
            <div class="testimonial-card">
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "Excelente servicio, me aprobaron el crédito en menos de 24 horas y pude estrenar mi Corolla. El proceso fue súper fácil y transparente."
                    </p>
                    <div class="testimonial-vehicle">Toyota Corolla 2023</div>
                </div>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b47c?w=80&h=80&fit=crop&crop=face" alt="María González" class="author-avatar">
                    <div class="author-info">
                        <div class="author-name">María González</div>
                        <div class="author-role">Profesora</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "La calculadora en línea me ayudó mucho a planear mi compra. Las mensualidades quedaron exactamente como calculé y sin sorpresas."
                    </p>
                    <div class="testimonial-vehicle">Volkswagen Jetta 2023</div>
                </div>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face" alt="Carlos Mendoza" class="author-avatar">
                    <div class="author-info">
                        <div class="author-name">Carlos Mendoza</div>
                        <div class="author-role">Ingeniero</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "AutoFinance Pro me ofreció la mejor tasa del mercado. Refinancié mi auto anterior y ahora pago $2,000 menos al mes."
                    </p>
                    <div class="testimonial-vehicle">Mazda CX-5 2023</div>
                </div>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&h=80&fit=crop&crop=face" alt="Ana Rodríguez" class="author-avatar">
                    <div class="author-info">
                        <div class="author-name">Ana Rodríguez</div>
                        <div class="author-role">Empresaria</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-content">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "El proceso 100% digital me convenció. Pude hacer todo desde mi casa y me entregaron el auto en mi oficina. Increíble servicio."
                    </p>
                    <div class="testimonial-vehicle">Ford Escape 2023</div>
                </div>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" alt="Roberto Silva" class="author-avatar">
                    <div class="author-info">
                        <div class="author-name">Roberto Silva</div>
                        <div class="author-role">Contador</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="testimonials-controls">
            <button class="testimonial-btn prev" id="prevTestimonial">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="testimonials-dots" id="testimonialsDots">
                <button class="dot active" data-slide="0"></button>
                <button class="dot" data-slide="1"></button>
                <button class="dot" data-slide="2"></button>
                <button class="dot" data-slide="3"></button>
            </div>
            <button class="testimonial-btn next" id="nextTestimonial">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- Formulario de Contacto / Pre-aprobación -->
<section id="pre-aprobacion" class="contact">
    <div class="container">
        <div class="contact-container">
            <div class="contact-info">
                <div class="section-badge">Contacto</div>
                <h2 class="section-title">Inicia tu Pre-Aprobación</h2>
                <p class="section-subtitle">
                    Completa nuestro formulario y recibe una respuesta personalizada en menos de 24 horas
                </p>

                <div class="contact-features">
                    <div class="feature-item">
                        <i class="fas fa-shield-check"></i>
                        <div>
                            <h4>Información Segura</h4>
                            <p>Tus datos están protegidos con encriptación de nivel bancario</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Respuesta Rápida</h4>
                            <p>Recibirás una llamada de nuestro equipo en las próximas horas</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-user-tie"></i>
                        <div>
                            <h4>Asesor Especializado</h4>
                            <p>Un experto te acompañará durante todo el proceso</p>
                        </div>
                    </div>
                </div>

                <div class="contact-methods">
                    <a href="tel:+18004567890" class="contact-method">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span>Llámanos</span>
                            <strong>+1 800-456-7890</strong>
                        </div>
                    </a>
                    <a href="https://wa.me/+18004567890" target="_blank" class="contact-method">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <span>WhatsApp</span>
                            <strong>Chat directo</strong>
                        </div>
                    </a>
                </div>
            </div>

            <div class="contact-form">
                <form id="contactForm" class="form-steps">
                    <!-- Paso 1: Información Personal -->
                    <div class="step-content active" data-step="1">
                        <h3>Información Personal</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nombre completo *</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" name="telefono" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Correo electrónico *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Edad *</label>
                            <select class="form-control" name="edad" required>
                                <option value="">Selecciona tu edad</option>
                                <option value="18-25">18-25 años</option>
                                <option value="26-35">26-35 años</option>
                                <option value="36-45">36-45 años</option>
                                <option value="46-55">46-55 años</option>
                                <option value="56+">56+ años</option>
                            </select>
                        </div>
                    </div>

                    <!-- Paso 2: Información Laboral -->
                    <div class="step-content" data-step="2">
                        <h3>Información Laboral</h3>
                        <div class="form-group">
                            <label class="form-label">Ocupación *</label>
                            <select class="form-control" name="ocupacion" required>
                                <option value="">Selecciona tu ocupación</option>
                                <option value="empleado">Empleado</option>
                                <option value="independiente">Trabajador Independiente</option>
                                <option value="empresario">Empresario</option>
                                <option value="jubilado">Jubilado</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ingresos mensuales *</label>
                            <select class="form-control" name="ingresos" required>
                                <option value="">Selecciona tu rango de ingresos</option>
                                <option value="10000-20000">$10,000 - $20,000</option>
                                <option value="20000-35000">$20,000 - $35,000</option>
                                <option value="35000-50000">$35,000 - $50,000</option>
                                <option value="50000-75000">$50,000 - $75,000</option>
                                <option value="75000+">Más de $75,000</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tiempo en empleo actual</label>
                            <select class="form-control" name="tiempo_empleo">
                                <option value="">Selecciona</option>
                                <option value="menos-1">Menos de 1 año</option>
                                <option value="1-3">1-3 años</option>
                                <option value="3-5">3-5 años</option>
                                <option value="5+">Más de 5 años</option>
                            </select>
                        </div>
                    </div>

                    <!-- Paso 3: Vehículo de Interés -->
                    <div class="step-content" data-step="3">
                        <h3>Vehículo de Interés</h3>
                        <div class="form-group">
                            <label class="form-label">Tipo de vehículo *</label>
                            <select class="form-control" name="tipo_vehiculo" required>
                                <option value="">Selecciona el tipo</option>
                                <option value="nuevo">Vehículo Nuevo</option>
                                <option value="usado">Vehículo Usado</option>
                                <option value="ambos">Ambos me interesan</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Marca preferida</label>
                                <select class="form-control" name="marca_preferida">
                                    <option value="">Sin preferencia</option>
                                    <option value="Toyota">Toyota</option>
                                    <option value="Nissan">Nissan</option>
                                    <option value="Volkswagen">Volkswagen</option>
                                    <option value="Ford">Ford</option>
                                    <option value="Chevrolet">Chevrolet</option>
                                    <option value="Mazda">Mazda</option>
                                    <option value="Hyundai">Hyundai</option>
                                    <option value="Kia">Kia</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Presupuesto aproximado</label>
                                <select class="form-control" name="presupuesto">
                                    <option value="">Selecciona tu presupuesto</option>
                                    <option value="200000-300000">$200,000 - $300,000</option>
                                    <option value="300000-400000">$300,000 - $400,000</option>
                                    <option value="400000-500000">$400,000 - $500,000</option>
                                    <option value="500000+">Más de $500,000</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4: Condiciones de Crédito -->
                    <div class="step-content" data-step="4">
                        <h3>Condiciones Deseadas</h3>
                        <div class="form-group">
                            <label class="form-label">¿Cuánto puedes dar de enganche?</label>
                            <select class="form-control" name="enganche">
                                <option value="">Selecciona el monto</option>
                                <option value="0-50000">$0 - $50,000</option>
                                <option value="50000-100000">$50,000 - $100,000</option>
                                <option value="100000-150000">$100,000 - $150,000</option>
                                <option value="150000+">Más de $150,000</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Plazo preferido</label>
                            <select class="form-control" name="plazo">
                                <option value="">Selecciona el plazo</option>
                                <option value="24">24 meses</option>
                                <option value="36">36 meses</option>
                                <option value="48">48 meses</option>
                                <option value="60">60 meses</option>
                                <option value="72">72 meses</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">¿Cuándo te gustaría tener el vehículo?</label>
                            <select class="form-control" name="urgencia">
                                <option value="">Selecciona el tiempo</option>
                                <option value="inmediato">Lo antes posible</option>
                                <option value="1-mes">En el próximo mes</option>
                                <option value="3-meses">En los próximos 3 meses</option>
                                <option value="flexible">Soy flexible</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Comentarios adicionales</label>
                            <textarea class="form-control" name="comentarios" rows="3" placeholder="Cuéntanos algo más que pueda ayudarnos..."></textarea>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="form-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <div class="progress-text">
                            <span id="currentStep">1</span> de 4
                        </div>
                    </div>

                    <!-- Form Navigation -->
                    <div class="form-navigation">
                        <button type="button" class="btn btn--outline" id="prevStep" style="display: none;">
                            <i class="fas fa-arrow-left"></i>
                            Anterior
                        </button>
                        <button type="button" class="btn btn--primary" id="nextStep">
                            Siguiente
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="btn btn--primary" id="submitForm" style="display: none;">
                            <i class="fas fa-paper-plane"></i>
                            Enviar Solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">Preguntas Frecuentes</div>
            <h2 class="section-title">Resolvemos tus Dudas</h2>
            <p class="section-subtitle">
                Encuentra respuestas a las preguntas más comunes sobre nuestros servicios de financiamiento
            </p>
        </div>

        <div class="faq-container">
            <div class="faq-item">
                <button class="faq-question">
                    <span>¿Qué documentos necesito para solicitar un crédito?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Necesitas identificación oficial, comprobantes de ingresos de los últimos 3 meses, comprobante de domicilio no mayor a 3 meses y referencias personales.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <span>¿Cuál es el enganche mínimo requerido?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>El enganche mínimo varía según el vehículo y tu perfil crediticio, pero generalmente es desde el 10% del valor del auto para vehículos nuevos.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <span>¿Puedo hacer pagos anticipados sin penalizaciones?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Sí, puedes hacer pagos anticipados o liquidar tu crédito completamente sin ningún cargo adicional o penalización.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <span>¿Qué pasa si tengo mal historial crediticio?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Evaluamos cada caso individualmente. Tenemos programas especiales para personas con historial crediticio limitado o en proceso de mejora.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    <span>¿El seguro está incluido en el financiamiento?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Sí, ofrecemos paquetes que incluyen el seguro con cobertura amplia a precios preferenciales como parte del financiamiento.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>