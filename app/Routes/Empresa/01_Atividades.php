<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Atividades\Processos\Home;
use App\Controllers\Atividades\Scheduler;
use CodeIgniter\Router\RouteCollection;

$routes->group('atividades', static function ($routes) {
    // Scheduler-Atividades
    $routes->group('scheduler', static function ($routes) {
        $routes->get('/', [Scheduler::class, 'index'], ['as' => 'scheduler']);
        $routes->post('listar', [Scheduler::class, 'list'], ['as' => 'scheduler.list']);
        $routes->post('criar', [Scheduler::class, 'create'], ['as' => 'scheduler.create']);
        $routes->get('editar/(:num)', [Scheduler::class, 'edit'], ['as' => 'scheduler.edit']);
        $routes->put('atualizar/(:num)', [Scheduler::class, 'update'], ['as' => 'scheduler.update']);
        $routes->delete('excluir/(:num)', [Scheduler::class, 'delete'], ['as' => 'scheduler.delete']);
        $routes->get('visualizar-documentos/(:num)', [Scheduler::class, 'showDocuments'], ['as' => 'scheduler.show_documents']);
        $routes->get('imprimir', [Scheduler::class, 'print'], ['as' => 'scheduler.print']);
    });

    // Processos de atividades
    $routes->group('processos', static function ($routes) {
        $routes->get('/', [Home::class, 'index'], ['as' => 'processos_de_atividades']);
        $routes->post('atualizar-filtros', [Home::class, 'getFilters'], ['as' => 'processos_de_atividades.filters']);
        $routes->post('listar', [Home::class, 'list'], ['as' => 'processos_de_atividades.list']);
        $routes->post('criar', [Home::class, 'create'], ['as' => 'processos_de_atividades.create']);
        $routes->get('editar/(:num)', [Home::class, 'edit'], ['as' => 'processos_de_atividades.edit']);
        $routes->put('atualizar/(:num)', [Home::class, 'update'], ['as' => 'processos_de_atividades.update']);
        $routes->delete('excluir/(:num)', [Home::class, 'delete'], ['as' => 'processos_de_atividades.delete']);
    });
});
