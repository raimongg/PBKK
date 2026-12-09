<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================================================================
// 1. HALAMAN PUBLIK & KATALOG KONSER (Step 1 & 2 Customer)
// =========================================================================
$routes->get('/', 'HomeController::index');
$routes->get('/konser', 'HomeController::catalog');
$routes->get('/konser/(:segment)', 'HomeController::detail/$1');

// =========================================================================
// 2. AUTENTIKASI 4 PERAN (Customer, Organizer, Admin, Ticket Officer)
// =========================================================================
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

// =========================================================================
// 3. INTEGRASI PAYMENT GATEWAY WEBHOOK / CALLBACK (Step 4 -> 5)
// =========================================================================
$routes->post('/api/payment/webhook', 'PaymentWebhookController::handle');

// =========================================================================
// 4. MODUL CUSTOMER TERAUTENTIKASI (Step 3, 4, 5, 6)
// =========================================================================
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('/checkout/review', 'OrderController::review');
    $routes->post('/checkout', 'OrderController::checkout');
    $routes->get('/pesanan', 'OrderController::myOrders');
    $routes->get('/pesanan/(:num)', 'OrderController::show/$1');
    $routes->post('/pesanan/(:num)/bayar', 'OrderController::submitPayment/$1');
    $routes->post('/pesanan/(:num)/batal', 'OrderController::cancel/$1');
    $routes->get('/eticket/(:segment)', 'OrderController::eticket/$1');
});

// =========================================================================
// 5. PORTAL EVENT ORGANIZER (Buat Event, Kuota, Penjualan, Peserta, Laporan)
// =========================================================================
$routes->group('organizer', ['filter' => 'organizer', 'namespace' => 'App\Controllers\Organizer'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('acara', 'EventController::index');
    $routes->get('acara/tambah', 'EventController::create');
    $routes->post('acara/simpan', 'EventController::store');
    $routes->get('acara/edit/(:num)', 'EventController::edit/$1');
    $routes->post('acara/update/(:num)', 'EventController::update/$1');
    $routes->get('tiket', 'TicketTypeController::index');
    $routes->post('tiket/simpan', 'TicketTypeController::store');
    $routes->post('tiket/update/(:num)', 'TicketTypeController::update/$1');
    $routes->get('peserta', 'AttendeeController::index');
    $routes->get('laporan', 'ReportController::index');
    $routes->get('laporan/export-csv', 'ReportController::exportCsv');
});

// =========================================================================
// 6. PORTAL TICKET OFFICER (Step 7–10: Scan QR, 3-Check Validasi, Check-In, Rekap)
// =========================================================================
$routes->group('officer', ['filter' => 'officer', 'namespace' => 'App\Controllers\Officer'], static function ($routes) {
    $routes->get('/', 'ScannerController::index');
    $routes->post('cek', 'ScannerController::verify');
    $routes->post('checkin', 'ScannerController::checkin');
    $routes->get('rekap', 'ScannerController::recap');
});

// =========================================================================
// 7. DASHBOARD ADMIN SISTEM (User & Role, Verifikasi Organizer, Monitoring, Refund, Settings)
// =========================================================================
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');

    // Monitoring & Kelola Seluruh Acara
    $routes->get('acara', 'EventController::index');
    $routes->get('acara/tambah', 'EventController::create');
    $routes->post('acara/simpan', 'EventController::store');
    $routes->get('acara/edit/(:num)', 'EventController::edit/$1');
    $routes->post('acara/update/(:num)', 'EventController::update/$1');
    $routes->post('acara/hapus/(:num)', 'EventController::delete/$1');

    // Kelola Kategori Tiket
    $routes->get('tiket', 'TicketTypeController::index');
    $routes->post('tiket/simpan', 'TicketTypeController::store');
    $routes->post('tiket/update/(:num)', 'TicketTypeController::update/$1');
    $routes->post('tiket/hapus/(:num)', 'TicketTypeController::delete/$1');

    // Kelola Transaksi & Refund
    $routes->get('transaksi', 'OrderController::index');
    $routes->get('transaksi/(:num)', 'OrderController::show/$1');
    $routes->post('transaksi/(:num)/verifikasi', 'OrderController::approve/$1');
    $routes->post('transaksi/(:num)/tolak', 'OrderController::reject/$1');
    $routes->post('transaksi/(:num)/refund', 'OrderController::refund/$1');

    // Kelola Pembayaran & Log Webhook
    $routes->get('pembayaran', 'PaymentController::index');

    // Validasi E-Ticket (akses cepat dari Admin)
    $routes->get('validasi', 'CheckinController::index');
    $routes->post('validasi/cek', 'CheckinController::verify');
    $routes->post('validasi/checkin', 'CheckinController::checkin');

    // Kelola Pengguna, Peran & Verifikasi Organizer
    $routes->get('pengguna', 'UserController::index');
    $routes->post('pengguna/(:num)/toggle', 'UserController::toggleStatus/$1');
    $routes->post('pengguna/(:num)/role', 'UserController::updateRole/$1');
    $routes->get('organizer', 'UserController::organizers');
    $routes->post('organizer/(:num)/status', 'UserController::verifyOrganizer/$1');

    // Laporan, Email Log & Pengaturan Sistem
    $routes->get('laporan', 'ReportController::index');
    $routes->get('laporan/export-csv', 'ReportController::exportCsv');
    $routes->get('pengaturan', 'SettingController::index');
    $routes->post('pengaturan/simpan', 'SettingController::save');
});
