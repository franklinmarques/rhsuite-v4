<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

// Ferramentas de Assessment
$routes->group('assessment', ['namespace' => 'App\Controllers\Assessment'], static function ($routes) {
    $routes->group('modelos', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'modelos_de_assessment']);
    });

    $routes->group('personalidade', static function ($routes) {
        $routes->group('eneagrama', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'personalidade_eneagrama']);
        });

        $routes->group('jung', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'personalidade_jung']);
        });

        $routes->group('estilos-lifo', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'personalidade_estilos_lifo']);
        });
    });
});
