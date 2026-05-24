<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Vehiculos::index');
$routes->get('vehiculos', 'Vehiculos::index');
$routes->get('vehiculos/create', 'Vehiculos::create');
$routes->post('vehiculos/store', 'Vehiculos::store');
$routes->get('vehiculos/edit/(:num)', 'Vehiculos::edit/$1');
$routes->post('vehiculos/update/(:num)', 'Vehiculos::update/$1');
$routes->get('vehiculos/delete/(:num)', 'Vehiculos::delete/$1');
