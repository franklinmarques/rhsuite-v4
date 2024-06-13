<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Empresas;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => 'administrador'], static function ($routes) {

    $routes->group('empresas', static function ($routes) {
        $routes->get('/', [Empresas::class, 'index'], ['as' => 'empresas']);
        $routes->post('listar', [Empresas::class, 'list'], ['as' => 'empresas.list']);
        $routes->get('nova', [Empresas::class, 'new'], ['as' => 'empresas.new']);
        $routes->get('(:num)', [Empresas::class, 'edit'], ['as' => 'empresas.edit']);
        $routes->post('/', [Empresas::class, 'create'], ['as' => 'empresas.create']);
        $routes->put('(:num)', [Empresas::class, 'update'], ['as' => 'empresas.update']);
        $routes->put('atualizar-senha/(:num)', [Empresas::class, 'updateSenha'], ['as' => 'empresas.update_password']);
        $routes->delete('(:num)', [Empresas::class, 'delete'], ['as' => 'empresas.delete']);
    });
});
