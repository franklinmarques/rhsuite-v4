<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('login', static function ($routes) {
    $routes->get('/', 'Login::index', ['as' => 'login']);
    $routes->post('/', 'Login::signUp', ['as' => 'signup']);
    $routes->post('restaurar', 'Login::restaurar', ['as' => 'login.restaurar']);
});

$routes->group('esqueci-minha-senha', static function ($routes) {
    $routes->get('/', 'EsqueciMinhaSenha::index', ['as' => 'esqueci_minha_senha']);
    $routes->post('/', 'EsqueciMinhaSenha::solicitarNovaSenha', ['as' => 'solicitar_nova_senha']);
});
$routes->group('redefinicao-de-senha', static function ($routes) {
    $routes->get('/', 'RedefinicaoDeSenha::index', ['as' => 'redefinicao_de_senha']);
    $routes->post('/', 'RedefinicaoDeSenha::confirmar', ['as' => 'redefinir_senha']);
});

$routes->post('restaurar-sessao', 'Home::restaurarSessao', ['as' => 'restaurar-sessao']);
$routes->get('desconectar', 'Home::desconectar', ['as' => 'logout']);

$routes->group('vagas', static function ($routes) {
    $routes->get('/', 'Vagas::index', ['as' => 'vagas']);
    $routes->get('novo-candidato', 'Vagas::index', ['as' => 'vagas.novo_candidato']);
    $routes->post('list', 'Vagas::list', ['as' => 'vagas.list']);
    $routes->post('visualizar/(:num)', 'Vagas::show/$1', ['as' => 'vagas.show']);
    $routes->post('verificar-cpf', 'Vagas::verificarCpf', ['as' => 'vagas.verificar_cpf']);
    $routes->post('solicitar-ajuda', 'Vagas::solicitarAjuda', ['as' => 'vagas.solicitar_ajuda']);
    $routes->post('recuperar-senha-candidato', 'Vagas::recuperarSenhaCandidato', ['as' => 'vagas.recuperar_senha_candidato']);
    $routes->post('editar-senha-candidato/(:segment)', 'Vagas::editarSenhaCandidato', ['as' => 'vagas.editar_senha_candidato']);
    $routes->post('candidatar', 'Vagas::list', ['as' => 'vagas.candidatar']);
});
