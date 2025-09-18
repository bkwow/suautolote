// AutoFinance Pro - Landing Page JavaScript (Fixed Version)
class AutoFinanceLanding {
    constructor() {
        this.data = {
            "empresa": {
                "nombre": "AutoFinance Pro",
                "slogan": "Tu Sueño Automotriz, Nuestra Realidad",
                "años_experiencia": 15,
                "clientes_satisfechos": 12500,
                "vehiculos_financiados": 25000,
                "telefono": "+1 800-AUTO-123",
                "whatsapp": "+1 800-456-7890",
                "email": "info@autofinancepro.com"
            },
            "vehiculos": [
                {
                    "id": 1,
                    "marca": "Toyota",
                    "modelo": "Corolla",
                    "año": 2023,
                    "precio": 385000,
                    "enganche_min": 77000,
                    "mensualidad_desde": 6800,
                    "imagen": "https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Sedan"
                },
                {
                    "id": 2,
                    "marca": "Nissan",
                    "modelo": "Versa",
                    "año": 2023,
                    "precio": 320000,
                    "enganche_min": 64000,
                    "mensualidad_desde": 5650,
                    "imagen": "https://images.unsplash.com/photo-1563720223185-11003d516935?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Sedan"
                },
                {
                    "id": 3,
                    "marca": "Volkswagen",
                    "modelo": "Jetta",
                    "año": 2023,
                    "precio": 420000,
                    "enganche_min": 84000,
                    "mensualidad_desde": 7400,
                    "imagen": "https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Sedan"
                },
                {
                    "id": 4,
                    "marca": "Ford",
                    "modelo": "Escape",
                    "año": 2023,
                    "precio": 485000,
                    "enganche_min": 97000,
                    "mensualidad_desde": 8550,
                    "imagen": "https://images.unsplash.com/photo-1549399046-d238130d92ce?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "SUV"
                },
                {
                    "id": 5,
                    "marca": "Chevrolet",
                    "modelo": "Aveo",
                    "año": 2022,
                    "precio": 265000,
                    "enganche_min": 53000,
                    "mensualidad_desde": 4680,
                    "imagen": "https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Hatchback"
                },
                {
                    "id": 6,
                    "marca": "Mazda",
                    "modelo": "CX-5",
                    "año": 2023,
                    "precio": 520000,
                    "enganche_min": 104000,
                    "mensualidad_desde": 9180,
                    "imagen": "https://images.unsplash.com/photo-1617654042064-47d11fda4df8?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "SUV"
                },
                {
                    "id": 7,
                    "marca": "Hyundai",
                    "modelo": "Accent",
                    "año": 2022,
                    "precio": 290000,
                    "enganche_min": 58000,
                    "mensualidad_desde": 5120,
                    "imagen": "https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Sedan"
                },
                {
                    "id": 8,
                    "marca": "Kia",
                    "modelo": "Rio",
                    "año": 2023,
                    "precio": 310000,
                    "enganche_min": 62000,
                    "mensualidad_desde": 5470,
                    "imagen": "https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=400&h=250&fit=crop&crop=center",
                    "credito_disponible": true,
                    "categoria": "Hatchback"
                }
            ]
        };

        this.currentTestimonial = 0;
        this.currentStep = 1;
        this.maxSteps = 4;
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupColorSchemeSelector();
        this.setupNavigation();
        this.setupCalculator();
        this.setupCatalog();
        this.setupTestimonials();
        this.setupContactForm();
        this.setupFAQ();
        this.setupChatWidget();
        this.setupScrollEffects();
        this.loadVehicles();
    }

