<?php

use CodeIgniter\Router\RouteCollection;

$routes->setAutoRoute(false);

$routes->get('/', 'HomeController::index');
$routes->get('welcome', 'WelcomeController::index');
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');
$routes->post('contact', 'PageController::sendMessage');

$routes->get('venues', 'VenueController::index');
$routes->get('venues/(:segment)', 'VenueController::show/$1');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout');

$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('/', 'DashboardController::index');

    $routes->get('venues', 'VenueController::index');
    $routes->get('venues/new', 'VenueController::new');
    $routes->post('venues', 'VenueController::create');
    $routes->get('venues/(:num)/edit', 'VenueController::edit/$1');
    $routes->post('venues/(:num)', 'VenueController::update/$1');
    $routes->post('venues/(:num)/delete', 'VenueController::delete/$1');

    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::create');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');

    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings/(:num)/status', 'BookingController::updateStatus/$1');
});

$routes->group('member', ['filter' => ['auth', 'role:member'], 'namespace' => 'App\Controllers\Member'], static function (RouteCollection $routes): void {
    $routes->get('/', 'DashboardController::index');
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/new/(:num)', 'BookingController::new/$1');
    $routes->post('bookings', 'BookingController::create');
    $routes->post('bookings/(:num)/cancel', 'BookingController::cancel/$1');
});

$routes->set404Override(static function () {
    return view('errors/notfound');
});
