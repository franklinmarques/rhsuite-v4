<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('papd', ['namespace' => 'App\Controllers\Papd'], static function ($routes) {
    $routes->group('pacientes', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_pacientes']);
    });

    $routes->group('atividades-deficiencias', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_atividades_deficiencias']);
    });

    $routes->group('relatorio-de-medicao-individual', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_individual']);
    });

    $routes->group('relatorio-de-medicao-equipe', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_equipe']);
    });

    $routes->group('relatorio-de-medicao-consolidado', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_consolidado']);
    });

    $routes->group('requisicoes-de-pessoal', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_requisicoes_de_pessoal']);
    });
});
