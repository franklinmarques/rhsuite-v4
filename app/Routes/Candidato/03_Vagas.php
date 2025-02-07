<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('vagas', static function ($routes) {
    $routes->get('consultar-cep', 'Home::index');
    $routes->get('visualizar-detalhes', 'Home::index');
});
