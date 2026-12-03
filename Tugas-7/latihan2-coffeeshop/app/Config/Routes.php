<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Shop & Catalog Routes
$routes->get('/', 'ShopController::index');
$routes->get('etalase', 'ShopController::catalog');
$routes->get('menu/(:num)', 'ShopController::detail/$1');

// Shopping Cart (Session-based)
$routes->get('keranjang', 'CartController::index');
$routes->post('keranjang/tambah/(:num)', 'CartController::add/$1');
$routes->post('keranjang/update', 'CartController::update');
$routes->post('keranjang/hapus/(:num)', 'CartController::remove/$1');

// Authentication Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Admin Panel Routes (Barista / Owner)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Menus CRUD
    $routes->get('menus', 'MenuController::index');
    $routes->get('menus/create', 'MenuController::create');
    $routes->post('menus/store', 'MenuController::store');
    $routes->get('menus/edit/(:num)', 'MenuController::edit/$1');
    $routes->post('menus/update/(:num)', 'MenuController::update/$1');
    $routes->post('menus/delete/(:num)', 'MenuController::delete/$1');

    // Orders Management
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/detail/(:num)', 'OrderController::detail/$1');
    $routes->post('orders/status/(:num)', 'OrderController::updateStatus/$1');
    $routes->post('orders/delete/(:num)', 'OrderController::delete/$1');
});

// Customer Panel Routes
$routes->group('customer', ['namespace' => 'App\Controllers\Customer', 'filter' => 'auth:customer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->post('checkout', 'OrderController::checkout');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/detail/(:num)', 'OrderController::detail/$1');
});
