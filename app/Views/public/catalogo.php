<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-catalog">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Catálogo de Vehículos</h1>
            <p class="hero-subtitle">Encuentra el vehículo perfecto para ti con financiamiento pre-aprobado</p>
        </div>
    </div>
</section>

<!-- Filtros -->
<section class="catalog-filters-section">
    <div class="container">
        <div class="filters-wrapper">
            <div class="filter-group">
                <label>Marca</label>
                <select class="form-control" id="marcaFilter">
                    <option value="">Todas las marcas</option>
                    <option value="Toyota">Toyota</option>
                    <option value="Honda">Honda</option>
                    <option value="Nissan">Nissan</option>
                    <option value="Hyundai">Hyundai</option>
                    <option value="Ford">Ford</option>
                    <option value="Chevrolet">Chevrolet</option>
                    <option value="Mazda">Mazda</option>
                    <option value="Volkswagen">Volkswagen</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Precio</label>
                <select class="form-control" id="precioFilter">
                    <option value="">Todos los precios</option>
                    <option value="0-15000">Menos de $15,000</option>
                    <option value="15000-20000">$15,000 - $20,000</option>
                    <option value="20000-25000">$20,000 - $25,000</option>
                    <option value="25000+">Más de $25,000</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Año</label>
                <select class="form-control" id="anioFilter">
                    <option value="">Todos los años</option>
                    <option value="2024">2024</option>
                    <option value="2023">2023</option>
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Estado</label>
                <select class="form-control" id="estadoFilter">
                    <option value="">Todos</option>
                    <option value="nuevo">Nuevos</option>
                    <option value="seminuevo">Seminuevos</option>
                </select>
            </div>
            <button class="btn btn--secondary" id="clearFilters">
                <i class="fas fa-times"></i>
                Limpiar
            </button>
        </div>
    </div>
</section>

