<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('analises', static function ($routes) {
    $routes->group('ife', ['namespace' => 'App\Controllers\Analises\Ife'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_ife']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_ife.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_ife.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_ife.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_ife.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_ife.delete']);
        $routes->get('consolidacao/(:num)', 'Home::consolidacao/$1', ['as' => 'analises_ife.consolidacao']);

        $routes->group('peso-impacto', static function ($routes) {
            $routes->get('(:num)', 'PesoXImpacto::index/$1', ['as' => 'analises_ife.peso_impacto']);
            $routes->post('salvar/(:num)', 'PesoXImpacto::save/$1', ['as' => 'analises_ife.peso_impacto.save']);
        });

        $routes->group('ambientes', static function ($routes) {
            $routes->get('(:num)', 'PontosFortesXPontosFracos::index/$1', ['as' => 'analises_ife.ambientes']);
            $routes->post('listar/(:num)', 'PontosFortesXPontosFracos::list/$1', ['as' => 'analises_ife.ambientes.list']);
            $routes->post('criar', 'PontosFortesXPontosFracos::create', ['as' => 'analises_ife.ambientes.create']);
            $routes->get('editar/(:num)', 'PontosFortesXPontosFracos::edit/$1', ['as' => 'analises_ife.ambientes.edit']);
            $routes->put('atualizar/(:num)', 'PontosFortesXPontosFracos::update/$1', ['as' => 'analises_ife.ambientes.update']);
            $routes->delete('excluir/(:num)', 'PontosFortesXPontosFracos::delete/$1', ['as' => 'analises_ife.ambientes.delete']);
        });
    });

    $routes->group('efe', ['namespace' => 'App\Controllers\Analises\Efe'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_efe']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_efe.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_efe.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_efe.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_efe.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_efe.delete']);
    });

    $routes->group('cfe', ['namespace' => 'App\Controllers\Analises\Cfe'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_cfe']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_cfe.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_cfe.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_cfe.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_cfe.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_cfe.delete']);
    });

    $routes->group('swot', ['namespace' => 'App\Controllers\Analises\Swot'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_swot']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_swot.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_swot.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_swot.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_swot.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_swot.delete']);

        $routes->group('consolidacoes', static function ($routes) {
            $routes->get('(:num)', 'Consolidacoes::index/$1', ['as' => 'analises_swot.consolidacoes']);
        });
    });

    $routes->group('multicriterios', ['namespace' => 'App\Controllers\Analises\Multicriterios'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_multicriterios']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_multicriterios.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_multicriterios.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_multicriterios.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_multicriterios.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_multicriterios.delete']);
    });

    $routes->group('percepcao', ['namespace' => 'App\Controllers\Analises\Percepcao'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_percepcao']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_percepcao.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_percepcao.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_percepcao.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_percepcao.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_percepcao.delete']);
    });

    $routes->group('adl', ['namespace' => 'App\Controllers\Analises\Adl'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_adl']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_adl.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_adl.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_adl.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_adl.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_adl.delete']);
    });

    $routes->group('lucratividade', ['namespace' => 'App\Controllers\Analises\Lucratividade'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_lucratividade']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_lucratividade.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_lucratividade.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_lucratividade.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_lucratividade.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_lucratividade.delete']);
    });

    $routes->group('ge', ['namespace' => 'App\Controllers\Analises\Ge'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'analises_ge']);
        $routes->post('listar', 'Home::list', ['as' => 'analises_ge.list']);
        $routes->post('criar', 'Home::create', ['as' => 'analises_ge.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_ge.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_ge.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_ge.delete']);
    });

    $routes->view('estrutura-das-industrias', 'manutencao', ['as' => 'analises_estrutura_das_industrias']);

    $routes->view('forcas-competitivas', 'manutencao', ['as' => 'analises_forcas_competitivas']);

    $routes->view('elasticidade', 'manutencao', ['as' => 'analises_elasticidade']);

    $routes->view('equilibrio', 'manutencao', ['as' => 'analises_equilibrio']);

    $routes->view('tomada-de-decisao', 'manutencao', ['as' => 'analises_tomada_de_decisao']);

    $routes->view('maturidade-digital', 'manutencao', ['as' => 'analises_maturidade_digital']);

    $routes->view('bcg', 'manutencao', ['as' => 'analises_bcg']);

    $routes->view('portifolio', 'manutencao', ['as' => 'analises_portifolio']);

    $routes->view('industriais', 'manutencao', ['as' => 'analises_industrias']);

    $routes->view('grupos', 'manutencao', ['as' => 'analises_grupos']);
});
