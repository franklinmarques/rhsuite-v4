<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\RequisicoesDePessoal\Home;
use App\Controllers\RequisicoesDePessoal\ProcessoSeletivo\Home as ProcessoSeletivoHome;
use App\Controllers\RequisicoesDePessoal\RelatorioConsolidado;
use CodeIgniter\Router\RouteCollection;

// Requisições de Pessoal
$routes->group('requisicoes-de-pessoal', static function ($routes) {
    $routes->get('/', [Home::class, 'index'], ['as' => 'requisicoes_de_pessoal']);
    $routes->post('atualizar-filtro', [Home::class, 'getFilters'], ['as' => 'requisicoes_de_pessoal.filters']);
    $routes->post('listar', [Home::class, 'list'], ['as' => 'requisicoes_de_pessoal.list']);
    $routes->get('nova', [Home::class, 'new'], ['as' => 'requisicoes_de_pessoal.new']);
    $routes->post('criar', [Home::class, 'create'], ['as' => 'requisicoes_de_pessoal.create']);
    $routes->get('editar/(:num)', [Home::class, 'edit'], ['as' => 'requisicoes_de_pessoal.edit']);
    $routes->put('atualizar/(:num)', [Home::class, 'update'], ['as' => 'requisicoes_de_pessoal.update']);
    $routes->delete('excluir/(:num)', [Home::class, 'delete'], ['as' => 'requisicoes_de_pessoal.delete']);
    $routes->post('informar-pendencia/(:num)', [Home::class, 'informarPendencia'], ['as' => 'requisicoes_de_pessoal.informar_pendencia']);
    $routes->get('editar-status/(:num)', [Home::class, 'editStatus'], ['as' => 'requisicoes_de_pessoal.edit_status']);
    $routes->post('salvar-status/(:num)', [Home::class, 'saveStatus'], ['as' => 'requisicoes_de_pessoal.save_status']);
    $routes->post('publicar-vaga/(:num)', [Home::class, 'publicarVaga'], ['as' => 'requisicoes_de_pessoal.publicar_vaga']);
    $routes->post('listar-aprovados', [Home::class, 'listAprovados'], ['as' => 'requisicoes_de_pessoal.list_aprovados']);
    $routes->get('relatorio/(:num)', [Home::class, 'print'], ['as' => 'requisicoes_de_pessoal.relatorio']);
    $routes->get('recuperar-dados-da-requisicao/(:num)', [Home::class, 'recuperarDados'], ['as' => 'requisicoes_de_pessoal.recuperar_dados_da_requisicao']);
    $routes->get('relatorio-selecao/(:num)', [Home::class, 'relatorioSelecao'], ['as' => 'requisicoes_de_pessoal.relatorio_selecao']);

    $routes->group('processo-seletivo', static function ($routes) {
        $routes->get('(:num)', [ProcessoSeletivoHome::class, 'index'], ['as' => 'processo_seletivo']);
        $routes->post('listar/(:num)', [ProcessoSeletivoHome::class, 'list'], ['as' => 'processo_seletivo.list']);
    });

    $routes->group('relatorio-consolidado', static function ($routes) {
        $routes->get('/', [RelatorioConsolidado::class, 'index'], ['as' => 'requisicoes_de_pessoal.relatorio_consolidado']);
        $routes->get('pdf', [RelatorioConsolidado::class, 'pdf'], ['as' => 'requisicoes_de_pessoal.relatorio_consolidado.pdf']);
    });
});
