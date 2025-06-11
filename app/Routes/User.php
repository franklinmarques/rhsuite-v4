<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('agenda', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Agenda::index', ['as' => 'agenda']);
    $routes->get('novo', 'Agenda::new', ['as' => 'agenda.novo']);
    $routes->get('filtrar-usuario', 'Agenda::filtrarUsuario', ['as' => 'agenda.filtrar_usuario']);
    $routes->post('criar', 'Agenda::create', ['as' => 'agenda.criar']);
    $routes->post('finalizar/(:num)', 'Agenda::update/$1', ['as' => 'agenda.finalizar']);
    $routes->post('excluir/(:num)', 'Agenda::delete/$1', ['as' => 'agenda.excluir']);
});

$routes->group('meu-perfil', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'MeuPerfil::index', ['as' => 'meu_perfil']);
    $routes->post('/', 'MeuPerfil::save', ['as' => 'meu_perfil.salvar']);
    $routes->put('atualizar-senha', 'MeuPerfil::updateSenha', ['as' => 'meu_perfil.atualizar_senha']);
});

$filters = [
    'administrador',
    'empresa',
    'administrador-empresa',
    'funcionario',
    'candidato',
    'cliente',
    'recrutamento',
];

foreach ($filters as $filter) {
    if (!is_dir($path = APPPATH . 'Routes' . DIRECTORY_SEPARATOR . ucfirst($filter))) {
        continue;
    }
    if (!($files = glob($path . DIRECTORY_SEPARATOR . '*.php'))) {
        continue;
    }
    $routes->group('', ['filter' => $filter], static function ($routes) use ($files) {
        foreach ($files as $file) {
            if (is_file($file)) {
                require $file;
            }
        }
    });
}
