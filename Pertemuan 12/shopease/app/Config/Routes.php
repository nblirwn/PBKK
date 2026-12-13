<?php

use CodeIgniter\Router\RouteCollection;

$routes->set404Override(static function () {
    return view('errors/html/error_404', ['message' => 'Halaman yang kamu cari tidak ditemukan.']);
});


$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('products', 'Product::index', ['as' => 'catalog']);
$routes->get('products/(:segment)', 'Product::show/$1', ['as' => 'product.detail']);
$routes->get('category/(:segment)', 'Product::category/$1', ['as' => 'category']);


$routes->get('login', 'Auth::login', ['as' => 'auth.login']);
$routes->post('login', 'Auth::attemptLogin', ['as' => 'auth.attempt']);
$routes->get('register', 'Auth::register', ['as' => 'auth.register']);
$routes->post('register', 'Auth::attemptRegister', ['as' => 'auth.store']);
$routes->post('logout', 'Auth::logout', ['as' => 'auth.logout']);


$routes->group('account', ['filter' => 'auth'], static function ($routes) {
    
    $routes->get('cart', 'Cart::index', ['as' => 'cart']);
    $routes->post('cart', 'Cart::add', ['as' => 'cart.add']);
    $routes->post('cart/(:num)', 'Cart::update/$1', ['as' => 'cart.update']);
    $routes->post('cart/(:num)/delete', 'Cart::remove/$1', ['as' => 'cart.remove']);

    
    $routes->get('addresses', 'Address::index', ['as' => 'address.index']);
    $routes->get('addresses/new', 'Address::create', ['as' => 'address.create']);
    $routes->get('addresses/(:num)/edit', 'Address::edit/$1', ['as' => 'address.edit']);
    $routes->post('addresses', 'Address::store', ['as' => 'address.store']);
    $routes->post('addresses/(:num)/update', 'Address::update/$1', ['as' => 'address.update']);
    $routes->post('addresses/(:num)/delete', 'Address::delete/$1', ['as' => 'address.delete']);

    
    $routes->get('checkout', 'Checkout::index', ['as' => 'checkout']);
    $routes->post('checkout', 'Checkout::store', ['as' => 'checkout.store']);
    $routes->get('orders', 'Order::index', ['as' => 'order.index']);
    $routes->get('orders/(:num)', 'Order::show/$1', ['as' => 'order.show']);
    $routes->post('orders/(:num)/cancel', 'Order::cancel/$1', ['as' => 'order.cancel']);
    $routes->post('orders/(:num)/confirm', 'Order::confirm/$1', ['as' => 'order.confirm']);

    
    $routes->post('orders/(:num)/payment', 'Payment::upload/$1', ['as' => 'payment.upload']);
    $routes->get('payment/proof/(:num)', 'Payment::proof/$1', ['as' => 'payment.proof']);
});


$routes->group('admin', ['filter' => 'auth:admin,operator'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index', ['as' => 'admin.dashboard']);

    $routes->get('orders', 'Admin\Order::index', ['as' => 'admin.order.index']);
    $routes->get('orders/(:num)', 'Admin\Order::show/$1', ['as' => 'admin.order.show']);
    $routes->post('orders/(:num)/cancel', 'Admin\Order::cancel/$1', ['as' => 'admin.order.cancel']);

    $routes->get('shipments', 'Admin\Shipment::index', ['as' => 'admin.shipment.index']);
    $routes->post('shipments', 'Admin\Shipment::store', ['as' => 'admin.shipment.store']);

    $routes->get('stock', 'Admin\Stock::index', ['as' => 'admin.stock']);
    $routes->post('stock', 'Admin\Stock::update', ['as' => 'admin.stock.update']);
});


$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    
    $routes->get('payments', 'Admin\Payment::index', ['as' => 'admin.payment.index']);
    $routes->post('payments/(:num)/approve', 'Admin\Payment::approve/$1', ['as' => 'admin.payment.approve']);
    $routes->post('payments/(:num)/reject', 'Admin\Payment::reject/$1', ['as' => 'admin.payment.reject']);

    
    $routes->get('categories', 'Admin\Category::index', ['as' => 'admin.category.index']);
    $routes->post('categories', 'Admin\Category::store', ['as' => 'admin.category.store']);
    $routes->post('categories/(:num)/update', 'Admin\Category::update/$1', ['as' => 'admin.category.update']);
    $routes->post('categories/(:num)/delete', 'Admin\Category::delete/$1', ['as' => 'admin.category.delete']);

    $routes->get('products', 'Admin\Product::index', ['as' => 'admin.product.index']);
    $routes->get('products/new', 'Admin\Product::create', ['as' => 'admin.product.create']);
    $routes->post('products', 'Admin\Product::store', ['as' => 'admin.product.store']);
    $routes->get('products/(:num)/edit', 'Admin\Product::edit/$1', ['as' => 'admin.product.edit']);
    $routes->post('products/(:num)/update', 'Admin\Product::update/$1', ['as' => 'admin.product.update']);
    $routes->post('products/(:num)/delete', 'Admin\Product::delete/$1', ['as' => 'admin.product.delete']);

    
    $routes->get('customers', 'Admin\Customer::index', ['as' => 'admin.customer.index']);
    $routes->get('customers/(:num)', 'Admin\Customer::show/$1', ['as' => 'admin.customer.show']);

    
    $routes->get('report', 'Admin\Report::index', ['as' => 'admin.report']);
    $routes->get('report/csv', 'Admin\Report::csv', ['as' => 'admin.report.csv']);
});
