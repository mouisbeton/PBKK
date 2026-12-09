<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik (Bootstrap 5)
$routes->get('/', 'Home::index');
$routes->get('matakuliah', 'Home::matakuliah');
$routes->get('matakuliah/(:segment)', 'Home::detail/$1');

// Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// Admin akademik (template SB Admin 2)
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'matakuliah' => 'Matakuliah'] as $path => $controller) {
        $routes->get($path, "{$controller}::index");
        $routes->get("{$path}/create", "{$controller}::create");
        $routes->post($path, "{$controller}::store");
        $routes->get("{$path}/(:num)/edit", "{$controller}::edit/$1");
        $routes->post("{$path}/(:num)", "{$controller}::update/$1");
        $routes->post("{$path}/(:num)/delete", "{$controller}::delete/$1");
    }
});

// Dosen: kelas yang diampu dan input nilai
$routes->group('dosen', ['filter' => 'auth:dosen', 'namespace' => 'App\Controllers\Dosen'], static function ($routes) {
    $routes->get('/', 'Kelas::index');
    $routes->get('kelas/(:num)', 'Kelas::nilai/$1');
    $routes->post('kelas/(:num)', 'Kelas::simpanNilai/$1');
});

// Mahasiswa: KRS dan KHS
$routes->group('mahasiswa', ['filter' => 'auth:mahasiswa', 'namespace' => 'App\Controllers\Mahasiswa'], static function ($routes) {
    $routes->get('krs', 'Krs::index');
    $routes->post('krs', 'Krs::ambil');
    $routes->post('krs/(:num)/delete', 'Krs::batal/$1');
    $routes->get('khs', 'Khs::index');
});
