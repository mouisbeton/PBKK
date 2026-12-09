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
