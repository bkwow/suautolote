// Custom JavaScript for AutoCredito SV

$(document).ready(function() {

    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Auto-hide alerts después de 5 segundos
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Formatear DUI automáticamente
    $('.dui-input').on('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value.length >= 8) {
            this.value = value.substr(0, 8) + '-' + value.substr(8, 1);
        } else {
            this.value = value;
        }
    });

    // Formatear teléfono automáticamente  
    $('.phone-input').on('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value.length >= 4) {
            this.value = value.substr(0, 4) + '-' + value.substr(4, 4);
        } else {
            this.value = value;
        }
    });

    // Confirmación para eliminar
    $('.delete-confirm').on('click', function(e) {
        e.preventDefault();
        if (confirm('¿Está seguro que desea eliminar este registro? Esta acción no se puede deshacer.')) {
            window.location.href = $(this).attr('href');
        }
    });

});

// Funciones globales

// Calcular cuota mensual de crédito
function calcularCuota(monto, tasa, plazo) {
    const tasaMensual = (tasa / 100) / 12;

    if (tasaMensual === 0) {
        return monto / plazo;
    }

    const cuota = monto * (tasaMensual * Math.pow(1 + tasaMensual, plazo)) / 
                  (Math.pow(1 + tasaMensual, plazo) - 1);

    return Math.round(cuota * 100) / 100;
}

// Formatear número como moneda
function formatMoney(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2
    }).format(amount);
}

// Validar DUI de El Salvador
function validarDUI(dui) {
    const regex = /^[0-9]{8}-[0-9]$/;
    return regex.test(dui);
}

// Validar teléfono de El Salvador
function validarTelefono(telefono) {
    const regex = /^[267][0-9]{3}-[0-9]{4}$/;
    return regex.test(telefono);
}
