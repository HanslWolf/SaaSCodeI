<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');


// ===============================
// AUTH
// ===============================
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');


// ===============================
// REGISTRO DE MICROEMPRESA (TENANT)
// ===============================
$routes->get('registro', 'RegistroController::form');
$routes->post('registro', 'RegistroController::store');


// ===============================
// RECUPERACIÓN DE CONTRASEÑA
// ===============================
$routes->get('forgot', 'PasswordController::forgotForm');
$routes->post('forgot', 'PasswordController::sendLink');
$routes->get('reset/(:any)', 'PasswordController::resetForm/$1');
$routes->post('reset/(:any)', 'PasswordController::update/$1');


// ===============================
// RUTA PRUEBA PLANTILLA (PUBLICA)
// ===============================
$routes->get('test-template', function () {
    return view('test_celestial', ['title' => 'Test Celestial']);
});


// ===============================
// TIENDA ONLINE (PUBLIC)
// ===============================
$routes->get('tienda/(:num)', 'Tienda\TiendaController::catalogo/$1'); // microempresa_id
$routes->post('tienda/(:num)/carrito/add', 'Tienda\TiendaController::add/$1');
$routes->get('tienda/(:num)/carrito', 'Tienda\TiendaController::carrito/$1');
$routes->post('tienda/(:num)/carrito/update', 'Tienda\TiendaController::update/$1');
$routes->post('tienda/(:num)/carrito/remove', 'Tienda\TiendaController::remove/$1');

$routes->get('tienda/(:num)/checkout', 'Tienda\TiendaController::checkout/$1');
$routes->post('tienda/(:num)/checkout', 'Tienda\TiendaController::crearVenta/$1');

$routes->get('tienda/venta/(:num)', 'Tienda\TiendaController::verVenta/$1'); // muestra QR + estado
$routes->get('tienda/venta/(:num)/pdf/(:any)', 'Tienda\TiendaController::pdf/$1/$2'); // token


// ===============================
// DASHBOARDS POR ROL
// ===============================
$routes->get('microempresa/dashboard', 'MicroempresaDashboardController::index', ['filter' => 'auth']);
$routes->get('vendedor/dashboard', 'VendedorDashboardController::index', ['filter' => 'auth']);


// ===============================
// CONFIGURACIÓN DE MICROEMPRESA
// ===============================
$routes->get('microempresa/config', 'MicroempresaConfigController::index', ['filter' => 'auth']);
$routes->post('microempresa/config', 'MicroempresaConfigController::update', ['filter' => 'auth']);


