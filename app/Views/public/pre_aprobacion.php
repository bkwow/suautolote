<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-preapproval">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Pre-Aprobación de Crédito</h1>
            <p class="hero-subtitle">Obtén tu pre-aprobación en línea y recibe respuesta en 24 horas</p>
            <div class="hero-benefits">
                <div class="benefit-item">
                    <i class="fas fa-clock"></i>
                    <span>Respuesta en 24hrs</span>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>100% Seguro</span>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-ban"></i>
                    <span>Sin Compromiso</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Formulario de Pre-aprobación -->
<section class="preapproval-form-section">
    <div class="container">
        <div class="form-wrapper">
            <div class="form-progress-container">
                <div class="progress-header">
                    <h2>Solicitud de Pre-Aprobación</h2>
                    <p>Completa los siguientes pasos para obtener tu pre-aprobación</p>
                </div>

                <div class="progress-bar">
                    <div class="progress-step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Personal</div>
                    </div>
                    <div class="progress-step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Laboral</div>
                    </div>
                    <div class="progress-step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Vehículo</div>
                    </div>
                    <div class="progress-step" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Confirmación</div>
                    </div>
                </div>
            </div>

            <form id="preapprovalForm" class="preapproval-form">
                <!-- Paso 1: Información Personal -->
                <div class="form-step active" data-step="1">
                    <div class="step-header">
                        <h3>Información Personal</h3>
                        <p>Cuéntanos sobre ti para comenzar tu evaluación</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" class="form-control" required>
                            <div class="form-help">Ingresa tu nombre como aparece en tu DUI</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">DUI *</label>
                            <input type="text" name="dui" class="form-control" placeholder="00000000-0" pattern="[0-9]{8}-[0-9]" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Estado Civil *</label>
                            <select name="estado_civil" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="soltero">Soltero/a</option>
                                <option value="casado">Casado/a</option>
                                <option value="union_libre">Unión Libre</option>
                                <option value="divorciado">Divorciado/a</option>
                                <option value="viudo">Viudo/a</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Teléfono Principal *</label>
                            <input type="tel" name="telefono" class="form-control" placeholder="0000-0000" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Correo Electrónico *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Dirección de Residencia *</label>
                            <textarea name="direccion" class="form-control" rows="2" required></textarea>
                        </div>
                    </div>
                </div>

                <!-- Paso 2: Información Laboral -->
                <div class="form-step" data-step="2">
                    <div class="step-header">
                        <h3>Información Laboral y Financiera</h3>
                        <p>Esta información nos ayuda a evaluar tu capacidad de pago</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Situación Laboral *</label>
                            <select name="situacion_laboral" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="empleado_dependiente">Empleado Dependiente</option>
                                <option value="trabajador_independiente">Trabajador Independiente</option>
                                <option value="empresario">Empresario</option>
                                <option value="profesional_independiente">Profesional Independiente</option>
                                <option value="jubilado">Jubilado/Pensionado</option>
                            </select>
                        </div>

                        <div class="form-group" id="empresa_group">
                            <label class="form-label">Empresa/Lugar de Trabajo</label>
                            <input type="text" name="empresa" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Cargo/Profesión *</label>
                            <input type="text" name="profesion" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tiempo en Empleo Actual *</label>
                            <select name="tiempo_empleo" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="menos_6_meses">Menos de 6 meses</option>
                                <option value="6_meses_1_ano">6 meses a 1 año</option>
                                <option value="1_3_anos">1 a 3 años</option>
                                <option value="3_5_anos">3 a 5 años</option>
                                <option value="mas_5_anos">Más de 5 años</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ingresos Mensuales *</label>
                            <select name="ingresos_mensuales" class="form-control" required>
                                <option value="">Seleccionar rango</option>
                                <option value="365-600">$365 - $600</option>
                                <option value="600-800">$600 - $800</option>
                                <option value="800-1200">$800 - $1,200</option>
                                <option value="1200-1800">$1,200 - $1,800</option>
                                <option value="1800-2500">$1,800 - $2,500</option>
                                <option value="2500+">Más de $2,500</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">¿Tienes otros ingresos?</label>
                            <select name="otros_ingresos" class="form-control">
                                <option value="no">No</option>
                                <option value="si">Sí</option>
                            </select>
                        </div>

                        <div class="form-group full-width" id="otros_ingresos_detalle" style="display: none;">
                            <label class="form-label">Describe otros ingresos</label>
                            <textarea name="detalle_otros_ingresos" class="form-control" rows="2" placeholder="Ej: Alquiler de propiedad, negocio independiente, etc."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Paso 3: Información del Vehículo -->
                <div class="form-step" data-step="3">
                    <div class="step-header">
                        <h3>Vehículo de Interés</h3>
                        <p>Cuéntanos qué tipo de vehículo te interesa</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Tipo de Vehículo *</label>
                            <select name="tipo_vehiculo" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="nuevo">Vehículo Nuevo</option>
                                <option value="seminuevo">Vehículo Seminuevo</option>
                                <option value="ambos">Me interesan ambos</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Marca Preferida</label>
                            <select name="marca_preferida" class="form-control">
                                <option value="">Sin preferencia</option>
                                <option value="Toyota">Toyota</option>
                                <option value="Honda">Honda</option>
                                <option value="Nissan">Nissan</option>
                                <option value="Hyundai">Hyundai</option>
                                <option value="Mazda">Mazda</option>
                                <option value="Ford">Ford</option>
                                <option value="Chevrolet">Chevrolet</option>
                                <option value="Volkswagen">Volkswagen</option>
                                <option value="Kia">Kia</option>
                                <option value="Mitsubishi">Mitsubishi</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Rango de Precio *</label>
                            <select name="rango_precio" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="8000-12000">$8,000 - $12,000</option>
                                <option value="12000-16000">$12,000 - $16,000</option>
                                <option value="16000-20000">$16,000 - $20,000</option>
                                <option value="20000-25000">$20,000 - $25,000</option>
                                <option value="25000-30000">$25,000 - $30,000</option>
                                <option value="30000+">Más de $30,000</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">¿Cuánto puedes dar de enganche? *</label>
                            <select name="enganche" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="0-1000">$0 - $1,000</option>
                                <option value="1000-2000">$1,000 - $2,000</option>
                                <option value="2000-3000">$2,000 - $3,000</option>
                                <option value="3000-5000">$3,000 - $5,000</option>
                                <option value="5000+">Más de $5,000</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Plazo Preferido *</label>
                            <select name="plazo_preferido" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="24">24 meses</option>
                                <option value="36">36 meses</option>
                                <option value="48">48 meses</option>
                                <option value="60">60 meses</option>
                                <option value="72">72 meses</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">¿Cuándo necesitas el vehículo? *</label>
                            <select name="urgencia" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="inmediato">Lo antes posible</option>
                                <option value="1_mes">En el próximo mes</option>
                                <option value="3_meses">En los próximos 3 meses</option>
                                <option value="6_meses">En los próximos 6 meses</option>
                                <option value="solo_consulta">Solo estoy consultando</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Comentarios Adicionales</label>
                            <textarea name="comentarios" class="form-control" rows="3" placeholder="Cuéntanos algo más que consideres importante..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Paso 4: Confirmación -->
                <div class="form-step" data-step="4">
                    <div class="step-header">
                        <h3>Confirmación y Términos</h3>
                        <p>Revisa y confirma tu información antes de enviar</p>
                    </div>

                    <div class="summary-section">
                        <h4>Resumen de tu Solicitud</h4>
                        <div id="formSummary">
                            <!-- Se llena dinámicamente -->
                        </div>
                    </div>

                    <div class="terms-section">
                        <div class="checkbox-group">
                            <label class="checkbox-item">
                                <input type="checkbox" name="acepto_terminos" required>
                                <span class="checkmark"></span>
                                Acepto los <a href="#" target="_blank">términos y condiciones</a> de SuAutoLote *
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="acepto_politica" required>
                                <span class="checkmark"></span>
                                Acepto la <a href="#" target="_blank">política de privacidad</a> y el tratamiento de mis datos *
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="acepto_comunicaciones">
                                <span class="checkmark"></span>
                                Acepto recibir comunicaciones promocionales y ofertas especiales
                            </label>
                        </div>
                    </div>

                    <div class="important-note">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h4>Información Importante:</h4>
                            <ul>
                                <li>Esta pre-aprobación es válida por 30 días</li>
                                <li>Los términos finales pueden variar según la evaluación completa</li>
                                <li>Te contactaremos en las próximas 24 horas</li>
                                <li>No representa una obligación de compra</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Navegación del formulario -->
                <div class="form-navigation">
                    <button type="button" class="btn btn--outline" id="prevBtn" style="display: none;">
                        <i class="fas fa-arrow-left"></i>
                        Anterior
                    </button>
                    <button type="button" class="btn btn--primary" id="nextBtn">
                        Siguiente
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="btn btn--success" id="submitBtn" style="display: none;">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Beneficios de la Pre-aprobación -->
<section class="preapproval-benefits">
    <div class="container">
        <div class="section-header">
            <h2>Beneficios de la Pre-Aprobación</h2>
            <p>¿Por qué solicitar tu pre-aprobación con nosotros?</p>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Proceso Rápido</h3>
                <p>Respuesta en máximo 24 horas, usualmente en pocas horas</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Sin Compromiso</h3>
                <p>No estás obligado a comprar, es solo una evaluación previa</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Mejores Condiciones</h3>
                <p>Con pre-aprobación puedes negociar mejor precio del vehículo</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shield-check"></i>
                </div>
                <h3>Información Segura</h3>
                <p>Tus datos están protegidos con encriptación de nivel bancario</p>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 4;

    const form = document.getElementById('preapprovalForm');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    // Elementos del progreso
    const progressSteps = document.querySelectorAll('.progress-step');
    const formSteps = document.querySelectorAll('.form-step');

    // Navegación entre pasos
    nextBtn.addEventListener('click', function() {
        if (validateCurrentStep()) {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
                updateSummary();
            }
        }
    });

    prevBtn.addEventListener('click', function() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    // Mostrar paso específico
    function showStep(step) {
        // Actualizar progreso visual
        progressSteps.forEach((elem, index) => {
            if (index < step) {
                elem.classList.add('completed');
                elem.classList.remove('active');
            } else if (index === step - 1) {
                elem.classList.add('active');
                elem.classList.remove('completed');
            } else {
                elem.classList.remove('active', 'completed');
            }
        });

        // Mostrar formulario correspondiente
        formSteps.forEach((elem, index) => {
            if (index === step - 1) {
                elem.classList.add('active');
            } else {
                elem.classList.remove('active');
            }
        });

        // Actualizar botones
        prevBtn.style.display = step > 1 ? 'inline-flex' : 'none';
        nextBtn.style.display = step < totalSteps ? 'inline-flex' : 'none';
        submitBtn.style.display = step === totalSteps ? 'inline-flex' : 'none';

        // Scroll al inicio del formulario
        document.querySelector('.preapproval-form-section').scrollIntoView({
            behavior: 'smooth'
        });
    }

    // Validar paso actual
    function validateCurrentStep() {
        const currentFormStep = document.querySelector(`.form-step[data-step="${currentStep}"]`);
        const requiredFields = currentFormStep.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });

        if (!isValid) {
            alert('Por favor completa todos los campos obligatorios.');
        }

        return isValid;
    }

    // Actualizar resumen en el último paso
    function updateSummary() {
        if (currentStep === 4) {
            const formData = new FormData(form);
            const summary = document.getElementById('formSummary');

            summary.innerHTML = `
                <div class="summary-grid">
                    <div class="summary-item">
                        <strong>Nombre:</strong> ${formData.get('nombre_completo') || 'No especificado'}
                    </div>
                    <div class="summary-item">
                        <strong>DUI:</strong> ${formData.get('dui') || 'No especificado'}
                    </div>
                    <div class="summary-item">
                        <strong>Ingresos:</strong> $${formData.get('ingresos_mensuales') || 'No especificado'}
                    </div>
                    <div class="summary-item">
                        <strong>Tipo de Vehículo:</strong> ${formData.get('tipo_vehiculo') || 'No especificado'}
                    </div>
                    <div class="summary-item">
                        <strong>Rango de Precio:</strong> $${formData.get('rango_precio') || 'No especificado'}
                    </div>
                    <div class="summary-item">
                        <strong>Enganche:</strong> $${formData.get('enganche') || 'No especificado'}
                    </div>
                </div>
            `;
        }
    }

    // Manejo de campos condicionales
    document.querySelector('select[name="situacion_laboral"]').addEventListener('change', function() {
        const empresaGroup = document.getElementById('empresa_group');
        const empresaField = document.querySelector('input[name="empresa"]');

        if (this.value === 'empleado_dependiente') {
            empresaGroup.style.display = 'block';
            empresaField.required = true;
        } else {
            empresaGroup.style.display = 'none';
            empresaField.required = false;
        }
    });

    document.querySelector('select[name="otros_ingresos"]').addEventListener('change', function() {
        const detalleGroup = document.getElementById('otros_ingresos_detalle');
        detalleGroup.style.display = this.value === 'si' ? 'block' : 'none';
    });

    // Envío del formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (!validateCurrentStep()) {
            return;
        }

        // Simular envío
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        submitBtn.disabled = true;

        setTimeout(() => {
            showSuccessModal();
            form.reset();
            currentStep = 1;
            showStep(1);
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Solicitud';
            submitBtn.disabled = false;
        }, 3000);
    });

    function showSuccessModal() {
        const modal = document.createElement('div');
        modal.className = 'success-modal';
        modal.innerHTML = `
            <div class="success-content">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>¡Solicitud Enviada Exitosamente!</h2>
                <p>Hemos recibido tu solicitud de pre-aprobación.</p>
                <div class="success-details">
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <span>Te contactaremos en las próximas <strong>24 horas</strong></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-envelope"></i>
                        <span>Revisa tu correo para más detalles</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-phone"></i>
                        <span>Si tienes dudas, llámanos al <strong>2555-1234</strong></span>
                    </div>
                </div>
                <button onclick="this.closest('.success-modal').remove()" class="btn btn--primary">
                    Continuar
                </button>
            </div>
        `;

        modal.style.cssText = `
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

        document.body.appendChild(modal);
    }

    // Formato automático para DUI
    document.querySelector('input[name="dui"]').addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length >= 8) {
            value = value.substring(0, 8) + '-' + value.substring(8, 9);
        }
        this.value = value;
    });
});
</script>

<style>
.form-step {
    display: none;
}

.form-step.active {
    display: block;
}

.form-control.error {
    border-color: #dc2626;
    background-color: #fef2f2;
}

.progress-step {
    opacity: 0.5;
    transition: all 0.3s ease;
}

.progress-step.active,
.progress-step.completed {
    opacity: 1;
}

.progress-step.completed {
    background-color: #059669;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.summary-item {
    padding: 0.5rem;
    background: #f8fafc;
    border-radius: 4px;
}
</style>

<?= $this->endSection() ?>