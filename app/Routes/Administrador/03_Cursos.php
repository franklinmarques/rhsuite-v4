<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Biblioteca;
use App\Controllers\DocumentosTipos;
use App\Controllers\Empresas;
use CodeIgniter\Router\RouteCollection;

$routes->group('treinamentos', ['namespace' => 'App\Controllers\Cursos'], static function ($routes) {
    $routes->get('/', 'Home::index', ['as' => 'treinamentos']);

    $routes->group('treinamentos-de-clientes', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'treinamentos_de_clientes']);
    });
});
