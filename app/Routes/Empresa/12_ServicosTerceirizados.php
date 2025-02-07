<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('servicos-terceirizados', ['namespace' => 'App\Controllers\ServicosTerceirizados'], static function ($routes) {
    $routes->group('apontamentos', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'servicos_terceirizados_apontamentos']);
    });

    $routes->group('requisicoes-de-pessoal', static function ($routes) {
        $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'servicos_terceirizados_requisicoes_de_pessoal']);
    });
});
