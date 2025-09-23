<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-calculator">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Calculadora de Crédito Automotriz</h1>
            <p class="hero-subtitle">Calcula tu mensualidad y encuentra el plan perfecto para ti</p>
        </div>
    </div>
</section>

<!-- Calculadora Principal -->
<section class="calculator-section">
    <div class="container">
        <div class="calculator-wrapper">
            <div class="calculator-form">
                <div class="form-header">
                    <h2>Simula tu Crédito</h2>
                    <p>Ajusta los valores para ver tu mensualidad estimada</p>
                </div>

                <div class="calc-group">
                    <label class="calc-label">
                        Precio del Vehículo
                        <span class="calc-tooltip" data-tooltip="Precio total del vehículo que deseas financiar">
                            <i class="fas fa-question-circle"></i>
                        </span>
                    </label>
                    <div class="calc-input-wrapper">
                        <span class="calc-prefix">$</span>
                        <input type="number" id="vehiclePrice" class="calc-input" value="20000" min="5000" max="100000" step="1000">
                    </div>
                    <div class="calc-range-wrapper">
                        <input type="range" id="vehiclePriceRange" class="calc-range" min="5000" max="100000" value="20000" step="1000">
                        <div class="calc-range-labels">
                            <span>$5,000</span>
                            <span>$100,000</span>
                        </div>
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">
                        Enganche
                        <span id="downPaymentPercent">(20%)</span>
                    </label>
                    <div class="calc-input-wrapper">
                        <span class="calc-prefix">$</span>
                        <input type="number" id="downPayment" class="calc-input" value="4000" min="0" max="50000" step="500">
                    </div>
                    <div class="calc-range-wrapper">
                        <input type="range" id="downPaymentRange" class="calc-range" min="0" max="50000" value="4000" step="500">
                        <div class="calc-range-labels">
                            <span>$0</span>
                            <span>$50,000</span>
                        </div>
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">
                        Plazo
                        <span id="termDisplay">48 meses</span>
                    </label>
                    <div class="calc-range-wrapper">
                        <input type="range" id="term" class="calc-range" min="12" max="84" value="48" step="12">
                        <div class="calc-range-labels">
                            <span>12 meses</span>
                            <span>84 meses</span>
                        </div>
                    </div>
                </div>

                <div class="calc-group">
                    <label class="calc-label">
                        Tasa de Interés Anual
                        <span id="interestRateDisplay">12.0%</span>
                    </label>
                    <div class="calc-range-wrapper">
                        <input type="range" id="interestRate" class="calc-range" min="8.0" max="25.0" value="12.0" step="0.1">
                        <div class="calc-range-labels">
                            <span>8.0%</span>
                            <span>25.0%</span>
                        </div>
                    </div>
                </div>

                <div class="calc-additional">
                    <h3>Costos Adicionales (Opcional)</h3>
                    <div class="calc-row">
                        <div class="calc-group-small">
                            <label class="calc-label">Seguro Anual</label>
                            <div class="calc-input-wrapper">
                                <span class="calc-prefix">$</span>
                                <input type="number" id="insurance" class="calc-input" value="1200" min="0" max="5000" step="100">
                            </div>
                        </div>
                        <div class="calc-group-small">
                            <label class="calc-label">Gastos de Gestión</label>
                            <div class="calc-input-wrapper">
                                <span class="calc-prefix">$</span>
                                <input type="number" id="fees" class="calc-input" value="500" min="0" max="2000" step="50">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="calculator-results">
                <div class="results-header">
                    <h2>Resultado de tu Simulación</h2>
                    <p>Basado en los valores que seleccionaste</p>
                </div>

                <div class="result-highlight">
                    <div class="result-label">Tu Pago Mensual Será</div>
                    <div class="result-value" id="monthlyPayment">$425</div>
                </div>

                <div class="results-breakdown">
                    <div class="result-item">
                        <div class="result-label">Monto a Financiar</div>
                        <div class="result-value" id="loanAmount">$16,000</div>
                    </div>
                    <div class="result-item">
                        <div class="result-label">Total de Pagos</div>
                        <div class="result-value" id="totalPayments">$20,400</div>
                    </div>
                    <div class="result-item">
                        <div class="result-label">Total de Intereses</div>
                        <div class="result-value" id="totalInterest">$4,400</div>
                    </div>
                    <div class="result-item">
                        <div class="result-label">Costo Total del Vehículo</div>
                        <div class="result-value" id="totalCost">$24,400</div>
                    </div>
                </div>

                <div class="results-chart">
                    <canvas id="paymentChart"></canvas>
                </div>

                <div class="results-actions">
                    <button class="btn btn--primary btn--full-width" onclick="scrollToSection('pre-aprobacion')">
                        <i class="fas fa-paper-plane"></i>
                        Solicitar esta Cotización
                    </button>
                    <button class="btn btn--outline btn--full-width" id="shareResults">
                        <i class="fas fa-share-alt"></i>
                        Compartir Resultados
                    </button>
                </div>

                <div class="calc-disclaimer">
                    <i class="fas fa-info-circle"></i>
                    <p><strong>Importante:</strong> Esta es una calculadora estimativa. Las tasas y condiciones finales están sujetas a aprobación crediticia y pueden variar según tu perfil financiero.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comparación de Plazos -->
