<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('facilities', ['namespace' => 'App\Controllers\Facilities'], static function ($routes) {
    $routes->group('itens-de-vistoria-manutencao', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_itens_de_vistoria_manutencao']);
    });

    $routes->group('cadastro-estrutural', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_cadastro_estrutural']);
    });

    $routes->group('modelos-de-vistoria-manutencao', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_modelos_de_vistoria_manutencao']);
    });

    $routes->group('vistorias', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_vistorias']);
    });

    $routes->group('manutencoes', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_manutencoes']);
    });

    $routes->group('contas-mensais', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_contas_mensais']);
    });

    $routes->group('fornecedores', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_fornecedores']);
    });

    $routes->group('ordens-de-servico', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_ordens_de_servico']);
    });
});
