<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

//    $routes->get('candidato-testes/(:any)/(:num)', 'Home::index');
$routes->group('recrutamento-presencial-testes', static function ($routes) {
    $routes->post('verificar-teste/(:num)', 'Home::index');
    $routes->get('(:any)/(:num)', 'Home::index');
});