<!-- Catálogo de Vehículos -->
<section class="vehicles-catalog">
    <div class="container">
        <div class="vehicles-grid" id="vehiclesGrid">
            <!-- Vehículo 1 -->
            <div class="vehicle-card" data-marca="Toyota" data-precio="18500" data-anio="2020">
                <div class="vehicle-image">
                    <img src="https://images.unsplash.com/photo-1623869675781-80aa31012a5a?w=400&h=250&fit=crop" alt="Toyota Corolla">
                    <div class="vehicle-badge">Disponible</div>
                </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-title">Toyota Corolla 2020</h3>
                    <p class="vehicle-details">Automático • 45,000 km • Gasolina</p>
                    <div class="vehicle-price">$18,500</div>
                    <div class="vehicle-financing">
                        <span>Desde</span>
                        <strong>$385/mes</strong>
                    </div>
                    <div class="vehicle-actions">
                        <button class="btn btn--primary btn--sm">Ver Detalles</button>
                        <button class="btn btn--outline btn--sm">Pre-Aprobación</button>
                    </div>
                </div>
            </div>

            <!-- Vehículo 2 -->
            <div class="vehicle-card" data-marca="Honda" data-precio="17200" data-anio="2019">
                <div class="vehicle-image">
                    <img src="https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&h=250&fit=crop" alt="Honda Civic">
                    <div class="vehicle-badge">Disponible</div>
                </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-title">Honda Civic 2019</h3>
                    <p class="vehicle-details">Manual • 52,000 km • Gasolina</p>
                    <div class="vehicle-price">$17,200</div>
                    <div class="vehicle-financing">
                        <span>Desde</span>
                        <strong>$358/mes</strong>
                    </div>
                    <div class="vehicle-actions">
                        <button class="btn btn--primary btn--sm">Ver Detalles</button>
                        <button class="btn btn--outline btn--sm">Pre-Aprobación</button>
                    </div>
                </div>
            </div>

            <!-- Vehículo 3 -->
            <div class="vehicle-card" data-marca="Nissan" data-precio="19800" data-anio="2021">
                <div class="vehicle-image">
                    <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=250&fit=crop" alt="Nissan Sentra">
                    <div class="vehicle-badge">Disponible</div>
                </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-title">Nissan Sentra 2021</h3>
                    <p class="vehicle-details">Automático • 28,000 km • Gasolina</p>
                    <div class="vehicle-price">$19,800</div>
                    <div class="vehicle-financing">
                        <span>Desde</span>
                        <strong>$412/mes</strong>
                    </div>
                    <div class="vehicle-actions">
                        <button class="btn btn--primary btn--sm">Ver Detalles</button>
                        <button class="btn btn--outline btn--sm">Pre-Aprobación</button>
                    </div>
                </div>
            </div>

            <!-- Vehículo 4 -->
            <div class="vehicle-card" data-marca="Hyundai" data-precio="16900" data-anio="2020">
                <div class="vehicle-image">
                    <img src="https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=400&h=250&fit=crop" alt="Hyundai Elantra">
                    <div class="vehicle-badge">Disponible</div>
                </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-title">Hyundai Elantra 2020</h3>
                    <p class="vehicle-details">Manual • 38,000 km • Gasolina</p>
                    <div class="vehicle-price">$16,900</div>
                    <div class="vehicle-financing">
                        <span>Desde</span>
                        <strong>$352/mes</strong>
                    </div>
                    <div class="vehicle-actions">
                        <button class="btn btn--primary btn--sm">Ver Detalles</button>
                        <button class="btn btn--outline btn--sm">Pre-Aprobación</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="catalog-pagination">
            <button class="btn btn--outline" disabled>Anterior</button>
            <span class="pagination-info">Página 1 de 1</span>
            <button class="btn btn--outline" disabled>Siguiente</button>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="catalog-cta">
    <div class="container">
        <div class="cta-content">
            <h2>¿No encontraste lo que buscas?</h2>
            <p>Contáctanos y te ayudamos a encontrar el vehículo perfecto para ti</p>
            <div class="cta-actions">
                <button class="btn btn--primary btn--lg" onclick="scrollToSection('pre-aprobacion')">
                    Solicitar Búsqueda Personalizada
                </button>
                <a href="tel:+18004567890" class="btn btn--outline btn--lg">
                    <i class="fas fa-phone"></i>
                    Llamar Ahora
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Filtros del catálogo
document.addEventListener('DOMContentLoaded', function() {
    const filters = {
        marca: document.getElementById('marcaFilter'),
        precio: document.getElementById('precioFilter'),
        anio: document.getElementById('anioFilter'),
        estado: document.getElementById('estadoFilter')
    };

    const clearBtn = document.getElementById('clearFilters');
    const vehicleCards = document.querySelectorAll('.vehicle-card');

    function filterVehicles() {
        const selectedMarca = filters.marca.value;
        const selectedPrecio = filters.precio.value;
        const selectedAnio = filters.anio.value;

        vehicleCards.forEach(card => {
            let show = true;

            // Filtro por marca
            if (selectedMarca && card.dataset.marca !== selectedMarca) {
                show = false;
            }

            // Filtro por precio
            if (selectedPrecio && show) {
                const precio = parseInt(card.dataset.precio);
                const [min, max] = selectedPrecio.includes('+')
                    ? [parseInt(selectedPrecio.replace('+', '')), Infinity]
                    : selectedPrecio.split('-').map(Number);

                if (precio < min || precio > max) {
                    show = false;
                }
            }

            // Filtro por año
            if (selectedAnio && card.dataset.anio !== selectedAnio) {
                show = false;
            }

            card.style.display = show ? 'block' : 'none';
        });
    }

    // Eventos de filtros
    Object.values(filters).forEach(filter => {
        filter.addEventListener('change', filterVehicles);
    });

    // Limpiar filtros
    clearBtn.addEventListener('click', function() {
        Object.values(filters).forEach(filter => {
            filter.value = '';
        });
        vehicleCards.forEach(card => {
            card.style.display = 'block';
        });
    });
});
</script>

<?= $this->endSection() ?>