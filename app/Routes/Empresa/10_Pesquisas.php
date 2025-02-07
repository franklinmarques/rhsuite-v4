<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('pesquisas', ['namespace' => 'App\Controllers\Pesquisas'], static function ($routes) {
    $routes->group('clima', static function ($routes) {
        $routes->get('/', 'Clima::index', ['as' => 'pesquisas_de_clima']);
        $routes->post('listar', 'Clima::list', ['as' => 'pesquisas_de_clima.list']);
        $routes->get('editar/(:num)', 'Clima::edit/$1', ['as' => 'pesquisas_de_clima.edit']);
        $routes->post('criar', 'Clima::create', ['as' => 'pesquisas_de_clima.create']);
        $routes->put('atualizar/(:num)', 'Clima::update/$1', ['as' => 'pesquisas_de_clima.update']);
        $routes->delete('excluir/(:num)', 'Clima::delete/$1', ['as' => 'pesquisas_de_clima.delete']);
        $routes->get('participantes/(:num)', 'Clima::participantes/$1', ['as' => 'pesquisas_de_clima.participantes']);
    });

    $routes->group('perfil', static function ($routes) {
        $routes->get('/', 'Perfil::index', ['as' => 'pesquisas_de_perfil']);
    });

    $routes->group('modelos', static function ($routes) {
        $routes->get('/', 'Modelos::index', ['as' => 'modelos_de_pesquisas']);
        $routes->post('listar', 'Modelos::list', ['as' => 'pesquisas.modelos.list']);
        $routes->post('criar', 'Modelos::create', ['as' => 'pesquisas.modelos.create']);
        $routes->get('editar/(:num)', 'Modelos::edit/$1', ['as' => 'pesquisas.modelos.edit']);
        $routes->put('atualizar/(:num)', 'Modelos::update/$1', ['as' => 'pesquisas.modelos.update']);
        $routes->delete('excluir/(:num)', 'Modelos::delete/$1', ['as' => 'pesquisas.modelos.delete']);
        $routes->get('instrucoes/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.modelos.instrucoes']);

        $routes->get('personalidade/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.personalidade']);
        $routes->get('jung/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.jung']);
        $routes->get('jung/estilos/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.jung.estilos']);
        $routes->get('lifo/estilos/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.lifo.estilos']);
        $routes->get('alternativas/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.alternativas']);
        $routes->get('orientacoes/(:num)', 'Modelos::instrucoes/$1', ['as' => 'pesquisas.orientacoes']);
    });

    $routes->group('questoes', static function ($routes) {
        $routes->get('(:num)', 'Questoes::index/$1', ['as' => 'pesquisas.questoes']);
        $routes->post('listar/(:num)', 'Questoes::list/$1', ['as' => 'pesquisas.questoes.list']);
        $routes->get('nova/(:num)', 'Questoes::new/$1', ['as' => 'pesquisas.questoes.new']);
        $routes->post('criar/(:num)', 'Questoes::create/$1', ['as' => 'pesquisas.questoes.create']);
        $routes->get('editar/(:num)', 'Questoes::edit/$1', ['as' => 'pesquisas.questoes.edit']);
        $routes->put('atualizar/(:num)', 'Questoes::update/$1', ['as' => 'pesquisas.questoes.update']);
        $routes->delete('excluir/(:num)', 'Questoes::delete/$1', ['as' => 'pesquisas.questoes.delete']);

        $routes->post('listar-categoria/(:num)', 'Questoes::listCategoria/$1', ['as' => 'pesquisas.questoes.list_categorias']);
        $routes->post('criar-categoria/(:num)', 'Questoes::createCategoria/$1', ['as' => 'pesquisas.questoes.create_categoria']);
        $routes->get('editar-categoria/(:num)', 'Questoes::editCategoria/$1', ['as' => 'pesquisas.questoes.edit_categoria']);
        $routes->put('atualizar-categoria/(:num)', 'Questoes::updateCategoria/$1', ['as' => 'pesquisas.questoes.update_categoria']);
        $routes->delete('excluir-categoria/(:num)', 'Questoes::deleteCategoria/$1', ['as' => 'pesquisas.questoes.delete_categoria']);

        $routes->post('listar-resposta/(:num)', 'Questoes::listRespostas/$1', ['as' => 'pesquisas.questoes.list_respostas']);
        $routes->get('editar-respostas/(:num)', 'Questoes::editRespostas/$1', ['as' => 'pesquisas.questoes.edit_respostas']);
        $routes->put('salvar-respostas/(:num)', 'Questoes::saveRespostas/$1', ['as' => 'pesquisas.questoes.save_respostas']);

    });
});
