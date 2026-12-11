<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Publik / Storefront
$routes->get('/', 'HomeController::index');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');

// Autentikasi (tamu hanya boleh membuka login/register via GuestFilter)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});

// Logout & Profil Akun (seluruh pengguna yang sudah login: customer, operator, admin)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::updateProfile');
    $routes->post('profile/password', 'ProfileController::updatePassword');
    $routes->get('payments/proof/(:num)', 'OrderController::paymentProof/$1');
});

// Area Customer (hanya role customer)
$routes->group('', ['filter' => 'role:customer'], static function (RouteCollection $routes) {
    // Keranjang
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    // Alamat pengiriman
    $routes->get('addresses', 'AddressController::index');
    $routes->post('addresses', 'AddressController::store');
    $routes->post('addresses/(:num)/default', 'AddressController::setDefault/$1');
    $routes->post('addresses/(:num)/delete', 'AddressController::delete/$1');

    // Checkout
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/process', 'CheckoutController::process');

    // Riwayat & Detail Pesanan Customer
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->get('orders/(:num)/invoice', 'OrderController::invoice/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::confirmComplete/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
});

// Area Admin (khusus Administrator)
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\DashboardController::index');

    // Kategori
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/(:num)/edit', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/toggle', 'Admin\CategoryController::toggle/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');

    // Produk
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/toggle', 'Admin\ProductController::toggle/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');

    // Verifikasi Pembayaran (khusus admin sesuai BR-007)
    $routes->post('orders/(:num)/verify-payment', 'Admin\OrderController::verifyPayment/$1');

    // Manajemen Pengguna
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/(:num)/toggle', 'Admin\UserController::toggle/$1');

    // Manajemen Stok & Mutasi
    $routes->get('stock', 'Admin\StockController::index');
    $routes->post('stock/(:num)/adjust', 'Admin\StockController::adjust/$1');

    // Pengaturan Toko
    $routes->get('settings', 'Admin\SettingController::index');
    $routes->post('settings/update', 'Admin\SettingController::update');

    // Laporan Penjualan
    $routes->get('reports', 'Admin\ReportController::index');
    $routes->get('reports/export', 'Admin\ReportController::exportCsv');
});

// Area Operasional Pesanan (Administrator & Operator sesuai hak akses)
$routes->group('admin', ['filter' => 'role:admin,operator'], static function (RouteCollection $routes) {
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->get('orders/(:num)/invoice', 'Admin\OrderController::invoice/$1');
    $routes->post('orders/(:num)/fulfillment', 'Admin\OrderController::updateFulfillment/$1');
});