    setupEventListeners() {
        // Navigation toggle
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
                console.log('Menu toggled:', navMenu.classList.contains('active'));
            });
        } else {
            console.log('Navigation elements not found:', { navToggle: !!navToggle, navMenu: !!navMenu });
        }

        // Close mobile menu when clicking on links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const href = link.getAttribute('href');
                if (href && href.startsWith('#')) {
                    this.smoothScrollTo(href);
                }
                // Close mobile menu
                if (navToggle) navToggle.classList.remove('active');
                if (navMenu) navMenu.classList.remove('active');
            });
        });

        // Scroll spy for navigation
        window.addEventListener('scroll', () => {
            this.handleScroll();
            this.updateActiveNavLink();
        });

        // Form submissions
        const preApprovalForm = document.getElementById('preApprovalForm');
        if (preApprovalForm) {
            preApprovalForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleQuickForm();
            });
        }

        // Back to top button
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            backToTop.addEventListener('click', (e) => {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Add click handlers for CTA buttons
        document.querySelectorAll('button[onclick*="scrollToSection"]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const onclickValue = btn.getAttribute('onclick');
                const sectionMatch = onclickValue.match(/scrollToSection\(['"]([^'"]+)['"]\)/);
                if (sectionMatch) {
                    this.smoothScrollTo(`#${sectionMatch[1]}`);
                }
            });
        });
    }

    smoothScrollTo(target) {
        const element = document.querySelector(target);
        if (element) {
            const headerHeight = 70;
            const targetPosition = element.getBoundingClientRect().top + window.pageYOffset - headerHeight;
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    }

    setupColorSchemeSelector() {
        const schemeBtns = document.querySelectorAll('.scheme-btn');
        
        schemeBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const scheme = btn.getAttribute('data-scheme');
                this.changeColorScheme(scheme);
                
                // Update active state
                schemeBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    }

    changeColorScheme(scheme) {
        const root = document.documentElement;
        
        // Remove existing scheme classes
        root.removeAttribute('data-color-scheme');
        
        // Apply new scheme
        if (scheme && scheme !== 'blue-orange') {
            root.setAttribute('data-color-scheme', scheme);
        }
        
        // Store preference
        localStorage.setItem('color-scheme', scheme);
        
        // Show feedback
        this.showNotification(`Esquema de colores cambiado a ${this.getSchemeDisplayName(scheme)}`, 'success');
    }

    getSchemeDisplayName(scheme) {
        const names = {
            'blue-orange': 'Azul-Naranja',
            'green-blue': 'Verde-Azul',
            'gray-blue': 'Gris-Azul'
        };
        return names[scheme] || 'Azul-Naranja';
    }

    setupNavigation() {
        // Handle all navigation links
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const href = link.getAttribute('href');
                if (href && href !== '#') {
                    this.smoothScrollTo(href);
                }
            });
        });
    }

    setupCalculator() {
        const vehiclePrice = document.getElementById('vehiclePrice');
        const downPayment = document.getElementById('downPayment');
        const term = document.getElementById('term');
        const interestRate = document.getElementById('interestRate');

        // Update display values and calculate
        const updateCalculator = () => {
            this.updateCalculatorDisplay();
            this.calculateLoan();
        };

        if (vehiclePrice) vehiclePrice.addEventListener('input', updateCalculator);
        if (downPayment) downPayment.addEventListener('input', updateCalculator);
        if (term) term.addEventListener('input', updateCalculator);
        if (interestRate) interestRate.addEventListener('input', updateCalculator);

        // Initial calculation
        setTimeout(() => {
            updateCalculator();
        }, 100);
    }

    updateCalculatorDisplay() {
        const vehiclePrice = document.getElementById('vehiclePrice');
        const downPayment = document.getElementById('downPayment');
        const term = document.getElementById('term');
        const interestRate = document.getElementById('interestRate');

        const downPaymentAmount = document.getElementById('downPaymentAmount');
        const termMonths = document.getElementById('termMonths');
        const interestRateValue = document.getElementById('interestRateValue');

        if (downPaymentAmount && downPayment) {
            downPaymentAmount.textContent = this.formatCurrency(parseInt(downPayment.value));
        }
        
        if (termMonths && term) {
            termMonths.textContent = `${term.value} meses`;
        }
        
        if (interestRateValue && interestRate) {
            interestRateValue.textContent = `${interestRate.value}%`;
        }
    }

    calculateLoan() {
        const vehiclePrice = parseInt(document.getElementById('vehiclePrice')?.value || 0);
        const downPayment = parseInt(document.getElementById('downPayment')?.value || 0);
        const term = parseInt(document.getElementById('term')?.value || 48);
        const interestRate = parseFloat(document.getElementById('interestRate')?.value || 12);

        const loanAmount = vehiclePrice - downPayment;
        const monthlyRate = interestRate / 100 / 12;
        
        let monthlyPayment = 0;
        if (loanAmount > 0 && monthlyRate > 0) {
            monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, term)) / (Math.pow(1 + monthlyRate, term) - 1);
        }

        const totalPayment = downPayment + (monthlyPayment * term);
        const totalInterest = totalPayment - vehiclePrice;

        // Update display
        const loanAmountEl = document.getElementById('loanAmount');
        const monthlyPaymentEl = document.getElementById('monthlyPayment');
        const totalPaymentEl = document.getElementById('totalPayment');
        const totalInterestEl = document.getElementById('totalInterest');

        if (loanAmountEl) loanAmountEl.textContent = this.formatCurrency(loanAmount);
        if (monthlyPaymentEl) monthlyPaymentEl.textContent = this.formatCurrency(monthlyPayment);
        if (totalPaymentEl) totalPaymentEl.textContent = this.formatCurrency(totalPayment);
        if (totalInterestEl) totalInterestEl.textContent = this.formatCurrency(totalInterest);
    }

    setupCatalog() {
        // Filter functionality
        const marcaFilter = document.getElementById('marcaFilter');
        const categoriaFilter = document.getElementById('categoriaFilter');
        const precioFilter = document.getElementById('precioFilter');
        const clearFilters = document.getElementById('clearFilters');

        const applyFilters = () => {
            this.filterVehicles();
        };

        if (marcaFilter) marcaFilter.addEventListener('change', applyFilters);
        if (categoriaFilter) categoriaFilter.addEventListener('change', applyFilters);
        if (precioFilter) precioFilter.addEventListener('change', applyFilters);

        if (clearFilters) {
            clearFilters.addEventListener('click', (e) => {
                e.preventDefault();
                if (marcaFilter) marcaFilter.value = '';
                if (categoriaFilter) categoriaFilter.value = '';
                if (precioFilter) precioFilter.value = '';
                this.loadVehicles();
            });
        }
    }

    loadVehicles() {
        // Populate brand filter
        const marcaFilter = document.getElementById('marcaFilter');
        if (marcaFilter) {
            const brands = [...new Set(this.data.vehiculos.map(v => v.marca))].sort();
            marcaFilter.innerHTML = '<option value="">Todas las marcas</option>' +
                brands.map(brand => `<option value="${brand}">${brand}</option>`).join('');
        }

        // Load all vehicles
        this.renderVehicles(this.data.vehiculos);
    }

    filterVehicles() {
        const marcaFilter = document.getElementById('marcaFilter');
        const categoriaFilter = document.getElementById('categoriaFilter');
        const precioFilter = document.getElementById('precioFilter');

        const marca = marcaFilter?.value || '';
        const categoria = categoriaFilter?.value || '';
        const precio = precioFilter?.value || '';

        let filteredVehicles = this.data.vehiculos.filter(vehicle => {
            const matchesMarca = !marca || vehicle.marca === marca;
            const matchesCategoria = !categoria || vehicle.categoria === categoria;
            
            let matchesPrecio = true;
            if (precio) {
                const vehiclePrice = vehicle.precio;
                switch (precio) {
                    case '0-300000':
                        matchesPrecio = vehiclePrice < 300000;
                        break;
                    case '300000-400000':
                        matchesPrecio = vehiclePrice >= 300000 && vehiclePrice < 400000;
                        break;
                    case '400000-500000':
                        matchesPrecio = vehiclePrice >= 400000 && vehiclePrice < 500000;
                        break;
                    case '500000+':
                        matchesPrecio = vehiclePrice >= 500000;
                        break;
                }
            }

            return matchesMarca && matchesCategoria && matchesPrecio;
        });

        this.renderVehicles(filteredVehicles);
    }

    renderVehicles(vehicles) {
        const container = document.getElementById('vehiclesGrid');
        if (!container) return;

        if (vehicles.length === 0) {
            container.innerHTML = `
                <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
                    <p>No se encontraron vehículos que coincidan con los filtros seleccionados.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = vehicles.map(vehicle => `
            <div class="vehicle-card">
                <div class="vehicle-image">
                    <img src="${vehicle.imagen}" alt="${vehicle.marca} ${vehicle.modelo}" loading="lazy">
                    ${vehicle.credito_disponible ? '<div class="credit-badge">Crédito Disponible</div>' : ''}
                </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-title">${vehicle.marca} ${vehicle.modelo}</h3>
                    <div class="vehicle-details">
                        <span>Año: ${vehicle.año}</span>
                        <span>${vehicle.categoria}</span>
                    </div>
                    <div class="vehicle-price">${this.formatCurrency(vehicle.precio)}</div>
                    <div class="vehicle-payment">
                        Desde <strong>${this.formatCurrency(vehicle.mensualidad_desde)}</strong>/mes
                    </div>
                    <button class="btn btn--primary btn--full-width" data-scroll-to="pre-aprobacion">
                        <i class="fas fa-credit-card"></i>
                        Solicitar Crédito
                    </button>
                </div>
            </div>
        `).join('');

        // Add event listeners to vehicle buttons
        container.querySelectorAll('[data-scroll-to]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const target = btn.getAttribute('data-scroll-to');
                this.smoothScrollTo(`#${target}`);
            });
        });
    }

    setupTestimonials() {
        const prevBtn = document.getElementById('prevTestimonial');
        const nextBtn = document.getElementById('nextTestimonial');
        const dots = document.querySelectorAll('.dot');

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.changeTestimonial(this.currentTestimonial - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.changeTestimonial(this.currentTestimonial + 1);
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                this.changeTestimonial(index);
            });
        });

        // Auto-advance testimonials
        setInterval(() => {
            this.changeTestimonial(this.currentTestimonial + 1);
        }, 5000);

        // Initialize first testimonial
        this.showTestimonial(0);
    }

    changeTestimonial(index) {
        const testimonials = document.querySelectorAll('.testimonial-card');
        const totalTestimonials = testimonials.length;

        if (index < 0) {
            this.currentTestimonial = totalTestimonials - 1;
        } else if (index >= totalTestimonials) {
            this.currentTestimonial = 0;
        } else {
            this.currentTestimonial = index;
        }

        this.showTestimonial(this.currentTestimonial);
    }

    showTestimonial(index) {
        const testimonials = document.querySelectorAll('.testimonial-card');
        const dots = document.querySelectorAll('.dot');

        testimonials.forEach((testimonial, i) => {
            testimonial.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }

    setupContactForm() {
        const form = document.getElementById('contactForm');
        const nextBtn = document.getElementById('nextStep');
        const prevBtn = document.getElementById('prevStep');
        const submitBtn = document.getElementById('submitForm');

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (this.validateCurrentStep()) {
                    this.nextStep();
                }
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.prevStep();
            });
        }

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (this.validateCurrentStep()) {
                    this.handleContactForm();
                }
            });
        }

        // Initialize first step
        this.updateStepDisplay();
    }

    nextStep() {
        if (this.currentStep < this.maxSteps) {
            this.currentStep++;
            this.updateStepDisplay();
        }
    }

    prevStep() {
        if (this.currentStep > 1) {
            this.currentStep--;
            this.updateStepDisplay();
        }
    }

    updateStepDisplay() {
        // Hide all steps
        document.querySelectorAll('.step-content').forEach(step => {
            step.classList.remove('active');
        });

        // Show current step
        const currentStepEl = document.querySelector(`[data-step="${this.currentStep}"]`);
        if (currentStepEl) {
            currentStepEl.classList.add('active');
        }

        // Update progress bar
        const progressFill = document.getElementById('progressFill');
        const currentStepSpan = document.getElementById('currentStep');
        
        if (progressFill) {
            const progress = (this.currentStep / this.maxSteps) * 100;
            progressFill.style.width = `${progress}%`;
        }
        
        if (currentStepSpan) {
            currentStepSpan.textContent = this.currentStep;
        }

        // Update navigation buttons
        const prevBtn = document.getElementById('prevStep');
        const nextBtn = document.getElementById('nextStep');
        const submitBtn = document.getElementById('submitForm');

        if (prevBtn) {
            prevBtn.style.display = this.currentStep > 1 ? 'inline-flex' : 'none';
        }

        if (nextBtn && submitBtn) {
            if (this.currentStep === this.maxSteps) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-flex';
            } else {
                nextBtn.style.display = 'inline-flex';
                submitBtn.style.display = 'none';
            }
        }
    }

    validateCurrentStep() {
        const currentStepEl = document.querySelector(`[data-step="${this.currentStep}"]`);
        if (!currentStepEl) return true;

        const requiredFields = currentStepEl.querySelectorAll('[required]');
        let isValid = true;
        let errorMessages = [];

        requiredFields.forEach(field => {
            // Reset field style
            field.style.borderColor = '';
            
            if (!field.value.trim()) {
                field.style.borderColor = '#ef4444';
                isValid = false;
                
                const label = field.previousElementSibling;
                const fieldName = label ? label.textContent.replace(' *', '') : 'Campo';
                errorMessages.push(`${fieldName} es requerido`);
            }
        });

        if (!isValid) {
            this.showNotification(errorMessages[0], 'error');
        }

        return isValid;
    }

    handleContactForm() {
        const formData = new FormData(document.getElementById('contactForm'));
        const data = Object.fromEntries(formData.entries());
        
        // Simulate form submission
        this.showNotification('¡Solicitud enviada exitosamente! Te contactaremos pronto.', 'success');
        
        // Reset form
        setTimeout(() => {
            document.getElementById('contactForm').reset();
            this.currentStep = 1;
            this.updateStepDisplay();
        }, 2000);
    }

    handleQuickForm() {
        this.showNotification('¡Pre-aprobación enviada! Te contactaremos en minutos.', 'success');
        setTimeout(() => {
            document.getElementById('preApprovalForm').reset();
        }, 1000);
    }

    setupFAQ() {
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', (e) => {
                e.preventDefault();
                const faqItem = question.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });
    }

    setupChatWidget() {
        const chatButton = document.getElementById('chatButton');
        const chatPopup = document.getElementById('chatPopup');
        const chatClose = document.getElementById('chatClose');

        if (chatButton && chatPopup) {
            chatButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                chatPopup.classList.toggle('hidden');
            });
        }

        if (chatClose && chatPopup) {
            chatClose.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                chatPopup.classList.add('hidden');
            });
        }

        // Close chat when clicking outside
        document.addEventListener('click', (e) => {
            const chatWidget = document.getElementById('chatWidget');
            if (chatWidget && !chatWidget.contains(e.target) && chatPopup && !chatPopup.classList.contains('hidden')) {
                chatPopup.classList.add('hidden');
            }
        });

        // Setup chat action buttons
        const chatActions = document.querySelectorAll('.chat-action:not(.whatsapp)');
        chatActions.forEach(action => {
            action.addEventListener('click', (e) => {
                e.preventDefault();
                const text = action.textContent.trim();
                if (text === 'Pre-aprobación') {
                    this.smoothScrollTo('#pre-aprobacion');
                } else if (text === 'Calculadora') {
                    this.smoothScrollTo('#calculadora');
                }
                chatPopup.classList.add('hidden');
            });
        });
    }

    setupScrollEffects() {
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.service-card, .vehicle-card, .benefit-card, .process-step').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }

    handleScroll() {
        const header = document.getElementById('header');
        const backToTop = document.getElementById('backToTop');
        
        // Header scroll effect
        if (header) {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }

        // Back to top button
        if (backToTop) {
            if (window.scrollY > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }
    }

    updateActiveNavLink() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        
        let currentSection = '';
        
        sections.forEach(section => {
            const sectionTop = section.getBoundingClientRect().top;
            const sectionHeight = section.offsetHeight;
            
            if (sectionTop <= 100 && sectionTop + sectionHeight > 100) {
                currentSection = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSection}`) {
                link.classList.add('active');
            }
        });
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('es-MX', {
            style: 'currency',
            currency: 'MXN',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }

    showNotification(message, type = 'info') {
        // Remove existing notifications
        document.querySelectorAll('.notification').forEach(notif => notif.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas ${this.getNotificationIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;

        // Add styles if not already present
        if (!document.querySelector('#notification-styles')) {
            const styles = document.createElement('style');
            styles.id = 'notification-styles';
            styles.textContent = `
                .notification {
                    position: fixed;
                    top: 90px;
                    right: 20px;
                    background: white;
                    border-radius: 8px;
                    padding: 16px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    border-left: 4px solid;
                    z-index: 10000;
                    max-width: 400px;
                    animation: slideInRight 0.3s ease;
                }
                .notification.success { border-left-color: #10b981; }
                .notification.error { border-left-color: #ef4444; }
                .notification.info { border-left-color: #3b82f6; }
                .notification-content {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    color: #374151;
                }
                .notification-close {
                    position: absolute;
                    top: 8px;
                    right: 8px;
                    background: none;
                    border: none;
                    cursor: pointer;
                    color: #6b7280;
                    padding: 4px;
                }
                .notification-close:hover {
                    color: #374151;
                }
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(styles);
        }

        document.body.appendChild(notification);

        // Close button functionality
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            notification.remove();
        });

        // Auto remove after 4 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 4000);
    }

    getNotificationIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            info: 'fa-info-circle'
        };
        return icons[type] || icons.info;
    }
}

// Global functions
function scrollToSection(sectionId) {
    if (window.app) {
        window.app.smoothScrollTo(`#${sectionId}`);
    }
}

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new AutoFinanceLanding();
    
    // Load saved color scheme
    const savedScheme = localStorage.getItem('color-scheme') || 'blue-orange';
    if (savedScheme && savedScheme !== 'blue-orange') {
        document.documentElement.setAttribute('data-color-scheme', savedScheme);
    }

    // Update active scheme button
    const schemeBtn = document.querySelector(`[data-scheme="${savedScheme}"]`);
    if (schemeBtn) {
        document.querySelectorAll('.scheme-btn').forEach(btn => btn.classList.remove('active'));
        schemeBtn.classList.add('active');
    }
});

// Handle page visibility change
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        console.log('Page is now visible');
    }
});

// Error handling for failed image loads
document.addEventListener('error', (e) => {
    if (e.target.tagName === 'IMG') {
        e.target.src = 'https://images.unsplash.com/photo-1549399046-d238130d92ce?w=400&h=250&fit=crop&crop=center';
    }
}, true);