<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Ead\Clientes;
use App\Controllers\Ead\Cursos;
use CodeIgniter\Router\RouteCollection;

$routes->group('treinamentos', static function ($routes) {
    $routes->get('/', [Cursos::class, 'index'], ['as' => 'treinamentos']);
    $routes->get('listar', [Cursos::class, 'list'], ['as' => 'treinamentos.list']);
    $routes->get('(:num)', [Cursos::class, 'edit'], ['as' => 'treinamentos.edit']);
    $routes->post('/', [Cursos::class, 'create'], ['as' => 'treinamentos.create']);
    $routes->post('(:num)', [Cursos::class, 'update'], ['as' => 'treinamentos.update']);
    $routes->delete('(:num)', [Cursos::class, 'delete'], ['as' => 'treinamentos.delete']);
});

$routes->group('treinamentos-de-clientes', static function ($routes) {
    $routes->get('/', [Clientes::class, 'index'], ['as' => 'treinamentos_de_clientes']);
});
