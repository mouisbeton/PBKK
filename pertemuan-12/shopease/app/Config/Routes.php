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

// Product Management: Administrator dan Operator
$routes->group('admin', ['filter' => 'auth:admin,operator', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/stock/(:num)', 'ProductController::updateStock/$1');
    $routes->post('products/images/primary/(:num)', 'ProductController::setPrimaryImage/$1');
    $routes->post('products/images/delete/(:num)', 'ProductController::deleteImage/$1');

    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');
});

// Latihan: data karyawan, hanya Administrator
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('employees', 'EmployeeController::index');
    $routes->get('employees/create', 'EmployeeController::create');
    $routes->post('employees/store', 'EmployeeController::store');
    $routes->get('employees/edit/(:num)', 'EmployeeController::edit/$1');
    $routes->post('employees/update/(:num)', 'EmployeeController::update/$1');
    $routes->post('employees/delete/(:num)', 'EmployeeController::delete/$1');
    $routes->post('employees/restore/(:num)', 'EmployeeController::restore/$1');
});
