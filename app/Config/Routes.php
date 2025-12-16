<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'Costsheet::index');
$routes->post('costsheet/save', 'Costsheet::save');
$routes->get('costsheet/pdf/(:num)', 'Costsheet::pdf/$1');
$routes->get('check-db', 'CheckDB::index');
