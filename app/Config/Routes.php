<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/garduinduk', 'GarduInduk::index');
$routes->get('/dbtest', 'DbTest::index');
