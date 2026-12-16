<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Storefront & Live Search API Routes
$routes->get('/', 'Home::index');
$routes->get('api/menus', 'Home::apiMenus');
$routes->get('menu/(:segment)', 'Home::detail/$1');

// Booking Tempat (Publik & Customer)
$routes->get('booking', 'BookingController::index');
$routes->post('booking', 'BookingController::store');
$routes->post('booking/(:num)/cancel', 'BookingController::cancel/$1', ['filter' => 'auth']);

// Payment Gateway Midtrans (Booking DP Publik/Customer & Webhook Notifikasi)
$routes->post('payment/booking/(:num)/token', 'PaymentController::bookingToken/$1');
$routes->post('payment/booking/(:num)/check', 'PaymentController::checkBookingStatus/$1');
$routes->post('payment/booking/(:num)/demo-pay', 'PaymentController::demoPayBooking/$1');
$routes->post('payment/midtrans/notification', 'PaymentController::midtransNotification');

// Authentication Routes (Guest Only)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});

// Authenticated User Routes (All Roles)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');
});

// Customer Routes (Cart, Stepper, Checkout, Voucher, Favorites, Reviews, Reorder)
$routes->group('', ['filter' => ['auth', 'role:customer']], static function (RouteCollection $routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/set-qty', 'CartController::setQty');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');
    $routes->post('cart/clear', 'CartController::clear');

    $routes->post('favorites/toggle', 'FavoriteController::toggle');
    $routes->post('reviews/store', 'ReviewController::store');

    $routes->get('checkout', 'OrderController::checkout');
    $routes->post('checkout', 'OrderController::placeOrder');
    $routes->post('voucher/check', 'OrderController::checkVoucher');

    $routes->get('orders', 'OrderController::history');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
    $routes->post('orders/(:num)/reorder', 'OrderController::reorder/$1');

    // Payment Gateway Midtrans (Pesanan Customer)
    $routes->post('payment/order/(:num)/token', 'PaymentController::orderToken/$1');
    $routes->post('payment/order/(:num)/check', 'PaymentController::checkOrderStatus/$1');
    $routes->post('payment/order/(:num)/demo-pay', 'PaymentController::demoPayOrder/$1');
});

// Backoffice Routes (Admin & Kasir)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:admin,kasir']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Manajemen Pesanan (Admin & Kasir)
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/status', 'OrderController::updateStatus/$1');
    $routes->get('orders/(:num)/receipt', 'OrderController::receipt/$1');

    // Manajemen Booking Tempat (Admin & Kasir)
    $routes->get('reservations', 'ReservationController::index');
    $routes->post('reservations/(:num)/status', 'ReservationController::updateStatus/$1');

    // Laporan Transaksi (Admin & Kasir)
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export', 'ReportController::exportCsv');
    $routes->get('reports/print', 'ReportController::print');
});

// Admin-Only Master Data CRUD Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:admin']], static function (RouteCollection $routes) {
    // CRUD Kategori
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // CRUD Menu
    $routes->get('menus', 'MenuController::index');
    $routes->get('menus/create', 'MenuController::create');
    $routes->post('menus/store', 'MenuController::store');
    $routes->get('menus/edit/(:num)', 'MenuController::edit/$1');
    $routes->post('menus/update/(:num)', 'MenuController::update/$1');
    $routes->post('menus/delete/(:num)', 'MenuController::delete/$1');

    // CRUD Users
    $routes->get('users', 'UserController::index');
    $routes->get('users/create', 'UserController::create');
    $routes->post('users/store', 'UserController::store');
    $routes->get('users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');
});
