<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('competencias', static function ($routes) {
    $routes->group('mapeamento', static function ($routes) {
        $routes->get('/', 'GestaoDePessoas\Home::index', ['as' => 'mapeamento_de_competencias']);
    });

    $routes->group('personalidade-eneagrama', static function ($routes) {
        $routes->get('/', 'GestaoDePessoas\Home::index', ['as' => 'avaliacoes_de_competencias']);
    });

    $routes->group('personalidade-jung', static function ($routes) {
        $routes->get('/', 'GestaoDePessoas\Home::index', ['as' => 'modelos_de_avaliacoes']);
    });

    $routes->group('personalidade-estilos-lifo', static function ($routes) {
        $routes->get('/', 'GestaoDePessoas\Home::index', ['as' => 'avaliacoes_por_periodo_de_experiencia']);
    });

    $routes->group('avaliacoes-periodicas-de-desempenho', static function ($routes) {
        $routes->get('/', 'GestaoDePessoas\Home::index', ['as' => 'avaliacoes_periodicas_de_desempenho']);
    });
});
