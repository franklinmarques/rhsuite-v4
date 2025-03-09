<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

// Job Descriptor
$routes->group('job-descriptor', ['namespace' => 'App\Controllers\JobDescriptor'], static function ($routes) {
    $routes->get('/', 'Home::index', ['as' => 'job_descriptor']);
    $routes->post('atualizar-filtros', 'Home::getFilters', ['as' => 'job_descriptor.filters']);
    $routes->post('listar', 'Home::list', ['as' => 'job_descriptor.list']);
    $routes->get('adicionar-versao/(:num)', 'Home::new/$1', ['as' => 'job_descriptor.new']);
    $routes->post('criar-versao', 'Home::create', ['as' => 'job_descriptor.create']);
    $routes->get('editar-versao/(:num)', 'Home::edit/$1', ['as' => 'job_descriptor.edit']);
    $routes->put('atualizar-versao/(:num)', 'Home::update/$1', ['as' => 'job_descriptor.update']);
    $routes->delete('excluir-versao/(:num)', 'Home::delete/$1', ['as' => 'job_descriptor.delete']);
    $routes->get('editar-respondentes/(:num)', 'Home::editRespondentes/$1', ['as' => 'job_descriptor.edit_respondentes']);
    $routes->get('salvar-respondentes/(:num)', 'Home::saveRespondentes/$1', ['as' => 'job_descriptor.save_respondentes']);
    $routes->get('relatorio/(:num)', 'Relatorio::index/$1', ['as' => 'job_descriptor.relatorio']);
});
