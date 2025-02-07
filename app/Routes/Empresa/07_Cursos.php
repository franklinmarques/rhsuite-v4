<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('treinamentos', ['namespace' => 'App\Controllers\Cursos'], static function ($routes) {
    $routes->get('/', 'Home::index', ['as' => 'treinamentos']);

    $routes->group('treinamentos-de-clientes', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'treinamentos_de_clientes']);
    });

    $routes->group('pilulas-de-conhecimento', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'pilulas_de_conhecimento']);
    });
});
