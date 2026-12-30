<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('welcomepage', '\App\Modules\WelcomePage\Controllers\Welcomepage::index');
$routes->get('WelcomePage/Welcomepage', '\App\Modules\WelcomePage\Controllers\Welcomepage::index');
$routes->get('dashboard/dashboard', '\App\Modules\Dashboard\Controllers\Dashboard::index');
$routes->get('dashboard/dashboard/rows', '\App\Modules\Dashboard\Controllers\Dashboard::rows');
