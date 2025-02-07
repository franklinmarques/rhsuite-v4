<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('icom', ['namespace' => 'App\Controllers\Icom'], static function ($routes) {
    $routes->group('apontamentos', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_apontamentos']);
    });

    $routes->group('requisicoes-de-pessoal', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_requisicoes_de_pessoal']);
    });

    $routes->group('recursos-de-apoio-sp', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_recursos_de_apoio_sp']);
    });

    $routes->group('recursos-de-apoio-op', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_recursos_de_apoio_op']);
    });

    $routes->group('pesos', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_pesos']);
    });

    $routes->group('parametros-comportamentais', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_comportamentais']);
    });

    $routes->group('parametros-de-qualidade', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_de_qualidade']);
    });

    $routes->group('parametros-de-infraestrutura', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_de_infraestrutura']);
    });

    $routes->group('parametros-quantitativos', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_quantitativos']);
    });
});
