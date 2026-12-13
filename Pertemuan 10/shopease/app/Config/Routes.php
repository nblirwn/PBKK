<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('products', 'Product::index', ['as' => 'catalog']);
$routes->get('products/(:segment)', 'Product::show/$1', ['as' => 'product.detail']);
$routes->get('category/(:segment)', 'Product::category/$1', ['as' => 'category']);
$routes->get('login', 'Auth::login', ['as' => 'auth.login']);
$routes->get('register', 'Auth::register', ['as' => 'auth.register']);

$routes->set404Override(static function () {
    return view('errors/html/error_404', ['message' => 'Halaman yang kamu cari tidak ditemukan.']);
});
