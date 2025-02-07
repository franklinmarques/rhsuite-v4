<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Plataforma\Backups;
use App\Controllers\Plataforma\DocumentosTermos;
use App\Controllers\Plataforma\GestaoDeProcessos;
use App\Controllers\Plataforma\LogsDeAcessos;
use App\Controllers\Plataforma\PaginasVisitadas;
use CodeIgniter\Router\RouteCollection;

$routes->group('plataforma', static function ($routes) {
    $routes->group('gestao-de-processos', static function ($routes) {
        $routes->get('/', [GestaoDeProcessos::class, 'index'], ['as' => 'gestao_de_processos']);
        $routes->post('listar', [GestaoDeProcessos::class, 'list'], ['as' => 'gestao_de_processos.list']);
        $routes->post('criar', [GestaoDeProcessos::class, 'create'], ['as' => 'gestao_de_processos.create']);
        $routes->get('editar/(:num)', [GestaoDeProcessos::class, 'edit'], ['as' => 'gestao_de_processos.edit']);
        $routes->put('atualizar/(:num)', [GestaoDeProcessos::class, 'update'], ['as' => 'gestao_de_processos.update']);
        $routes->delete('excluir/(:num)', [GestaoDeProcessos::class, 'delete'], ['as' => 'gestao_de_processos.delete']);
    });

    $routes->group('backups', static function ($routes) {
        $routes->get('/', [Backups::class, 'index'], ['as' => 'backups']);
        $routes->post('listar', [Backups::class, 'list'], ['as' => 'backups.list']);
        $routes->post('criar', [Backups::class, 'create'], ['as' => 'backups.create']);
        $routes->get('editar/(:num)', [Backups::class, 'edit'], ['as' => 'backups.edit']);
        $routes->put('atualizar/(:num)', [Backups::class, 'update'], ['as' => 'backups.update']);
        $routes->delete('excluir/(:num)', [Backups::class, 'delete'], ['as' => 'backups.delete']);
    });

    $routes->group('logs-de-acessos', static function ($routes) {
        $routes->get('/', [LogsDeAcessos::class, 'index'], ['as' => 'logs_de_acessos']);
        $routes->post('atualizar-filtros', [LogsDeAcessos::class, 'getFilters'], ['as' => 'logs_de_acessos.filters']);
        $routes->post('listar', [LogsDeAcessos::class, 'list'], ['as' => 'logs_de_acessos.list']);
        $routes->get('detalhes/(:num)', [LogsDeAcessos::class, 'show'], ['as' => 'logs_de_acessos.show']);
        $routes->put('atualizar/(:num)', [LogsDeAcessos::class, 'update'], ['as' => 'logs_de_acessos.refresh']);
        $routes->delete('excluir/(:num)', [LogsDeAcessos::class, 'delete'], ['as' => 'logs_de_acessos.delete']);
        $routes->delete('excluir-todos', [LogsDeAcessos::class, 'deleteAll'], ['as' => 'logs_de_acessos.delete_all']);
    });

    $routes->group('paginas-visitadas', static function ($routes) {
        $routes->get('/', [PaginasVisitadas::class, 'index'], ['as' => 'paginas_visitadas']);
        $routes->post('listar', [PaginasVisitadas::class, 'list'], ['as' => 'paginas_visitadas.list']);
        $routes->put('excluir/(:num)', [PaginasVisitadas::class, 'delete'], ['as' => 'paginas_visitadas.delete']);
        $routes->delete('excluir-todos', [PaginasVisitadas::class, 'deleteAll'], ['as' => 'paginas_visitadas.delete_all']);
    });

    $routes->group('documentos-termos', static function ($routes) {
        $routes->get('/', [DocumentosTermos::class, 'index'], ['as' => 'documentos_termos']);
        $routes->post('listar', [DocumentosTermos::class, 'list'], ['as' => 'documentos_termos.list']);
        $routes->post('criar', [DocumentosTermos::class, 'create'], ['as' => 'documentos_termos.create']);
        $routes->get('editar/(:num)', [DocumentosTermos::class, 'edit'], ['as' => 'documentos_termos.edit']);
        $routes->put('atualizar/(:num)', [DocumentosTermos::class, 'update'], ['as' => 'documentos_termos.update']);
        $routes->delete('excluir/(:num)', [DocumentosTermos::class, 'delete'], ['as' => 'documentos_termos.delete']);
        $routes->get('visualizar/(:num)', [DocumentosTermos::class, 'show'], ['as' => 'documentos_termos.show']);
    });
});
