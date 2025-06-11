<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\DocumentosTipos;
use CodeIgniter\Router\RouteCollection;

$routes->group('tipos-de-documento', static function ($routes) {
    $routes->get('/', [DocumentosTipos::class, 'index'], ['as' => 'tipos_de_documentos']);
    $routes->post('listar', [DocumentosTipos::class, 'list'], ['as' => 'tipos_de_documentos.list']);
    $routes->get('(:num)', [DocumentosTipos::class, 'edit'], ['as' => 'tipos_de_documentos.edit']);
    $routes->post('/', [DocumentosTipos::class, 'create'], ['as' => 'tipos_de_documentos.create']);
    $routes->put('(:num)', [DocumentosTipos::class, 'update'], ['as' => 'tipos_de_documentos.update']);
    $routes->delete('(:num)', [DocumentosTipos::class, 'delete'], ['as' => 'tipos_de_documentos.delete']);
});