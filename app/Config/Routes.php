<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Producto::index');
$routes->get('/producto', 'Producto::index');
$routes->get('/producto/create', 'Producto::create');
$routes->post('/producto/store', 'Producto::store');
$routes->get('/producto/delete/(:num)', 'Producto::delete/$1');
