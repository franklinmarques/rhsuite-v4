<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => 'empresa'], static function ($routes) {

    $routes->group('atividades', ['namespace' => 'App\Controllers\Atividades'], static function ($routes) {
        // Scheduler-Atividades
        $routes->group('scheduler', static function ($routes) {
            $routes->get('/', 'Scheduler::index', ['as' => 'scheduler_de_atividades']);
            $routes->post('listar', 'Scheduler::list', ['as' => 'scheduler_de_atividades.list']);
            $routes->post('criar', 'Scheduler::create', ['as' => 'scheduler_de_atividades.create']);
            $routes->get('editar/(:num)', 'Scheduler::edit/$1', ['as' => 'scheduler_de_atividades.edit']);
            $routes->put('atualizar/(:num)', 'Scheduler::update/$1', ['as' => 'scheduler_de_atividades.update']);
            $routes->delete('excluir/(:num)', 'Scheduler::delete/$1', ['as' => 'scheduler_de_atividades.delete']);
            $routes->get('visualizar-documentos/(:num)', 'Scheduler::showDocuments/$1', ['as' => 'scheduler_de_atividades.show_documents']);
            $routes->get('imprimir', 'Scheduler::print/$1', ['as' => 'scheduler_de_atividades.print']);
        });

        // Processos de atividades
        $routes->group('processos', ['namespace' => 'App\Controllers\Atividades\Processos'], static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'processos_de_atividades']);
            $routes->post('atualizar-filtros', 'Home::getFilters', ['as' => 'processos_de_atividades.filters']);
            $routes->post('listar', 'Home::list', ['as' => 'processos_de_atividades.list']);
            $routes->post('criar', 'Home::create', ['as' => 'processos_de_atividades.create']);
            $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'processos_de_atividades.edit']);
            $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'processos_de_atividades.update']);
            $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'processos_de_atividades.delete']);
        });
    });

    // Estrutura Organizacional
    $routes->group('departamentos-areas-setores', static function ($routes) {
        $routes->get('/', 'DepartamentosAreasSetores::index', ['as' => 'departamentos_areas_setores']);
        $routes->post('listar', 'DepartamentosAreasSetores::list', ['as' => 'departamentos_areas_setores.list']);
        $routes->post('criar-departamento', 'DepartamentosAreasSetores::createDepartamento', ['as' => 'departamentos_areas_setores.create_departamento']);
        $routes->get('editar-departamento/(:num)', 'DepartamentosAreasSetores::editDepartamento/$1', ['as' => 'departamentos_areas_setores.edit_departamento']);
        $routes->put('atualizar-departamento/(:num)', 'DepartamentosAreasSetores::updateDepartamento/$1', ['as' => 'departamentos_areas_setores.update_departamento']);
        $routes->delete('excluir-departamento/(:num)', 'DepartamentosAreasSetores::deleteDepartamento/$1', ['as' => 'departamentos_areas_setores.delete_departamento']);
        $routes->get('nova-area/(:num)', 'DepartamentosAreasSetores::newArea/$1', ['as' => 'departamentos_areas_setores.new_area']);
        $routes->post('criar-area', 'DepartamentosAreasSetores::createArea', ['as' => 'departamentos_areas_setores.create_area']);
        $routes->get('editar-area/(:num)', 'DepartamentosAreasSetores::editArea/$1', ['as' => 'departamentos_areas_setores.edit_area']);
        $routes->put('atualizar-area/(:num)', 'DepartamentosAreasSetores::updateArea/$1', ['as' => 'departamentos_areas_setores.update_area']);
        $routes->delete('excluir-area/(:num)', 'DepartamentosAreasSetores::deleteArea/$1', ['as' => 'departamentos_areas_setores.delete_area']);
        $routes->get('novo-setor/(:num)', 'DepartamentosAreasSetores::newSetor/$1', ['as' => 'departamentos_areas_setores.new_setor']);
        $routes->post('criar-setor', 'DepartamentosAreasSetores::createSetor', ['as' => 'departamentos_areas_setores.create_setor']);
        $routes->get('editar-setor/(:num)', 'DepartamentosAreasSetores::editSetor/$1', ['as' => 'departamentos_areas_setores.edit_setor']);
        $routes->put('atualizar-setor/(:num)', 'DepartamentosAreasSetores::updateSetor/$1', ['as' => 'departamentos_areas_setores.update_setor']);
        $routes->delete('excluir-setor/(:num)', 'DepartamentosAreasSetores::deleteSetor/$1', ['as' => 'departamentos_areas_setores.delete_setor']);
    });

    // Cargos-Funções
    $routes->group('cargos-funcoes', static function ($routes) {
        $routes->get('/', 'CargosFuncoes::index', ['as' => 'cargos_funcoes']);
        $routes->post('listar', 'CargosFuncoes::list', ['as' => 'cargos_funcoes.list']);
        $routes->post('criar-cargo', 'CargosFuncoes::createCargo', ['as' => 'cargos_funcoes.create_cargo']);
        $routes->get('editar-cargo/(:num)', 'CargosFuncoes::editCargo/$1', ['as' => 'cargos_funcoes.edit_cargo']);
        $routes->put('atualizar-cargo/(:num)', 'CargosFuncoes::updateCargo/$1', ['as' => 'cargos_funcoes.update_cargo']);
        $routes->delete('excluir-cargo/(:num)', 'CargosFuncoes::deleteCargo/$1', ['as' => 'cargos_funcoes.delete_cargo']);
        $routes->get('nova-funcao/(:num)', 'CargosFuncoes::newFuncao/$1', ['as' => 'cargos_funcoes.new_funcao']);
        $routes->post('criar-funcao', 'CargosFuncoes::createFuncao', ['as' => 'cargos_funcoes.create_funcao']);
        $routes->get('editar-funcao/(:num)', 'CargosFuncoes::editFuncao/$1', ['as' => 'cargos_funcoes.edit_funcao']);
        $routes->put('atualizar-funcao/(:num)', 'CargosFuncoes::updateFuncao/$1', ['as' => 'cargos_funcoes.update_funcao']);
        $routes->delete('excluir-funcao/(:num)', 'CargosFuncoes::deleteFuncao/$1', ['as' => 'cargos_funcoes.delete_funcao']);
    });

    // Requisições de Pessoal
    $routes->group('requisicoes-de-pessoal', ['namespace' => 'App\Controllers\RequisicoesDePessoal'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'requisicoes_de_pessoal']);
        $routes->post('atualizar-filtro', 'Home::filters', ['as' => 'requisicoes_de_pessoal.filters']);
        $routes->post('listar', 'Home::list', ['as' => 'requisicoes_de_pessoal.list']);
        $routes->get('nova', 'Home::new', ['as' => 'requisicoes_de_pessoal.new']);
        $routes->post('criar', 'Home::create', ['as' => 'requisicoes_de_pessoal.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'requisicoes_de_pessoal.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'requisicoes_de_pessoal.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'requisicoes_de_pessoal.delete']);
        $routes->post('informar-pendencia/(:num)', 'Home::informarPendencia/$1', ['as' => 'requisicoes_de_pessoal.informar_pendencia']);
        $routes->get('editar-status/(:num)', 'Home::editStatus/$1', ['as' => 'requisicoes_de_pessoal.edit_status']);
        $routes->post('salvar-status/(:num)', 'Home::saveStatus/$1', ['as' => 'requisicoes_de_pessoal.save_status']);
        $routes->post('publicar-vaga/(:num)', 'Home::publicarVaga/$1', ['as' => 'requisicoes_de_pessoal.publicar_vaga']);
        $routes->post('listar-aprovados', 'Home::listAprovados', ['as' => 'requisicoes_de_pessoal.list_aprovados']);
        $routes->get('relatorio/(:num)', 'Home::print/$1', ['as' => 'requisicoes_de_pessoal.relatorio']);
        $routes->get('recuperar-dados-da-requisicao/(:num)', 'Home::RecuperarDados/$1', ['as' => 'requisicoes_de_pessoal.recuperar_dados_da_requisicao']);
        $routes->get('relatorio-selecao/(:num)', 'Home::relatorioSelecao/$1', ['as' => 'requisicoes_de_pessoal.relatorio_selecao']);

        $routes->group('processo-seletivo', ['namespace' => 'App\Controllers\RequisicoesDePessoal\ProcessoSeletivo'], static function ($routes) {
            $routes->get('(:num)', 'Home::index/$1', ['as' => 'processo_seletivo']);
            $routes->post('listar/(:num)', 'Home::list/$1', ['as' => 'processo_seletivo.list']);
        });

        $routes->group('relatorio-consolidado', ['namespace' => 'App\Controllers\RequisicoesDePessoal'], static function ($routes) {
            $routes->get('/', 'RelatorioConsolidado::index', ['as' => 'requisicoes_de_pessoal.relatorio_consolidado']);
            $routes->get('pdf', 'RelatorioConsolidado::pdf', ['as' => 'requisicoes_de_pessoal.relatorio_consolidado.pdf']);
        });
    });

    // Processos Seletivos
    $routes->group('processos-seletivos', ['namespace' => 'App\Controllers\ProcessosSeletivos'], static function ($routes) {
        $routes->group('modelos-de-testes', ['namespace' => 'App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline'], static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'modelos_de_testes_online']);
            $routes->post('listar', 'Home::list', ['as' => 'modelos_de_testes_online.list']);
            $routes->post('criar', 'Home::create', ['as' => 'modelos_de_testes_online.create']);
            $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'modelos_de_testes_online.edit']);
            $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'modelos_de_testes_online.update']);
            $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'modelos_de_testes_online.delete']);
            $routes->get('imprimir/(:num)', 'Home::print/$1', ['as' => 'modelos_de_testes_online.print']);
            $routes->get('texto-exemplo/(:num)', 'Home::textoExemplo/$1', ['as' => 'modelos_de_testes_online.texto_exemplo']);

            $routes->group('instrucoes', static function ($routes) {
                $routes->get('(:num)', 'Instrucoes::index/$1', ['as' => 'modelos_de_testes_online_instrucoes']);
                $routes->post('salvar/(:num)', 'Instrucoes::save/$1', ['as' => 'modelos_de_testes_online_instrucoes.save']);
            });

            $routes->group('interpretacao-de-texto', static function ($routes) {
                $routes->get('(:num)', 'Texto::index/$1', ['as' => 'modelos_de_testes_online_texto']);
                $routes->post('salvar/(:num)', 'Texto::save/$1', ['as' => 'modelos_de_testes_online_texto.save']);
            });

            $routes->group('eneagrama', static function ($routes) {
                $routes->get('(:num)', 'Eneagrama::index/$1', ['as' => 'modelos_de_testes_online_eneagrama']);
                $routes->post('listar-perguntas/(:num)', 'Eneagrama::listPerguntas/$1', ['as' => 'modelos_de_testes_online_eneagrama.list_perguntas']);
                $routes->post('listar-respostas/(:num)', 'Eneagrama::listRespostas/$1', ['as' => 'modelos_de_testes_online_eneagrama.list_respostas']);
                $routes->post('criar-pergunta/(:num)', 'Eneagrama::createPergunta/$1', ['as' => 'modelos_de_testes_online_eneagrama.create_pergunta']);
                $routes->get('editar-pergunta/(:num)', 'Eneagrama::editPergunta/$1', ['as' => 'modelos_de_testes_online_eneagrama.edit_pergunta']);
                $routes->put('atualizar-pergunta/(:num)', 'Eneagrama::updatePergunta/$1', ['as' => 'modelos_de_testes_online_eneagrama.update_pergunta']);
                $routes->delete('excluir-pergunta/(:num)', 'Eneagrama::deletePergunta/$1', ['as' => 'modelos_de_testes_online_eneagrama.delete_pergunta']);
                $routes->get('editar-respostas/(:num)', 'Eneagrama::editRespostas/$1', ['as' => 'modelos_de_testes_online_eneagrama.edit_respostas']);
                $routes->post('salvar-respostas/(:num)', 'Eneagrama::saveRespostas/$1', ['as' => 'modelos_de_testes_online_eneagrama.save_respostas']);
            });

            $routes->group('jung', static function ($routes) {
                $routes->get('(:num)', 'Jung::index/$1', ['as' => 'modelos_de_testes_online_jung']);
                $routes->post('listar/(:num)', 'Jung::list/$1', ['as' => 'modelos_de_testes_online_jung.list']);
                $routes->post('criar/(:num)', 'Jung::create/$1', ['as' => 'modelos_de_testes_online_jung.create']);
                $routes->get('editar/(:num)', 'Jung::edit/$1', ['as' => 'modelos_de_testes_online_jung.edit']);
                $routes->put('atualizar/(:num)', 'Jung::update/$1', ['as' => 'modelos_de_testes_online_jung.update']);
                $routes->delete('excluir/(:num)', 'Jung::delete/$1', ['as' => 'modelos_de_testes_online_jung.delete']);
            });

            $routes->group('estilos-lifo', static function ($routes) {
                $routes->get('(:num)', 'EstilosLifo::index/$1', ['as' => 'modelos_de_testes_online_lifo']);
                $routes->post('listar/(:num)', 'EstilosLifo::list/$1', ['as' => 'modelos_de_testes_online_lifo.list']);
                $routes->post('criar/(:num)', 'EstilosLifo::create/$1', ['as' => 'modelos_de_testes_online_lifo.create']);
                $routes->get('editar/(:num)', 'EstilosLifo::edit/$1', ['as' => 'modelos_de_testes_online_lifo.edit']);
                $routes->put('atualizar/(:num)', 'EstilosLifo::update/$1', ['as' => 'modelos_de_testes_online_lifo.update']);
                $routes->delete('excluir/(:num)', 'EstilosLifo::delete/$1', ['as' => 'modelos_de_testes_online_lifo.delete']);
            });

            $routes->group('entrevistas', static function ($routes) {
                $routes->get('(:num)', 'Entrevistas::index/$1', ['as' => 'modelos_de_testes_online_entrevistas']);
                $routes->post('listar/(:num)', 'Entrevistas::list/$1', ['as' => 'modelos_de_testes_online_entrevistas.list']);
                $routes->get('nova', 'Entrevistas::new', ['as' => 'modelos_de_testes_online_entrevistas.new']);
                $routes->post('criar/(:num)', 'Entrevistas::create/$1', ['as' => 'modelos_de_testes_online_entrevistas.create']);
                $routes->get('editar/(:num)/(:any)', 'Entrevistas::edit/$1/$2', ['as' => 'modelos_de_testes_online_entrevistas.edit']);
                $routes->get('filtrar-competencias', 'Entrevistas::filtrarCompetencias', ['as' => 'modelos_de_testes_online_entrevistas.competencias']);
                $routes->put('atualizar/(:num)', 'Entrevistas::update/$1', ['as' => 'modelos_de_testes_online_entrevistas.update']);
                $routes->delete('excluir/(:num)/(:any)', 'Entrevistas::delete/$1/$2', ['as' => 'modelos_de_testes_online_entrevistas.delete']);
            });

            $routes->group('preferencias', static function ($routes) {
                $routes->get('(:num)', 'Preferencias::index/$1', ['as' => 'modelos_de_testes_online_preferencias']);
                $routes->post('listar/(:num)', 'Preferencias::list/$1', ['as' => 'modelos_de_testes_online_preferencias.list']);
                $routes->post('criar/(:num)', 'Preferencias::create/$1', ['as' => 'modelos_de_testes_online_preferencias.create']);
                $routes->get('editar/(:num)', 'Preferencias::edit/$1', ['as' => 'modelos_de_testes_online_preferencias.edit']);
                $routes->put('atualizar/(:num)', 'Preferencias::update/$1', ['as' => 'modelos_de_testes_online_preferencias.update']);
                $routes->delete('excluir/(:num)', 'Preferencias::delete/$1', ['as' => 'modelos_de_testes_online_preferencias.delete']);
            });

            $routes->group('questoes', static function ($routes) {
                $routes->get('(:num)', 'Questoes::index/$1', ['as' => 'modelos_de_testes_online_questoes']);
                $routes->post('listar/(:num)', 'Questoes::list/$1', ['as' => 'modelos_de_testes_online_questoes.list']);
                $routes->post('criar/(:num)', 'Questoes::create/$1', ['as' => 'modelos_de_testes_online_questoes.create']);
                $routes->get('editar/(:num)', 'Questoes::edit/$1', ['as' => 'modelos_de_testes_online_questoes.edit']);
                $routes->put('atualizar/(:num)', 'Questoes::update/$1', ['as' => 'modelos_de_testes_online_questoes.update']);
                $routes->delete('excluir/(:num)', 'Questoes::delete/$1', ['as' => 'modelos_de_testes_online_questoes.delete']);
            });
        });

        $routes->group('emails-de-apoio', static function ($routes) {
            $routes->get('/', 'EmailsDeApoio::index', ['as' => 'emails_de_apoio']);
            $routes->post('listar', 'EmailsDeApoio::list', ['as' => 'emails_de_apoio.list']);
            $routes->post('criar', 'EmailsDeApoio::create', ['as' => 'emails_de_apoio.create']);
            $routes->get('editar/(:num)', 'EmailsDeApoio::edit/$1', ['as' => 'emails_de_apoio.edit']);
            $routes->put('atualizar/(:num)', 'EmailsDeApoio::update/$1', ['as' => 'emails_de_apoio.update']);
            $routes->delete('excluir/(:num)', 'EmailsDeApoio::delete/$1', ['as' => 'emails_de_apoio.delete']);
        });

        $routes->group('banco-de-candidatos', ['namespace' => 'App\Controllers\ProcessosSeletivos\BancoDeCandidatos'], static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'banco_de_candidatos']);
            $routes->post('atualizar-filtro', 'Home::getFilter', ['as' => 'banco_de_candidatos.filters']);
            $routes->post('listar', 'Home::list', ['as' => 'banco_de_candidatos.list']);
            $routes->post('listar-historico-de-processos/(:num)', 'Home::listHistorico/$1', ['as' => 'banco_de_candidatos.list_historico']);
            $routes->delete('(:num)', 'Home::delete/$1', ['as' => 'banco_de_candidatos.delete']);
            $routes->post('notificar-atualizacao', 'Home::notificarAtualizacao', ['as' => 'banco_de_candidatos.notificar_atualizacao']);
            $routes->delete('limpar', 'Home::limpar', ['as' => 'banco_de_candidatos.truncate']);

            $routes->group('candidato', ['namespace' => 'App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato'], static function ($routes) {
                $routes->get('/', 'Home::index', ['as' => 'banco_de_candidatos.new']);
                $routes->post('/', 'Home::create', ['as' => 'banco_de_candidatos.create']);
                $routes->get('(:num)', 'Home::edit/$1', ['as' => 'banco_de_candidatos.edit']);
                $routes->put('(:num)', 'Home::update/$1', ['as' => 'banco_de_candidatos.update']);
                $routes->get('consultar-cep', 'Home::consultarCep', ['as' => 'banco_de_candidatos.consultar_cep']);
                $routes->get('atualizar-cidades', 'Home::atualizarCidades', ['as' => 'banco_de_candidatos.atualizar_cidades']);
                $routes->post('salvar-senha/(:num)', 'Home::saveSenha/$1', ['as' => 'banco_de_candidatos.save_senha']);

                $routes->post('salvar-formacao-academica/(:num)', 'FormacaoAcademica::save/$1', ['as' => 'banco_de_candidatos.save_formacao']);

                $routes->post('salvar-historico-profissional/(:num)', 'HistoricoProfissional::save/$1', ['as' => 'banco_de_candidatos.save_historico']);
                $routes->delete('excluir-historico-profissional/(:num)', 'HistoricoProfissional::delete/$1', ['as' => 'banco_de_candidatos.delete_historico']);

                $routes->post('salvar-objetivos-profissionais/(:num)', 'ObjetivosProfissionais::save/$1', ['as' => 'banco_de_candidatos.save_objetivos']);

                $routes->post('listar-documentos/(:num)', 'Documentos::listDocumentos/$1', ['as' => 'banco_de_candidatos.list_documentos']);
                $routes->get('editar-documento/(:num)', 'Documentos::editDocumento/$1', ['as' => 'banco_de_candidatos.edit_documento']);
                $routes->get('visualizar-documento/(:num)', 'Documentos::showDocumento/$1', ['as' => 'banco_de_candidatos.show_documento']);
                $routes->post('criar-documento/(:num)', 'Documentos::createDocumento/$1', ['as' => 'banco_de_candidatos.create_documento']);
                $routes->post('atualizar-documento/(:num)', 'Documentos::updateDocumento/$1', ['as' => 'banco_de_candidatos.update_documento']);
                $routes->delete('excluir-documento/(:num)', 'Documentos::deleteDocumento/$1', ['as' => 'banco_de_candidatos.delete_documento']);
            });
        });

        $routes->group('questoes', static function ($routes) {
            $routes->get('/', 'Home\ModelosDeTesteOnline::index', ['as' => 'recrutamento.questoes']);
            $routes->post('instrucoes', 'Home\ModelosDeTesteOnline::list', ['as' => 'recrutamento.questoes.instrucoes']);
            $routes->post('texto', 'Home\ModelosDeTesteOnline::createCargo', ['as' => 'recrutamento.questoes.texto']);
            $routes->get('eneagrama', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.eneagrama']);
            $routes->get('jung', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.jung']);
            $routes->get('lifo', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.lifo']);
            $routes->get('entrevistas', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.entrevistas']);
            $routes->get('preferencias', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.preferencias']);
            $routes->get('imprimir', 'Home\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.imprimir']);
        });

        $routes->group('gestao-de-vagas', static function ($routes) {
            $routes->get('/', 'GestaoDeVagas::index', ['as' => 'gestao_de_vagas']);
            $routes->post('listar', 'GestaoDeVagas::list', ['as' => 'gestao_de_vagas.list']);
            $routes->get('nova', 'GestaoDeVagas::new', ['as' => 'gestao_de_vagas.new']);
            $routes->post('criar', 'GestaoDeVagas::create', ['as' => 'gestao_de_vagas.create']);
            $routes->get('editar/(:num)', 'GestaoDeVagas::edit/$1', ['as' => 'gestao_de_vagas.edit']);
            $routes->get('buscar-funcoes', 'GestaoDeVagas::searchFuncoes', ['as' => 'gestao_de_vagas.search_funcoes']);
            $routes->put('atualizar/(:num)', 'GestaoDeVagas::update/$1', ['as' => 'gestao_de_vagas.update']);
            $routes->delete('excluir/(:num)', 'GestaoDeVagas::delete/$1', ['as' => 'gestao_de_vagas.delete']);
        });

        $routes->group('fontes-aprovadores', static function ($routes) {
            $routes->get('/', 'FontesAprovadores::index', ['as' => 'fontes_aprovadores']);
            $routes->post('listar-fontes', 'FontesAprovadores::listFontes', ['as' => 'fontes_aprovadores.list_fontes']);
            $routes->post('listar-aprovadores', 'FontesAprovadores::listAprovadores', ['as' => 'fontes_aprovadores.list_aprovadores']);
            $routes->post('criar-fonte', 'FontesAprovadores::createFonte', ['as' => 'fontes_aprovadores.create_fonte']);
            $routes->get('editar-fonte/(:num)', 'FontesAprovadores::editFonte/$1', ['as' => 'fontes_aprovadores.edit_fonte']);
            $routes->put('atualizar-fonte/(:num)', 'FontesAprovadores::updateFonte/$1', ['as' => 'fontes_aprovadores.update_fonte']);
            $routes->delete('excluir-fonte/(:num)', 'FontesAprovadores::deleteFonte/$1', ['as' => 'fontes_aprovadores.delete_fonte']);
            $routes->get('novo-aprovador', 'FontesAprovadores::newAprovador', ['as' => 'fontes_aprovadores.new_aprovador']);
            $routes->get('buscar-aprovadores', 'FontesAprovadores::searchAprovadores', ['as' => 'fontes_aprovadores.search_aprovadores']);
            $routes->post('criar-aprovador', 'FontesAprovadores::createAprovador', ['as' => 'fontes_aprovadores.create_aprovador']);
            $routes->delete('excluir-aprovador/(:num)', 'FontesAprovadores::deleteAprovador/$1', ['as' => 'fontes_aprovadores.delete_aprovador']);
        });

        $routes->group('relatorios-de-gestao', static function ($routes) {
            $routes->get('/', 'RelatoriosDeGestao::index', ['as' => 'relatorios_de_gestao']);
            $routes->post('listar', 'RelatoriosDeGestao::list', ['as' => 'relatorios_de_gestao.list']);
            $routes->get('exportar-xlsx', 'RelatoriosDeGestao::exportarXlsx', ['as' => 'relatorios_de_gestao.export_xlsx']);
        });

        $routes->group('textos-de-emails-de-apoio', static function ($routes) {
            $routes->get('/', 'TextosDeEmailsDeApoio::index', ['as' => 'textos_de_emails_de_apoio']);
            $routes->post('listar', 'TextosDeEmailsDeApoio::list', ['as' => 'textos_de_emails_de_apoio.list']);
            $routes->post('criar', 'TextosDeEmailsDeApoio::create', ['as' => 'textos_de_emails_de_apoio.create']);
            $routes->get('editar/(:num)', 'TextosDeEmailsDeApoio::edit/$1', ['as' => 'textos_de_emails_de_apoio.edit']);
            $routes->put('atualizar/(:num)', 'TextosDeEmailsDeApoio::update/$1', ['as' => 'textos_de_emails_de_apoio.update']);
            $routes->delete('excluir/(:num)', 'TextosDeEmailsDeApoio::delete/$1', ['as' => 'textos_de_emails_de_apoio.delete']);
        });
    });

    // Job Descriptor
    $routes->group('job-descriptor', ['namespace' => 'App\Controllers\JobDescriptor'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'job_descriptor']);
        $routes->post('listar', 'Home::list', ['as' => 'job_descriptor.list']);
    });

    // Gestão de Pessoas
    $routes->group('gestao-de-pessoas', ['namespace' => 'App\Controllers\GestaoDePessoas'], static function ($routes) {
        $routes->group('colaboradores', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'colaboradores']);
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

    $routes->group('treinamentos', ['namespace' => 'App\Controllers\Cursos'], static function ($routes) {
        $routes->get('/', 'Home::index', ['as' => 'treinamentos']);

        $routes->group('treinamentos-de-clientes', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'treinamentos_de_clientes']);
        });

        $routes->group('pilulas-de-conhecimento', static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'pilulas_de_conhecimento']);
        });
    });

    $routes->view('documentos-corporativos', 'manutencao');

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

    $routes->group('facilities', ['namespace' => 'App\Controllers\Facilities'], static function ($routes) {
        $routes->group('itens-de-vistoria-manutencao', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_itens_de_vistoria_manutencao']);
        });

        $routes->group('cadastro-estrutural', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_cadastro_estrutural']);
        });

        $routes->group('modelos-de-vistoria-manutencao', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_modelos_de_vistoria_manutencao']);
        });

        $routes->group('vistorias', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_vistorias']);
        });

        $routes->group('manutencoes', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_manutencoes']);
        });

        $routes->group('contas-mensais', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_contas_mensais']);
        });

        $routes->group('fornecedores', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_fornecedores']);
        });

        $routes->group('ordens-de-servico', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'facilities_ordens_de_servico']);
        });
    });

    $routes->group('servicos-terceirizados', ['namespace' => 'App\Controllers\ServicosTerceirizados'], static function ($routes) {
        $routes->group('apontamentos', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'servicos_terceirizados_apontamentos']);
        });

        $routes->group('requisicoes-de-pessoal', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'servicos_terceirizados_requisicoes_de_pessoal']);
        });
    });

    $routes->group('papd', ['namespace' => 'App\Controllers\Papd'], static function ($routes) {
        $routes->group('pacientes', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_pacientes']);
        });

        $routes->group('atividades-deficiencias', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_atividades_deficiencias']);
        });

        $routes->group('relatorio-de-medicao-individual', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_individual']);
        });

        $routes->group('relatorio-de-medicao-equipe', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_equipe']);
        });

        $routes->group('relatorio-de-medicao-consolidado', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_relatorio_de_medicao_consolidado']);
        });

        $routes->group('requisicoes-de-pessoal', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'papd_requisicoes_de_pessoal']);
        });
    });

    $routes->group('icom', ['namespace' => 'App\Controllers\Icom'], static function ($routes) {
        $routes->group('apontamentos', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_apontamentos']);
        });

        $routes->group('requisicoes-de-pessoal', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_requisicoes_de_pessoal']);
        });

        $routes->group('recursos-de-apoio-sp', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_recursos_de_apoio_sp']);
        });

        $routes->group('recursos-de-apoio-op', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_recursos_de_apoio_op']);
        });

        $routes->group('pesos', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_pesos']);
        });

        $routes->group('parametros-comportamentais', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_comportamentais']);
        });

        $routes->group('parametros-de-qualidade', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_de_qualidade']);
        });

        $routes->group('parametros-de-infraestrutura', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_de_infraestrutura']);
        });

        $routes->group('parametros-quantitativos', static function ($routes) {
            $routes->get('/', 'Pesquisas\Questoes::index/$1', ['as' => 'icom_parametros_quantitativos']);
        });
    });

    $routes->group('analises', static function ($routes) {
        $routes->group('ife', ['namespace' => 'App\Controllers\Analises\Ife'], static function ($routes) {
            $routes->get('/', 'Home::index', ['as' => 'analises_ife']);
            $routes->post('listar', 'Home::list', ['as' => 'analises_ife.list']);
            $routes->post('criar', 'Home::create', ['as' => 'analises_ife.create']);
            $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'analises_ife.edit']);
            $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'analises_ife.update']);
            $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'analises_ife.delete']);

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

    $routes->group('plataforma', ['namespace' => 'App\Controllers\Plataforma'], static function ($routes) {
        $routes->group('gestao-de-processos', static function ($routes) {
            $routes->get('/', 'GestaoDeProcessos::index', ['as' => 'gestao_de_processos']);
            $routes->post('listar', 'GestaoDeProcessos::list', ['as' => 'gestao_de_processos.list']);
            $routes->post('criar', 'GestaoDeProcessos::create', ['as' => 'gestao_de_processos.create']);
            $routes->get('editar/(:num)', 'GestaoDeProcessos::edit/$1', ['as' => 'gestao_de_processos.edit']);
            $routes->put('atualizar/(:num)', 'GestaoDeProcessos::update/$1', ['as' => 'gestao_de_processos.update']);
            $routes->delete('excluir/(:num)', 'GestaoDeProcessos::delete/$1', ['as' => 'gestao_de_processos.delete']);
        });
        $routes->group('backups', static function ($routes) {
            $routes->get('/', 'Backups::index', ['as' => 'backups']);
            $routes->post('listar', 'Backups::list', ['as' => 'backups.list']);
            $routes->post('criar', 'Backups::create', ['as' => 'backups.create']);
            $routes->get('editar/(:num)', 'Backups::edit/$1', ['as' => 'backups.edit']);
            $routes->put('atualizar/(:num)', 'Backups::update/$1', ['as' => 'backups.update']);
            $routes->delete('excluir/(:num)', 'Backups::delete/$1', ['as' => 'backups.delete']);
        });
        $routes->group('logs-de-acessos', static function ($routes) {
            $routes->get('/', 'LogsDeAcessos::index', ['as' => 'logs_de_acessos']);
            $routes->post('atualizar-filtros', 'LogsDeAcessos::getFilters', ['as' => 'logs_de_acessos.filters']);
            $routes->post('listar', 'LogsDeAcessos::list', ['as' => 'logs_de_acessos.list']);
            $routes->get('detalhes/(:num)', 'LogsDeAcessos::show/$1', ['as' => 'logs_de_acessos.show']);
            $routes->put('atualizar/(:num)', 'LogsDeAcessos::show/$1', ['as' => 'logs_de_acessos.refresh']);
            $routes->delete('excluir/(:num)', 'LogsDeAcessos::delete/$1', ['as' => 'logs_de_acessos.delete']);
            $routes->delete('excluir-todos', 'LogsDeAcessos::deleteAll', ['as' => 'logs_de_acessos.delete_all']);
        });
        $routes->group('paginas-visitadas', static function ($routes) {
            $routes->get('/', 'PaginasVisitadas::index', ['as' => 'paginas_visitadas']);
            $routes->post('listar', 'PaginasVisitadas::list', ['as' => 'paginas_visitadas.list']);
            $routes->put('excluir/(:num)', 'PaginasVisitadas::delete/$1', ['as' => 'paginas_visitadas.delete']);
            $routes->delete('excluir-todos', 'PaginasVisitadas::deleteAll', ['as' => 'paginas_visitadas.delete_all']);
        });
        $routes->group('documentos-termos', static function ($routes) {
            $routes->get('/', 'DocumentosTermos::index', ['as' => 'documentos_termos']);
            $routes->post('listar', 'DocumentosTermos::list', ['as' => 'documentos_termos.list']);
            $routes->post('criar', 'DocumentosTermos::create', ['as' => 'documentos_termos.create']);
            $routes->get('editar/(:num)', 'DocumentosTermos::edit/$1', ['as' => 'documentos_termos.edit']);
            $routes->put('atualizar/(:num)', 'DocumentosTermos::update/$1', ['as' => 'documentos_termos.update']);
            $routes->delete('excluir/(:num)', 'DocumentosTermos::delete/$1', ['as' => 'documentos_termos.delete']);
            $routes->get('visualizar/(:num)', 'DocumentosTermos::show/$1', ['as' => 'documentos_termos.show']);
        });
    });

});
