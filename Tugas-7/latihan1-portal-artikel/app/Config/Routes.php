<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('artikel/(:num)', 'Home::detail/$1');

// Auth routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Admin routes (protected by auth:admin)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Articles CRUD
    $routes->get('articles', 'ArticleController::index');
    $routes->get('articles/create', 'ArticleController::create');
    $routes->post('articles/store', 'ArticleController::store');
    $routes->get('articles/edit/(:num)', 'ArticleController::edit/$1');
    $routes->post('articles/update/(:num)', 'ArticleController::update/$1');
    $routes->post('articles/delete/(:num)', 'ArticleController::delete/$1');

    // Users management
    $routes->get('users', 'UserController::index');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');
});

// User routes (protected by auth:user)
$routes->group('user', ['namespace' => 'App\Controllers\User', 'filter' => 'auth:user'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Own articles CRUD
    $routes->get('articles', 'ArticleController::index');
    $routes->get('articles/create', 'ArticleController::create');
    $routes->post('articles/store', 'ArticleController::store');
    $routes->get('articles/edit/(:num)', 'ArticleController::edit/$1');
    $routes->post('articles/update/(:num)', 'ArticleController::update/$1');
    $routes->post('articles/delete/(:num)', 'ArticleController::delete/$1');

    // Profile & Avatar
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
});