<section class="comparison-section">
    <div class="container">
        <div class="section-header">
            <h2>Compara Diferentes Plazos</h2>
            <p>Ve cómo cambia tu mensualidad según el plazo seleccionado</p>
        </div>

        <div class="comparison-table">
            <div class="comparison-header">
                <div class="col">Plazo</div>
                <div class="col">Mensualidad</div>
                <div class="col">Total de Intereses</div>
                <div class="col">Total a Pagar</div>
                <div class="col">Acción</div>
            </div>
            <div class="comparison-body" id="comparisonTable">
                <!-- Se llena dinámicamente -->
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos
    const vehiclePrice = document.getElementById('vehiclePrice');
    const vehiclePriceRange = document.getElementById('vehiclePriceRange');
    const downPayment = document.getElementById('downPayment');
    const downPaymentRange = document.getElementById('downPaymentRange');
    const term = document.getElementById('term');
    const interestRate = document.getElementById('interestRate');
    const insurance = document.getElementById('insurance');
    const fees = document.getElementById('fees');

    // Elementos de resultado
    const monthlyPayment = document.getElementById('monthlyPayment');
    const loanAmount = document.getElementById('loanAmount');
    const totalPayments = document.getElementById('totalPayments');
    const totalInterest = document.getElementById('totalInterest');
    const totalCost = document.getElementById('totalCost');

    // Elementos de display
    const downPaymentPercent = document.getElementById('downPaymentPercent');
    const termDisplay = document.getElementById('termDisplay');
    const interestRateDisplay = document.getElementById('interestRateDisplay');

    // Sincronizar inputs y ranges
    vehiclePrice.addEventListener('input', function() {
        vehiclePriceRange.value = this.value;
        updateDownPaymentMax();
        calculate();
    });

    vehiclePriceRange.addEventListener('input', function() {
        vehiclePrice.value = this.value;
        updateDownPaymentMax();
        calculate();
    });

    downPayment.addEventListener('input', function() {
        downPaymentRange.value = this.value;
        updateDownPaymentPercent();
        calculate();
    });

    downPaymentRange.addEventListener('input', function() {
        downPayment.value = this.value;
        updateDownPaymentPercent();
        calculate();
    });

    term.addEventListener('input', function() {
        termDisplay.textContent = this.value + ' meses';
        calculate();
        updateComparisonTable();
    });

    interestRate.addEventListener('input', function() {
        interestRateDisplay.textContent = parseFloat(this.value).toFixed(1) + '%';
        calculate();
        updateComparisonTable();
    });

    insurance.addEventListener('input', calculate);
    fees.addEventListener('input', calculate);

    function updateDownPaymentMax() {
        const maxDownPayment = Math.min(50000, parseInt(vehiclePrice.value) * 0.9);
        downPayment.max = maxDownPayment;
        downPaymentRange.max = maxDownPayment;

        if (parseInt(downPayment.value) > maxDownPayment) {
            downPayment.value = maxDownPayment;
            downPaymentRange.value = maxDownPayment;
        }
    }

    function updateDownPaymentPercent() {
        const percent = ((parseInt(downPayment.value) / parseInt(vehiclePrice.value)) * 100).toFixed(0);
        downPaymentPercent.textContent = `(${percent}%)`;
    }

    function calculate() {
        const price = parseInt(vehiclePrice.value) || 0;
        const down = parseInt(downPayment.value) || 0;
        const months = parseInt(term.value) || 48;
        const rate = parseFloat(interestRate.value) || 12.0;
        const insuranceAnnual = parseInt(insurance.value) || 0;
        const feesTotal = parseInt(fees.value) || 0;

        // Cálculo del préstamo
        const principal = price - down;
        const monthlyRate = rate / 100 / 12;
        const monthlyInsurance = insuranceAnnual / 12;

        let monthlyPrincipalAndInterest = 0;
        if (principal > 0 && monthlyRate > 0) {
            monthlyPrincipalAndInterest = principal * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
        } else if (principal > 0) {
            monthlyPrincipalAndInterest = principal / months;
        }

        const totalMonthlyPayment = monthlyPrincipalAndInterest + monthlyInsurance;
        const totalPaymentsAmount = totalMonthlyPayment * months;
        const totalInterestAmount = totalPaymentsAmount - principal - (monthlyInsurance * months);
        const totalCostAmount = totalPaymentsAmount + down + feesTotal;

        // Actualizar resultados
        monthlyPayment.textContent = '$' + Math.round(totalMonthlyPayment).toLocaleString();
        loanAmount.textContent = '$' + principal.toLocaleString();
        totalPayments.textContent = '$' + Math.round(totalPaymentsAmount).toLocaleString();
        totalInterest.textContent = '$' + Math.round(totalInterestAmount).toLocaleString();
        totalCost.textContent = '$' + Math.round(totalCostAmount).toLocaleString();

        updateChart(principal, totalInterestAmount, down);
    }

    function updateChart(principal, interest, downPayment) {
        const ctx = document.getElementById('paymentChart').getContext('2d');

        if (window.paymentChart) {
            window.paymentChart.destroy();
        }

        window.paymentChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Capital', 'Intereses', 'Enganche'],
                datasets: [{
                    data: [principal, interest, downPayment],
                    backgroundColor: ['#2563eb', '#dc2626', '#059669'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }

    function updateComparisonTable() {
        const price = parseInt(vehiclePrice.value) || 0;
        const down = parseInt(downPayment.value) || 0;
        const rate = parseFloat(interestRate.value) || 12.0;
        const terms = [24, 36, 48, 60, 72];

        const tableBody = document.getElementById('comparisonTable');
        tableBody.innerHTML = '';

        terms.forEach(months => {
            const principal = price - down;
            const monthlyRate = rate / 100 / 12;

            let monthlyPaymentCalc = 0;
            if (principal > 0 && monthlyRate > 0) {
                monthlyPaymentCalc = principal * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
            }

            const totalPaymentsCalc = monthlyPaymentCalc * months;
            const totalInterestCalc = totalPaymentsCalc - principal;

            const row = document.createElement('div');
            row.className = 'comparison-row';
            row.innerHTML = `
                <div class="col">${months} meses</div>
                <div class="col">$${Math.round(monthlyPaymentCalc).toLocaleString()}</div>
                <div class="col">$${Math.round(totalInterestCalc).toLocaleString()}</div>
                <div class="col">$${Math.round(totalPaymentsCalc).toLocaleString()}</div>
                <div class="col">
                    <button class="btn btn--sm btn--outline" onclick="selectTerm(${months})">
                        Seleccionar
                    </button>
                </div>
            `;
            tableBody.appendChild(row);
        });
    }

    // Función global para seleccionar plazo
    window.selectTerm = function(months) {
        term.value = months;
        termDisplay.textContent = months + ' meses';
        calculate();
    };

    // Inicializar
    updateDownPaymentPercent();
    calculate();
    updateComparisonTable();
});

// Compartir resultados
document.getElementById('shareResults').addEventListener('click', function() {
    const price = document.getElementById('vehiclePrice').value;
    const monthly = document.getElementById('monthlyPayment').textContent;
    const text = `💰 Calculé mi crédito automotriz:\n🚗 Vehículo: $${parseInt(price).toLocaleString()}\n💳 Mensualidad: ${monthly}\n\n¡Calcula el tuyo aquí!`;

    if (navigator.share) {
        navigator.share({
            title: 'Mi Calculadora de Crédito',
            text: text,
            url: window.location.href
        });
    } else {
        // Fallback para copiar al portapapeles
        navigator.clipboard.writeText(text + '\n' + window.location.href).then(function() {
            alert('¡Resultados copiados al portapapeles!');
        });
    }
});
</script>

<?= $this->endSection() ?>