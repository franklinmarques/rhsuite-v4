<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('recrutamento/testes', static function ($routes) {
    $routes->get('matematica', 'Home::index');
    $routes->get('raciocinio-logico', 'Home::index');
    $routes->get('portugues', 'Home::index');
    $routes->get('personalidade-eneagrama', 'Home::index');
    $routes->get('personalidade-jung', 'Home::index');
    $routes->get('personalidade-lifo', 'Home::index');
    $routes->get('digitacao', 'Home::index');
//        $routes->get('interpretacao', 'Home::index');
    $routes->get('entrevista', 'Home::index');
    $routes->get('preferencias', 'Home::index');
});
