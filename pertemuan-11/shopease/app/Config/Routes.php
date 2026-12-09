<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Landing page dan halaman informasi
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'ContactController::index');
$routes->post('contact', 'ContactController::send');

// Katalog produk
$routes->get('catalog', 'ProductController::catalog');
$routes->get('category/(:segment)', 'ProductController::category/$1');
$routes->get('product/(:segment)', 'ProductController::detail/$1');

// Authentication
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->post('logout', 'AuthController::logout');

// Halaman akun untuk semua pengguna yang sudah login
$routes->get('account', 'AccountController::index', ['filter' => 'auth']);

// Halaman yang dibatasi berdasarkan role
$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
});
$routes->group('operator', ['filter' => 'auth:operator'], static function ($routes) {
    $routes->get('/', 'Operator\DashboardController::index');
});
