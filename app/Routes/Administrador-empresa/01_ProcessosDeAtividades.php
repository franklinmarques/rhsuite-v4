<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Atividades\Processos\Home;
use CodeIgniter\Router\RouteCollection;

$routes->group('processos-de-atividades', static function ($routes) {
    $routes->get('/', [Home::class, 'index'], ['as' => 'processos_de_atividades']);
    $routes->post('atualizar-filtros', [Home::class, 'getFilters'], ['as' => 'processos_de_atividades.filters']);
    $routes->post('listar', [Home::class, 'list'], ['as' => 'processos_de_atividades.list']);
    $routes->post('criar', [Home::class, 'create'], ['as' => 'processos_de_atividades.create']);
    $routes->get('editar/(:num)', [Home::class, 'edit'], ['as' => 'processos_de_atividades.edit']);
    $routes->put('atualizar/(:num)', [Home::class, 'update'], ['as' => 'processos_de_atividades.update']);
    $routes->delete('excluir/(:num)', [Home::class, 'delete'], ['as' => 'processos_de_atividades.delete']);
});
