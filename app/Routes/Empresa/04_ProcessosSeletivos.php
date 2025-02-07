<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato\Documentos;
use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato\FormacaoAcademica;
use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato\HistoricoProfissional;
use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato\Home as Candidato;
use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato\ObjetivosProfissionais;
use App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Home as BancoDeCandidatos;
use App\Controllers\ProcessosSeletivos\EmailsDeApoio;
use App\Controllers\ProcessosSeletivos\FontesAprovadores;
use App\Controllers\ProcessosSeletivos\GestaoDeVagas;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Eneagrama;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Entrevistas;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\EstilosLifo;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Home as ModelosDeTestes;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Instrucoes;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Jung;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Preferencias;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Questoes;
use App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline\Texto;
use App\Controllers\ProcessosSeletivos\RelatoriosDeGestao;
use App\Controllers\ProcessosSeletivos\TextosDeEmailsDeApoio;
use CodeIgniter\Router\RouteCollection;

// Processos Seletivos
$routes->group('processos-seletivos', static function ($routes) {
    $routes->group('modelos-de-testes', static function ($routes) {
        $routes->get('/', [ModelosDeTestes::class, 'index'], ['as' => 'modelos_de_testes_online']);
        $routes->post('listar', [ModelosDeTestes::class, 'list'], ['as' => 'modelos_de_testes_online.list']);
        $routes->post('criar', [ModelosDeTestes::class, 'create'], ['as' => 'modelos_de_testes_online.create']);
        $routes->get('editar/(:num)', [ModelosDeTestes::class, 'edit'], ['as' => 'modelos_de_testes_online.edit']);
        $routes->put('atualizar/(:num)', [ModelosDeTestes::class, 'update'], ['as' => 'modelos_de_testes_online.update']);
        $routes->delete('excluir/(:num)', [ModelosDeTestes::class, 'delete'], ['as' => 'modelos_de_testes_online.delete']);
        $routes->get('imprimir/(:num)', [ModelosDeTestes::class, 'print'], ['as' => 'modelos_de_testes_online.print']);
        $routes->get('texto-exemplo/(:num)', [ModelosDeTestes::class, 'textoExemplo'], ['as' => 'modelos_de_testes_online.texto_exemplo']);

        $routes->group('instrucoes', static function ($routes) {
            $routes->get('(:num)', [Instrucoes::class, 'index'], ['as' => 'modelos_de_testes_online_instrucoes']);
            $routes->post('salvar/(:num)', [Instrucoes::class, 'save'], ['as' => 'modelos_de_testes_online_instrucoes.save']);
        });

        $routes->group('interpretacao-de-texto', static function ($routes) {
            $routes->get('(:num)', [Texto::class, 'index'], ['as' => 'modelos_de_testes_online_texto']);
            $routes->post('salvar/(:num)', [Texto::class, 'save'], ['as' => 'modelos_de_testes_online_texto.save']);
        });

        $routes->group('eneagrama', static function ($routes) {
            $routes->get('(:num)', [Eneagrama::class, 'index'], ['as' => 'modelos_de_testes_online_eneagrama']);
            $routes->post('listar-perguntas/(:num)', [Eneagrama::class, 'listPerguntas'], ['as' => 'modelos_de_testes_online_eneagrama.list_perguntas']);
            $routes->post('listar-respostas/(:num)', [Eneagrama::class, 'listRespostas'], ['as' => 'modelos_de_testes_online_eneagrama.list_respostas']);
            $routes->post('criar-pergunta/(:num)', [Eneagrama::class, 'createPergunta'], ['as' => 'modelos_de_testes_online_eneagrama.create_pergunta']);
            $routes->get('editar-pergunta/(:num)', [Eneagrama::class, 'editPergunta'], ['as' => 'modelos_de_testes_online_eneagrama.edit_pergunta']);
            $routes->put('atualizar-pergunta/(:num)', [Eneagrama::class, 'updatePergunta'], ['as' => 'modelos_de_testes_online_eneagrama.update_pergunta']);
            $routes->delete('excluir-pergunta/(:num)', [Eneagrama::class, 'deletePergunta'], ['as' => 'modelos_de_testes_online_eneagrama.delete_pergunta']);
            $routes->get('editar-respostas/(:num)', [Eneagrama::class, 'editRespostas'], ['as' => 'modelos_de_testes_online_eneagrama.edit_respostas']);
            $routes->post('salvar-respostas/(:num)', [Eneagrama::class, 'saveRespostas'], ['as' => 'modelos_de_testes_online_eneagrama.save_respostas']);
        });

        $routes->group('jung', static function ($routes) {
            $routes->get('(:num)', [Jung::class, 'index'], ['as' => 'modelos_de_testes_online_jung']);
            $routes->post('listar/(:num)', [Jung::class, 'list'], ['as' => 'modelos_de_testes_online_jung.list']);
            $routes->post('criar/(:num)', [Jung::class, 'create'], ['as' => 'modelos_de_testes_online_jung.create']);
            $routes->get('editar/(:num)', [Jung::class, 'edit'], ['as' => 'modelos_de_testes_online_jung.edit']);
            $routes->put('atualizar/(:num)', [Jung::class, 'update'], ['as' => 'modelos_de_testes_online_jung.update']);
            $routes->delete('excluir/(:num)', [Jung::class, 'delete'], ['as' => 'modelos_de_testes_online_jung.delete']);
        });

        $routes->group('estilos-lifo', static function ($routes) {
            $routes->get('(:num)', [EstilosLifo::class, 'index'], ['as' => 'modelos_de_testes_online_lifo']);
            $routes->post('listar/(:num)', [EstilosLifo::class, 'list'], ['as' => 'modelos_de_testes_online_lifo.list']);
            $routes->post('criar/(:num)', [EstilosLifo::class, 'create'], ['as' => 'modelos_de_testes_online_lifo.create']);
            $routes->get('editar/(:num)', [EstilosLifo::class, 'edit'], ['as' => 'modelos_de_testes_online_lifo.edit']);
            $routes->put('atualizar/(:num)', [EstilosLifo::class, 'update'], ['as' => 'modelos_de_testes_online_lifo.update']);
            $routes->delete('excluir/(:num)', [EstilosLifo::class, 'delete'], ['as' => 'modelos_de_testes_online_lifo.delete']);
        });

        $routes->group('entrevistas', static function ($routes) {
            $routes->get('(:num)', [Entrevistas::class, 'index'], ['as' => 'modelos_de_testes_online_entrevistas']);
            $routes->post('listar/(:num)', [Entrevistas::class, 'list'], ['as' => 'modelos_de_testes_online_entrevistas.list']);
            $routes->get('nova', [Entrevistas::class, 'new'], ['as' => 'modelos_de_testes_online_entrevistas.new']);
            $routes->post('criar/(:num)', [Entrevistas::class, 'create'], ['as' => 'modelos_de_testes_online_entrevistas.create']);
            $routes->get('editar/(:num)/(:any)', [Entrevistas::class, 'edit'], ['as' => 'modelos_de_testes_online_entrevistas.edit']);
            $routes->get('filtrar-competencias', [Entrevistas::class, 'filtrarCompetencias'], ['as' => 'modelos_de_testes_online_entrevistas.competencias']);
            $routes->put('atualizar/(:num)', [Entrevistas::class, 'update'], ['as' => 'modelos_de_testes_online_entrevistas.update']);
            $routes->delete('excluir/(:num)/(:any)', [Entrevistas::class, 'delete'], ['as' => 'modelos_de_testes_online_entrevistas.delete']);
        });

        $routes->group('preferencias', static function ($routes) {
            $routes->get('(:num)', [Preferencias::class, 'index'], ['as' => 'modelos_de_testes_online_preferencias']);
            $routes->post('listar/(:num)', [Preferencias::class, 'list'], ['as' => 'modelos_de_testes_online_preferencias.list']);
            $routes->post('criar/(:num)', [Preferencias::class, 'create'], ['as' => 'modelos_de_testes_online_preferencias.create']);
            $routes->get('editar/(:num)', [Preferencias::class, 'edit'], ['as' => 'modelos_de_testes_online_preferencias.edit']);
            $routes->put('atualizar/(:num)', [Preferencias::class, 'update'], ['as' => 'modelos_de_testes_online_preferencias.update']);
            $routes->delete('excluir/(:num)', [Preferencias::class, 'delete'], ['as' => 'modelos_de_testes_online_preferencias.delete']);
        });

        $routes->group('questoes', static function ($routes) {
            $routes->get('(:num)', [Questoes::class, 'index'], ['as' => 'modelos_de_testes_online_questoes']);
            $routes->post('listar/(:num)', [Questoes::class, 'list'], ['as' => 'modelos_de_testes_online_questoes.list']);
            $routes->post('criar/(:num)', [Questoes::class, 'create'], ['as' => 'modelos_de_testes_online_questoes.create']);
            $routes->get('editar/(:num)', [Questoes::class, 'edit'], ['as' => 'modelos_de_testes_online_questoes.edit']);
            $routes->put('atualizar/(:num)', [Questoes::class, 'update'], ['as' => 'modelos_de_testes_online_questoes.update']);
            $routes->delete('excluir/(:num)', [Questoes::class, 'delete'], ['as' => 'modelos_de_testes_online_questoes.delete']);
        });
    });

    $routes->group('emails-de-apoio', static function ($routes) {
        $routes->get('/', [EmailsDeApoio::class, 'index'], ['as' => 'emails_de_apoio']);
        $routes->post('listar', [EmailsDeApoio::class, 'list'], ['as' => 'emails_de_apoio.list']);
        $routes->post('criar', [EmailsDeApoio::class, 'create'], ['as' => 'emails_de_apoio.create']);
        $routes->get('editar/(:num)', [EmailsDeApoio::class, 'edit'], ['as' => 'emails_de_apoio.edit']);
        $routes->put('atualizar/(:num)', [EmailsDeApoio::class, 'update'], ['as' => 'emails_de_apoio.update']);
        $routes->delete('excluir/(:num)', [EmailsDeApoio::class, 'delete'], ['as' => 'emails_de_apoio.delete']);
    });

    $routes->group('banco-de-candidatos', static function ($routes) {
        $routes->get('/', [BancoDeCandidatos::class, 'index'], ['as' => 'banco_de_candidatos']);
        $routes->post('atualizar-filtro', [BancoDeCandidatos::class, 'getFilters'], ['as' => 'banco_de_candidatos.filters']);
        $routes->post('listar', [BancoDeCandidatos::class, 'list'], ['as' => 'banco_de_candidatos.list']);
        $routes->post('listar-historico-de-processos/(:num)', [BancoDeCandidatos::class, 'listHistorico'], ['as' => 'banco_de_candidatos.list_historico']);
        $routes->delete('(:num)', [BancoDeCandidatos::class, 'delete'], ['as' => 'banco_de_candidatos.delete']);
        $routes->post('notificar-atualizacao', [BancoDeCandidatos::class, 'notificarAtualizacao'], ['as' => 'banco_de_candidatos.notificar_atualizacao']);
        $routes->delete('limpar', [BancoDeCandidatos::class, 'limpar'], ['as' => 'banco_de_candidatos.truncate']);

        $routes->group('candidato', static function ($routes) {
            $routes->get('/', [Candidato::class, 'index'], ['as' => 'banco_de_candidatos.new']);
            $routes->post('/', [Candidato::class, 'create'], ['as' => 'banco_de_candidatos.create']);
            $routes->get('(:num)', [Candidato::class, 'edit'], ['as' => 'banco_de_candidatos.edit']);
            $routes->put('(:num)', [Candidato::class, 'update'], ['as' => 'banco_de_candidatos.update']);
            $routes->get('consultar-cep', [Candidato::class, 'consultarCep'], ['as' => 'banco_de_candidatos.consultar_cep']);
            $routes->get('atualizar-cidades', [Candidato::class, 'atualizarCidades'], ['as' => 'banco_de_candidatos.atualizar_cidades']);
            $routes->post('salvar-senha/(:num)', [Candidato::class, 'saveSenha'], ['as' => 'banco_de_candidatos.save_senha']);

            $routes->post('salvar-formacao-academica/(:num)', [FormacaoAcademica::class, 'save'], ['as' => 'banco_de_candidatos.save_formacao']);

            $routes->post('salvar-historico-profissional/(:num)', [HistoricoProfissional::class, 'save'], ['as' => 'banco_de_candidatos.save_historico']);
            $routes->delete('excluir-historico-profissional/(:num)', [HistoricoProfissional::class, 'delete'], ['as' => 'banco_de_candidatos.delete_historico']);

            $routes->post('salvar-objetivos-profissionais/(:num)', [ObjetivosProfissionais::class, 'save'], ['as' => 'banco_de_candidatos.save_objetivos']);

            $routes->post('listar-documentos/(:num)', [Documentos::class, 'list'], ['as' => 'banco_de_candidatos.list_documentos']);
            $routes->get('editar-documento/(:num)', [Documentos::class, 'edit'], ['as' => 'banco_de_candidatos.edit_documento']);
            $routes->get('visualizar-documento/(:num)', [Documentos::class, 'show'], ['as' => 'banco_de_candidatos.show_documento']);
            $routes->post('criar-documento/(:num)', [Documentos::class, 'create'], ['as' => 'banco_de_candidatos.create_documento']);
            $routes->post('atualizar-documento/(:num)', [Documentos::class, 'update'], ['as' => 'banco_de_candidatos.update_documento']);
            $routes->delete('excluir-documento/(:num)', [Documentos::class, 'delete'], ['as' => 'banco_de_candidatos.delete_documento']);
        });
    });

    $routes->group('gestao-de-vagas', static function ($routes) {
        $routes->get('/', [GestaoDeVagas::class, 'index'], ['as' => 'gestao_de_vagas']);
        $routes->post('listar', [GestaoDeVagas::class, 'list'], ['as' => 'gestao_de_vagas.list']);
        $routes->get('nova', [GestaoDeVagas::class, 'new'], ['as' => 'gestao_de_vagas.new']);
        $routes->post('criar', [GestaoDeVagas::class, 'create'], ['as' => 'gestao_de_vagas.create']);
        $routes->get('editar/(:num)', [GestaoDeVagas::class, 'edit'], ['as' => 'gestao_de_vagas.edit']);
        $routes->get('buscar-funcoes', [GestaoDeVagas::class, 'searchFuncoes'], ['as' => 'gestao_de_vagas.search_funcoes']);
        $routes->put('atualizar/(:num)', [GestaoDeVagas::class, 'update'], ['as' => 'gestao_de_vagas.update']);
        $routes->delete('excluir/(:num)', [GestaoDeVagas::class, 'delete'], ['as' => 'gestao_de_vagas.delete']);
    });

    $routes->group('fontes-aprovadores', static function ($routes) {
        $routes->get('/', [FontesAprovadores::class, 'index'], ['as' => 'fontes_aprovadores']);
        $routes->post('listar-fontes', [FontesAprovadores::class, 'listFontes'], ['as' => 'fontes_aprovadores.list_fontes']);
        $routes->post('listar-aprovadores', [FontesAprovadores::class, 'listAprovadores'], ['as' => 'fontes_aprovadores.list_aprovadores']);
        $routes->post('criar-fonte', [FontesAprovadores::class, 'createFonte'], ['as' => 'fontes_aprovadores.create_fonte']);
        $routes->get('editar-fonte/(:num)', [FontesAprovadores::class, 'editFonte'], ['as' => 'fontes_aprovadores.edit_fonte']);
        $routes->put('atualizar-fonte/(:num)', [FontesAprovadores::class, 'updateFonte'], ['as' => 'fontes_aprovadores.update_fonte']);
        $routes->delete('excluir-fonte/(:num)', [FontesAprovadores::class, 'deleteFonte'], ['as' => 'fontes_aprovadores.delete_fonte']);
        $routes->get('novo-aprovador', [FontesAprovadores::class, 'newAprovador'], ['as' => 'fontes_aprovadores.new_aprovador']);
        $routes->get('buscar-aprovadores', [FontesAprovadores::class, 'searchAprovadores'], ['as' => 'fontes_aprovadores.search_aprovadores']);
        $routes->post('criar-aprovador', [FontesAprovadores::class, 'createAprovador'], ['as' => 'fontes_aprovadores.create_aprovador']);
        $routes->delete('excluir-aprovador/(:num)', [FontesAprovadores::class, 'deleteAprovador'], ['as' => 'fontes_aprovadores.delete_aprovador']);
    });

    $routes->group('relatorios-de-gestao', static function ($routes) {
        $routes->get('/', [RelatoriosDeGestao::class, 'index'], ['as' => 'relatorios_de_gestao']);
        $routes->post('listar', [RelatoriosDeGestao::class, 'list'], ['as' => 'relatorios_de_gestao.list']);
        $routes->get('exportar-xlsx', [RelatoriosDeGestao::class, 'exportarXlsx'], ['as' => 'relatorios_de_gestao.export_xlsx']);
    });

    $routes->group('textos-de-emails-de-apoio', static function ($routes) {
        $routes->get('/', [TextosDeEmailsDeApoio::class, 'index'], ['as' => 'textos_de_emails_de_apoio']);
        $routes->post('listar', [TextosDeEmailsDeApoio::class, 'list'], ['as' => 'textos_de_emails_de_apoio.list']);
        $routes->post('criar', [TextosDeEmailsDeApoio::class, 'create'], ['as' => 'textos_de_emails_de_apoio.create']);
        $routes->get('editar/(:num)', [TextosDeEmailsDeApoio::class, 'edit'], ['as' => 'textos_de_emails_de_apoio.edit']);
        $routes->put('atualizar/(:num)', [TextosDeEmailsDeApoio::class, 'update'], ['as' => 'textos_de_emails_de_apoio.update']);
        $routes->delete('excluir/(:num)', [TextosDeEmailsDeApoio::class, 'delete'], ['as' => 'textos_de_emails_de_apoio.delete']);
    });
});
