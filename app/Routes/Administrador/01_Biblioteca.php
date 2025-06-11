<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Biblioteca;
use CodeIgniter\Router\RouteCollection;

$routes->group('biblioteca', static function ($routes) {
    $routes->get('/', [Biblioteca::class, 'index'], ['as' => 'biblioteca']);
    $routes->post('listar', [Biblioteca::class, 'list'], ['as' => 'biblioteca.list']);
    $routes->get('nova', [Biblioteca::class, 'new'], ['as' => 'biblioteca.new']);
    $routes->get('(:num)', [Biblioteca::class, 'edit'], ['as' => 'biblioteca.edit']);
    $routes->post('/', [Biblioteca::class, 'create'], ['as' => 'biblioteca.create']);
    $routes->put('(:num)', [Biblioteca::class, 'update'], ['as' => 'biblioteca.update']);
    $routes->delete('(:num)', [Biblioteca::class, 'delete'], ['as' => 'biblioteca.delete']);
});
