<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('candidato', static function ($routes) {
    $routes->group('cadastro', static function ($routes) {
        $routes->get('/', 'Home::index');
        $routes->get('excluir', 'Home::index');
        $routes->post('ajax-list', 'Home::index');
        $routes->post('ajax-list-documentos', 'Home::index');
        $routes->post('ajax-list-testes', 'Home::index');
        $routes->post('ajax-cidades', 'Home::index');
        $routes->post('candidatar', 'Home::index');
        $routes->post('descandidatar', 'Home::index');
        $routes->post('editar-documento', 'Home::index');
        $routes->post('salvar-documento', 'Home::index');
        $routes->post('excluir-documento', 'Home::index');
    });

    $routes->group('painel-de-vagas', static function ($routes) {
        $routes->get('/', 'Home::index');
        $routes->post('ajax-list', 'Home::index');
        $routes->post('ajax-list-documentos', 'Home::index');
        $routes->post('ajax-list-testes', 'Home::index');
        $routes->post('ajax-cidades', 'Home::index');
        $routes->post('candidatar', 'Home::index');
        $routes->post('descandidatar', 'Home::index');
        $routes->post('editar-documento', 'Home::index');
        $routes->post('salvar-documento', 'Home::index');
        $routes->post('excluir-documento', 'Home::index');
    });

    $routes->group('processos-seletivos', static function ($routes) {
        $routes->get('/', 'Home::index');
        $routes->post('ajax-list', 'Home::index');
        $routes->post('ajax-list-documentos', 'Home::index');
        $routes->post('ajax-list-testes', 'Home::index');
        $routes->post('ajax-cidades', 'Home::index');
        $routes->post('candidatar', 'Home::index');
        $routes->post('descandidatar', 'Home::index');
        $routes->post('editar-documento', 'Home::index');
        $routes->post('salvar-documento', 'Home::index');
        $routes->post('excluir-documento', 'Home::index');
    });
});
