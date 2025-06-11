<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Atividades\Processos\Home;
use App\Controllers\Atividades\Scheduler;
use CodeIgniter\Router\RouteCollection;

$routes->group('scheduler-de-atividades', static function ($routes) {
    // Scheduler-Atividades
    $routes->get('/', [Scheduler::class, 'index'], ['as' => 'scheduler_de_atividades']);
    $routes->post('listar', [Scheduler::class, 'list'], ['as' => 'scheduler_de_atividades.list']);
    $routes->post('criar', [Scheduler::class, 'create'], ['as' => 'scheduler_de_atividades.create']);
    $routes->get('editar/(:num)', [Scheduler::class, 'edit'], ['as' => 'scheduler_de_atividades.edit']);
    $routes->put('atualizar/(:num)', [Scheduler::class, 'update'], ['as' => 'scheduler_de_atividades.update']);
    $routes->delete('excluir/(:num)', [Scheduler::class, 'delete'], ['as' => 'scheduler_de_atividades.delete']);
    $routes->get('visualizar-documentos/(:num)', [Scheduler::class, 'showDocuments'], ['as' => 'scheduler_de_atividades.show_documents']);
    $routes->get('imprimir', [Scheduler::class, 'print'], ['as' => 'scheduler_de_atividades.print']);
});
