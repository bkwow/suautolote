<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Ruta por defecto - Sitio web público
$routes->get('/', 'Home::index');

// Rutas del sitio web público
$routes->get('servicios', 'Home::servicios');
$routes->get('catalogo', 'Home::catalogo');
$routes->get('calculadora', 'Home::calculadora');
$routes->get('proceso', 'Home::proceso');
$routes->get('testimonios', 'Home::testimonios');
$routes->get('contacto', 'Home::contacto');
$routes->get('pre-aprobacion', 'Home::preAprobacion');

// Rutas de autenticación - Área de usuario
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('registro', 'Auth::registro');
$routes->post('registro', 'Auth::registro');
$routes->get('logout', 'Auth::logout');

// Área de usuario (clientes)
$routes->group('usuario', static function ($routes) {
    $routes->get('/', 'Usuario::index');
    $routes->get('perfil', 'Usuario::perfil');
    $routes->post('perfil', 'Usuario::perfil');
    $routes->get('documentos', 'Usuario::documentos');
    $routes->get('reportes', 'Usuario::reportes');
});

// Rutas de autenticación
$routes->group('auth', static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('logout', 'Auth::logout');
    $routes->get('registro', 'Auth::registro');
    $routes->post('registro', 'Auth::registro');
});

// Rutas del área administrativa
$routes->group('admin', static function ($routes) {
    // Dashboard
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/estadisticas', 'Dashboard::estadisticas');

    // Vehículos
    $routes->group('vehiculos', static function ($routes) {
        $routes->get('/', 'Vehiculos::index');
        $routes->get('crear', 'Vehiculos::crear');
        $routes->post('crear', 'Vehiculos::crear');
        $routes->get('ver/(:num)', 'Vehiculos::ver/$1');
        $routes->get('editar/(:num)', 'Vehiculos::editar/$1');
        $routes->post('editar/(:num)', 'Vehiculos::editar/$1');
        $routes->get('eliminar/(:num)', 'Vehiculos::eliminar/$1');
        $routes->get('disponibles', 'Vehiculos::disponibles');
    });

    // Clientes
    $routes->group('clientes', static function ($routes) {
        $routes->get('/', 'Clientes::index');
        $routes->get('crear', 'Clientes::crear');
        $routes->post('crear', 'Clientes::crear');
        $routes->get('ver/(:num)', 'Clientes::ver/$1');
        $routes->get('editar/(:num)', 'Clientes::editar/$1');
        $routes->post('editar/(:num)', 'Clientes::editar/$1');
        $routes->get('buscar', 'Clientes::buscar');
    });

    // Créditos
    $routes->group('creditos', static function ($routes) {
        $routes->get('/', 'Creditos::index');
        $routes->get('crear', 'Creditos::crear');
        $routes->post('crear', 'Creditos::crear');
        $routes->get('ver/(:num)', 'Creditos::ver/$1');
        $routes->get('aprobar/(:num)', 'Creditos::aprobar/$1');
        $routes->post('rechazar/(:num)', 'Creditos::rechazar/$1');
        $routes->post('calcular-cuota', 'Creditos::calcularCuota');
    });

    // Ventas
    $routes->group('ventas', static function ($routes) {
        $routes->get('/', 'Ventas::index');
        $routes->get('crear/(:num)', 'Ventas::crear/$1');
        $routes->post('crear/(:num)', 'Ventas::crear/$1');
        $routes->get('ver/(:num)', 'Ventas::ver/$1');
        $routes->get('completar/(:num)', 'Ventas::completar/$1');
    });

    // Pagos
    $routes->group('pagos', static function ($routes) {
        $routes->get('/', 'Pagos::index');
        $routes->get('credito/(:num)', 'Pagos::porCredito/$1');
        $routes->get('registrar/(:num)', 'Pagos::registrar/$1');
        $routes->post('registrar/(:num)', 'Pagos::registrar/$1');
        $routes->get('vencidos', 'Pagos::vencidos');
        $routes->get('generar-cuotas/(:num)', 'Pagos::generarCuotas/$1');
    });

    // Reportes
    $routes->group('reportes', static function ($routes) {
        $routes->get('/', 'Reportes::index');
        $routes->get('ventas', 'Reportes::ventas');
        $routes->get('creditos', 'Reportes::creditos');
        $routes->get('cobranza', 'Reportes::cobranza');
        $routes->get('inventario', 'Reportes::inventario');
    });
});
