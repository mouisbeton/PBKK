<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Katalog publik
$routes->get('/', 'Katalog::index');
$routes->get('produk/(:segment)', 'Katalog::detail/$1');

// Keranjang belanja (disimpan di session)
$routes->get('keranjang', 'Keranjang::index');
$routes->post('keranjang', 'Keranjang::tambah');
$routes->post('keranjang/ubah', 'Keranjang::ubah');
$routes->post('keranjang/(:num)/hapus', 'Keranjang::hapus/$1');

// Autentikasi
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// Customer: checkout dan riwayat pesanan
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::proses');
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:segment)', 'Pesanan::detail/$1');
});

// Admin toko
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    foreach (['produk' => 'Produk', 'kategori' => 'Kategori'] as $path => $controller) {
        $routes->get($path, "{$controller}::index");
        $routes->get("{$path}/create", "{$controller}::create");
        $routes->post($path, "{$controller}::store");
        $routes->get("{$path}/(:num)/edit", "{$controller}::edit/$1");
        $routes->post("{$path}/(:num)", "{$controller}::update/$1");
        $routes->post("{$path}/(:num)/delete", "{$controller}::delete/$1");
    }
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->post('pesanan/(:num)/status', 'Pesanan::status/$1');
});
