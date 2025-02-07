<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Afastamentos;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\AvaliacoesPeriodicas;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Documentos;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\ExamesPeriodicos;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Experiencias;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\FaltasAtrasos;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Home as Cadastro;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Pdis;
use App\Controllers\GestaoDePessoas\Colaboradores\Cadastro\Treinamentos;
use App\Controllers\GestaoDePessoas\Colaboradores\Home;
use CodeIgniter\Router\RouteCollection;

// Gestão de Pessoas
$routes->group('gestao-de-pessoas', ['namespace' => 'App\Controllers\GestaoDePessoas'], static function ($routes) {
    $routes->group('colaboradores', static function ($routes) {
        $routes->get('/', [Home::class, 'index'], ['as' => 'colaboradores']);
        $routes->post('atualizar-filtros', [Home::class, 'getFilters'], ['as' => 'colaboradores.filters']);
        $routes->post('listar', [Home::class, 'list'], ['as' => 'colaboradores.list']);
        $routes->post('duplicar/(:num)', [Home::class, 'clone'], ['as' => 'colaboradores.clone']);
        $routes->delete('excluir/(:num)', [Home::class, 'delete'], ['as' => 'colaboradores.delete']);

        $routes->get('novo', [Cadastro::class, 'index'], ['as' => 'colaboradores.new']);
        $routes->post('criar', [Cadastro::class, 'create'], ['as' => 'colaboradores.create']);
        $routes->get('editar/(:num)', [Cadastro::class, 'edit'], ['as' => 'colaboradores.edit']);
        $routes->put('atualizar/(:num)', [Cadastro::class, 'update'], ['as' => 'colaboradores.update']);
        $routes->post('salvar-escala-de-trabalho/(:num)', [Cadastro::class, 'saveEscalaDeTrabalho'], ['as' => 'colaboradores.save_escala']);
        $routes->post('salvar-integracao/(:num)', [Cadastro::class, 'saveIntegracao'], ['as' => 'colaboradores.save_integracao']);

        $routes->group('experiencias', static function ($routes) {
            $routes->post('listar/(:num)', [Experiencias::class, 'list'], ['as' => 'colaborador_experiencias.list']);
            $routes->post('criar/(:num)', [Experiencias::class, 'create'], ['as' => 'colaborador_experiencias.create']);
            $routes->get('editar/(:num)', [Experiencias::class, 'edit'], ['as' => 'colaborador_experiencias.edit']);
            $routes->put('atualizar/(:num)', [Experiencias::class, 'update'], ['as' => 'colaborador_experiencias.update']);
            $routes->delete('excluir/(:num)', [Experiencias::class, 'delete'], ['as' => 'colaborador_experiencias.delete']);
            $routes->put('atualizar-observacoes-do-avaliado/(:num)', [Experiencias::class, 'updateObservacoesAvaliado'], ['as' => 'colaborador_experiencias.update_observacoes']);
        });

        $routes->group('exames-periodicos', static function ($routes) {
            $routes->post('listar/(:num)', [ExamesPeriodicos::class, 'list'], ['as' => 'colaborador_exames.list']);
            $routes->post('criar/(:num)', [ExamesPeriodicos::class, 'create'], ['as' => 'colaborador_exames.create']);
            $routes->get('editar/(:num)', [ExamesPeriodicos::class, 'edit'], ['as' => 'colaborador_exames.edit']);
            $routes->put('atualizar/(:num)', [ExamesPeriodicos::class, 'update'], ['as' => 'colaborador_exames.update']);
            $routes->delete('excluir/(:num)', [ExamesPeriodicos::class, 'delete'], ['as' => 'colaborador_exames.delete']);
            $routes->post('enviar-email/(:num)', [ExamesPeriodicos::class, 'enviarEmail'], ['as' => 'colaborador_exames.email']);
        });

        $routes->group('treinamentos', static function ($routes) {
            $routes->post('enviar-email/(:num)', [Treinamentos::class, 'enviarEmail'], ['as' => 'colaborador_treinamentos.email']);
            $routes->post('listar/(:num)', [Treinamentos::class, 'list'], ['as' => 'colaborador_treinamentos.list']);
            $routes->get('novo', [Treinamentos::class, 'new'], ['as' => 'colaborador_treinamentos.new']);
            $routes->post('criar/(:num)', [Treinamentos::class, 'create'], ['as' => 'colaborador_treinamentos.create']);
            $routes->get('editar/(:num)', [Treinamentos::class, 'edit'], ['as' => 'colaborador_treinamentos.edit']);
            $routes->put('atualizar/(:num)', [Treinamentos::class, 'update'], ['as' => 'colaborador_treinamentos.update']);
            $routes->delete('excluir/(:num)', [Treinamentos::class, 'delete'], ['as' => 'colaborador_treinamentos.delete']);
            $routes->get('andamento/(:num)', [Treinamentos::class, 'show'], ['as' => 'colaborador_documentos.show']);
            $routes->get('certificado/(:num)', [Treinamentos::class, 'imprimirCertificado'], ['as' => 'colaborador_documentos.certificado']);
        });

        $routes->group('afastamentos', static function ($routes) {
            $routes->post('listar/(:num)', [Afastamentos::class, 'list'], ['as' => 'colaborador_afastamentos.list']);
            $routes->post('criar/(:num)', [Afastamentos::class, 'create'], ['as' => 'colaborador_afastamentos.create']);
            $routes->get('editar/(:num)', [Afastamentos::class, 'edit'], ['as' => 'colaborador_afastamentos.edit']);
            $routes->put('atualizar/(:num)', [Afastamentos::class, 'update'], ['as' => 'colaborador_afastamentos.update']);
            $routes->delete('excluir/(:num)', [Afastamentos::class, 'delete'], ['as' => 'colaborador_afastamentos.delete']);
        });

        $routes->group('avaliacoes-periodicas', static function ($routes) {
            $routes->post('listar/(:num)', [AvaliacoesPeriodicas::class, 'list'], ['as' => 'colaborador_avaliacoes.list']);
            $routes->post('criar/(:num)', [AvaliacoesPeriodicas::class, 'create'], ['as' => 'colaborador_avaliacoes.create']);
            $routes->get('editar/(:num)', [AvaliacoesPeriodicas::class, 'edit'], ['as' => 'colaborador_avaliacoes.edit']);
            $routes->put('atualizar/(:num)', [AvaliacoesPeriodicas::class, 'update'], ['as' => 'colaborador_avaliacoes.update']);
            $routes->delete('excluir/(:num)', [AvaliacoesPeriodicas::class, 'delete'], ['as' => 'colaborador_avaliacoes.delete']);
        });

        $routes->group('faltas-atrasos', static function ($routes) {
            $routes->post('listar/(:num)', [FaltasAtrasos::class, 'list'], ['as' => 'colaborador_faltas_atrasos.list']);
            $routes->post('criar/(:num)', [FaltasAtrasos::class, 'create'], ['as' => 'colaborador_faltas_atrasos.create']);
            $routes->get('editar/(:num)', [FaltasAtrasos::class, 'edit'], ['as' => 'colaborador_faltas_atrasos.edit']);
            $routes->put('atualizar/(:num)', [FaltasAtrasos::class, 'update'], ['as' => 'colaborador_faltas_atrasos.update']);
            $routes->delete('excluir/(:num)', [FaltasAtrasos::class, 'delete'], ['as' => 'colaborador_faltas_atrasos.delete']);
        });

        $routes->group('pdis', static function ($routes) {
            $routes->post('listar/(:num)', [Pdis::class, 'list'], ['as' => 'colaborador_pdis.list']);
            $routes->post('criar/(:num)', [Pdis::class, 'create'], ['as' => 'colaborador_pdis.create']);
            $routes->get('editar/(:num)', [Pdis::class, 'edit'], ['as' => 'colaborador_pdis.edit']);
            $routes->put('atualizar/(:num)', [Pdis::class, 'update'], ['as' => 'colaborador_pdis.update']);
            $routes->delete('excluir/(:num)', [Pdis::class, 'delete'], ['as' => 'colaborador_pdis.delete']);
            $routes->get('plano-de-desenvolvimento/(:num)', [Pdis::class, 'planoDesenvolvimento'], ['as' => 'colaborador_pdis.plano_desenvolvimento']);
            $routes->get('relatorio/(:num)', [Pdis::class, 'relatorio'], ['as' => 'colaborador_pdis.relatorio']);
            $routes->get('imprimir/(:num)', [Pdis::class, 'print'], ['as' => 'colaborador_pdis.print']);
        });

        $routes->group('documentos', static function ($routes) {
            $routes->post('listar/(:num)', [Documentos::class, 'list'], ['as' => 'colaborador_documentos.list']);
            $routes->get('novo', [Documentos::class, 'new'], ['as' => 'colaborador_documentos.new']);
            $routes->post('criar/(:num)', [Documentos::class, 'create'], ['as' => 'colaborador_documentos.create']);
            $routes->get('editar/(:num)', [Documentos::class, 'edit'], ['as' => 'colaborador_documentos.edit']);
            $routes->put('atualizar/(:num)', [Documentos::class, 'update'], ['as' => 'colaborador_documentos.update']);
            $routes->delete('excluir/(:num)', [Documentos::class, 'delete'], ['as' => 'colaborador_documentos.delete']);
            $routes->get('visualizar/(:num)', [Documentos::class, 'show'], ['as' => 'colaborador_documentos.show']);
            $routes->get('download/(:num)', [Documentos::class, 'download'], ['as' => 'colaborador_documentos.download']);
        });
    });

    $routes->group('importacao', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'importacao_de_colaboradores']);
    });

    $routes->group('exames-periodicos', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'exames_periodicos']);
    });

    $routes->group('afastamentos', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'afastamentos']);
    });

    $routes->group('admissoes', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'admissoes']);
    });

    $routes->group('demissoes', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'demissoes']);
    });

    $routes->group('documentos', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'documentos']);
    });

    $routes->group('alocacoes-de-treinamentos', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'alocacoes_de_treinamentos']);
    });

    $routes->group('avaliacoes-de-experiencia', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'avaliacoes_de_experiencia']);
    });

    $routes->group('avaliacoes-periodicas', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'avaliacoes_periodicas']);
    });

    $routes->group('pdi', static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'pdi']);
    });
});
