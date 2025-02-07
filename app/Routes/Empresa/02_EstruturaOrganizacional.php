<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\CargosFuncoes;
use App\Controllers\DepartamentosAreasSetores;
use CodeIgniter\Router\RouteCollection;

// Estrutura Organizacional
$routes->group('departamentos-areas-setores', static function ($routes) {
    $routes->get('/', [DepartamentosAreasSetores::class, 'index'], ['as' => 'departamentos_areas_setores']);
    $routes->post('listar', [DepartamentosAreasSetores::class, 'list'], ['as' => 'departamentos_areas_setores.list']);
    $routes->post('criar-departamento', [DepartamentosAreasSetores::class, 'createDepartamento'], ['as' => 'departamentos_areas_setores.create_departamento']);
    $routes->get('editar-departamento/(:num)', [DepartamentosAreasSetores::class, 'editDepartamento'], ['as' => 'departamentos_areas_setores.edit_departamento']);
    $routes->put('atualizar-departamento/(:num)', [DepartamentosAreasSetores::class, 'updateDepartamento'], ['as' => 'departamentos_areas_setores.update_departamento']);
    $routes->delete('excluir-departamento/(:num)', [DepartamentosAreasSetores::class, 'deleteDepartamento'], ['as' => 'departamentos_areas_setores.delete_departamento']);
    $routes->get('nova-area/(:num)', [DepartamentosAreasSetores::class, 'newArea'], ['as' => 'departamentos_areas_setores.new_area']);
    $routes->post('criar-area', [DepartamentosAreasSetores::class, 'createArea'], ['as' => 'departamentos_areas_setores.create_area']);
    $routes->get('editar-area/(:num)', [DepartamentosAreasSetores::class, 'editArea'], ['as' => 'departamentos_areas_setores.edit_area']);
    $routes->put('atualizar-area/(:num)', [DepartamentosAreasSetores::class, 'updateArea'], ['as' => 'departamentos_areas_setores.update_area']);
    $routes->delete('excluir-area/(:num)', [DepartamentosAreasSetores::class, 'deleteArea'], ['as' => 'departamentos_areas_setores.delete_area']);
    $routes->get('novo-setor/(:num)', [DepartamentosAreasSetores::class, 'newSetor'], ['as' => 'departamentos_areas_setores.new_setor']);
    $routes->post('criar-setor', [DepartamentosAreasSetores::class, 'createSetor'], ['as' => 'departamentos_areas_setores.create_setor']);
    $routes->get('editar-setor/(:num)', [DepartamentosAreasSetores::class, 'editSetor'], ['as' => 'departamentos_areas_setores.edit_setor']);
    $routes->put('atualizar-setor/(:num)', [DepartamentosAreasSetores::class, 'updateSetor'], ['as' => 'departamentos_areas_setores.update_setor']);
    $routes->delete('excluir-setor/(:num)', [DepartamentosAreasSetores::class, 'deleteSetor'], ['as' => 'departamentos_areas_setores.delete_setor']);
});

// Cargos-Funções
$routes->group('cargos-funcoes', static function ($routes) {
    $routes->get('/', [CargosFuncoes::class, 'index'], ['as' => 'cargos_funcoes']);
    $routes->post('listar', [CargosFuncoes::class, 'list'], ['as' => 'cargos_funcoes.list']);
    $routes->post('criar-cargo', [CargosFuncoes::class, 'createCargo'], ['as' => 'cargos_funcoes.create_cargo']);
    $routes->get('editar-cargo/(:num)', [CargosFuncoes::class, 'editCargo'], ['as' => 'cargos_funcoes.edit_cargo']);
    $routes->put('atualizar-cargo/(:num)', [CargosFuncoes::class, 'updateCargo'], ['as' => 'cargos_funcoes.update_cargo']);
    $routes->delete('excluir-cargo/(:num)', [CargosFuncoes::class, 'deleteCargo'], ['as' => 'cargos_funcoes.delete_cargo']);
    $routes->get('nova-funcao/(:num)', [CargosFuncoes::class, 'newFuncao'], ['as' => 'cargos_funcoes.new_funcao']);
    $routes->post('criar-funcao', [CargosFuncoes::class, 'createFuncao'], ['as' => 'cargos_funcoes.create_funcao']);
    $routes->get('editar-funcao/(:num)', [CargosFuncoes::class, 'editFuncao'], ['as' => 'cargos_funcoes.edit_funcao']);
    $routes->put('atualizar-funcao/(:num)', [CargosFuncoes::class, 'updateFuncao'], ['as' => 'cargos_funcoes.update_funcao']);
    $routes->delete('excluir-funcao/(:num)', [CargosFuncoes::class, 'deleteFuncao'], ['as' => 'cargos_funcoes.delete_funcao']);
});
