<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Routes
$routes->get('/', 'CatalogController::index');
$routes->get('katalog', 'CatalogController::catalog');
$routes->get('buku/(:num)', 'CatalogController::detail/$1');

// Authentication Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Admin Routes (Pustakawan)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Books CRUD
    $routes->get('books', 'BookController::index');
    $routes->get('books/create', 'BookController::create');
    $routes->post('books/store', 'BookController::store');
    $routes->get('books/edit/(:num)', 'BookController::edit/$1');
    $routes->post('books/update/(:num)', 'BookController::update/$1');
    $routes->post('books/delete/(:num)', 'BookController::delete/$1');

    // Members CRUD
    $routes->get('members', 'MemberController::index');
    $routes->get('members/create', 'MemberController::create');
    $routes->post('members/store', 'MemberController::store');
    $routes->get('members/edit/(:num)', 'MemberController::edit/$1');
    $routes->post('members/update/(:num)', 'MemberController::update/$1');
    $routes->post('members/delete/(:num)', 'MemberController::delete/$1');

    // Borrowings Management
    $routes->get('borrowings', 'BorrowingController::index');
    $routes->post('borrowings/approve/(:num)', 'BorrowingController::approve/$1');
    $routes->post('borrowings/return/(:num)', 'BorrowingController::returnBook/$1');
    $routes->post('borrowings/reject/(:num)', 'BorrowingController::reject/$1');
    $routes->post('borrowings/delete/(:num)', 'BorrowingController::delete/$1');
});

// Member Routes (Anggota)
$routes->group('member', ['namespace' => 'App\Controllers\Member', 'filter' => 'auth:member'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('borrowings', 'BorrowingController::index');
    $routes->post('borrowings/request/(:num)', 'BorrowingController::request/$1');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
});