// ===============================
// ✅ MICROEMPRESA (todo aquí)
// ===============================
$routes->group('microempresa', ['filter' => 'auth'], function ($routes) {

    // -------- CATEGORIAS
    $routes->get('categorias', 'Microempresa\CategoriasController::index');
    $routes->get('categorias/create', 'Microempresa\CategoriasController::create');
    $routes->post('categorias', 'Microempresa\CategoriasController::store');
    $routes->get('categorias/(:num)/edit', 'Microempresa\CategoriasController::edit/$1');
    $routes->post('categorias/(:num)/update', 'Microempresa\CategoriasController::update/$1');
    $routes->post('categorias/(:num)/delete', 'Microempresa\CategoriasController::delete/$1');

    // -------- PRODUCTOS
    $routes->get('productos', 'Microempresa\ProductosController::index');
    $routes->get('productos/create', 'Microempresa\ProductosController::create');
    $routes->post('productos', 'Microempresa\ProductosController::store');
    $routes->get('productos/(:num)/edit', 'Microempresa\ProductosController::edit/$1');
    $routes->post('productos/(:num)/update', 'Microempresa\ProductosController::update/$1');
    $routes->post('productos/(:num)/delete', 'Microempresa\ProductosController::delete/$1');
    $routes->post('productos/(:num)/toggle', 'Microempresa\ProductosController::toggle/$1');

    // -------- PROVEEDORES
    $routes->get('proveedores', 'Microempresa\ProveedoresController::index');
    $routes->get('proveedores/create', 'Microempresa\ProveedoresController::create');
    $routes->post('proveedores', 'Microempresa\ProveedoresController::store');
    $routes->get('proveedores/(:num)/edit', 'Microempresa\ProveedoresController::edit/$1');
    $routes->post('proveedores/(:num)/update', 'Microempresa\ProveedoresController::update/$1');
    $routes->post('proveedores/(:num)/toggle', 'Microempresa\ProveedoresController::toggle/$1');
    $routes->post('proveedores/(:num)/delete', 'Microempresa\ProveedoresController::delete/$1');

    // Productos que suministra
    $routes->get('proveedores/(:num)/productos', 'Microempresa\ProveedoresController::productos/$1');
    $routes->post('proveedores/(:num)/productos', 'Microempresa\ProveedoresController::guardarProductos/$1');

    // -------- COMPRAS
    $routes->get('compras', 'Microempresa\ComprasController::index');
    $routes->get('compras/create', 'Microempresa\ComprasController::create');
    $routes->post('compras', 'Microempresa\ComprasController::store');
    $routes->get('compras/(:num)', 'Microempresa\ComprasController::show/$1');

    // -------- INVENTARIO
    $routes->get('inventario', 'Microempresa\InventarioController::index');
    $routes->get('inventario/inicial', 'Microempresa\InventarioController::inicialForm');
    $routes->post('inventario/inicial', 'Microempresa\InventarioController::inicialSave');
    $routes->get('inventario/(:num)/ajuste', 'Microempresa\InventarioController::ajusteForm/$1');
    $routes->post('inventario/(:num)/ajuste', 'Microempresa\InventarioController::ajusteSave/$1');
    $routes->get('inventario/(:num)/movimientos', 'Microempresa\InventarioController::movimientos/$1');

    // -------- CLIENTES
    $routes->get('clientes', 'Microempresa\ClientesController::index');
    $routes->get('clientes/create', 'Microempresa\ClientesController::create');
    $routes->post('clientes', 'Microempresa\ClientesController::store');
    $routes->get('clientes/(:num)/edit', 'Microempresa\ClientesController::edit/$1');
    $routes->post('clientes/(:num)/update', 'Microempresa\ClientesController::update/$1');
    $routes->post('clientes/(:num)/toggle', 'Microempresa\ClientesController::toggle/$1');
    $routes->post('clientes/(:num)/delete', 'Microempresa\ClientesController::delete/$1');
    $routes->get('clientes/(:num)/historial', 'Microempresa\ClientesController::historial/$1');
    $routes->get('clientes/search', 'Microempresa\ClientesController::search');

    // -------- VENTAS (POS)
    $routes->get('ventas', 'Microempresa\VentasController::index');
    $routes->get('ventas/create', 'Microempresa\VentasController::create');
    $routes->post('ventas', 'Microempresa\VentasController::store');
    $routes->get('ventas/(:num)', 'Microempresa\VentasController::show/$1');

    // -------- VENTAS ONLINE (BACKOFFICE)
    $routes->get('ventas-online', 'Microempresa\VentasOnlineController::index');
    $routes->get('ventas-online/(:num)', 'Microempresa\VentasOnlineController::show/$1');
    $routes->post('ventas-online/(:num)/pagar', 'Microempresa\VentasOnlineController::marcarPagado/$1');
    $routes->post('ventas-online/(:num)/entregar', 'Microempresa\VentasOnlineController::marcarEntregado/$1');
    $routes->post('ventas-online/(:num)/cancelar', 'Microempresa\VentasOnlineController::cancelar/$1');
});


// ===============================
// ✅ VENDEDOR (POS)
// ===============================
$routes->group('vendedor', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'VendedorDashboardController::index');

    // POS
    $routes->get('ventas', 'Vendedor\VentasController::index');
    $routes->post('ventas', 'Vendedor\VentasController::store');

    // historial / detalle
    $routes->get('ventas/historial', 'Vendedor\VentasController::historial');
    $routes->get('ventas/(:num)', 'Vendedor\VentasController::show/$1');
});


// ===============================
// ✅ ADMIN
// ===============================
$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    // Usuarios
    $routes->get('users', 'AdminUsersController::index');
    $routes->get('users/create', 'AdminUsersController::create');
    $routes->post('users', 'AdminUsersController::store');
    $routes->get('users/(:num)/edit', 'AdminUsersController::edit/$1');
    $routes->post('users/(:num)/update', 'AdminUsersController::update/$1');
    $routes->post('users/(:num)/toggle', 'AdminUsersController::toggle/$1');
    $routes->get('users/(:num)/password', 'AdminUsersController::passwordForm/$1');
    $routes->post('users/(:num)/password', 'AdminUsersController::updatePassword/$1');

    // Planes
    $routes->get('planes', 'AdminPlanesController::index');
    $routes->post('planes/(:num)/toggle', 'AdminPlanesController::toggle/$1');

    // Microempresas (activar / desactivar)
    $routes->get('empresas', 'AdminEmpresasController::index');
    $routes->post('empresas/(:num)/toggle', 'AdminEmpresasController::toggle/$1');
});
