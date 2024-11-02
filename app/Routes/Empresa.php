<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => 'empresa'], static function ($routes) {

    // Scheduler-Atividades
    $routes->view('scheduler-atividades', 'manutencao');
    $routes->view('processos-atividades', 'manutencao');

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
        $routes->post('listar', 'Home::list', ['as' => 'requisicoes_de_pessoal.list']);
        $routes->get('nova', 'Home::new', ['as' => 'requisicoes_de_pessoal.new']);
        $routes->post('criar', 'Home::create', ['as' => 'requisicoes_de_pessoal.create']);
        $routes->get('editar/(:num)', 'Home::edit/$1', ['as' => 'requisicoes_de_pessoal.edit']);
        $routes->put('atualizar/(:num)', 'Home::update/$1', ['as' => 'requisicoes_de_pessoal.update']);
        $routes->delete('excluir/(:num)', 'Home::delete/$1', ['as' => 'requisicoes_de_pessoal.delete']);
        $routes->get('editar-status/(:num)', 'Home::editStatus/$1', ['as' => 'requisicoes_de_pessoal.edit_status']);
        $routes->post('salvar-status/(:num)', 'Home::saveStatus/$1', ['as' => 'requisicoes_de_pessoal.save_status']);
        $routes->post('publicar-vaga/(:num)', 'Home::publicarVaga/$1', ['as' => 'requisicoes_de_pessoal.publicar_vaga']);
        $routes->post('listar-aprovados', 'Home::listAprovados', ['as' => 'requisicoes_de_pessoal.list_aprovados']);
        $routes->get('processo-seletivo/(:num)', 'Home::delete/$1', ['as' => 'requisicoes_de_pessoal.processo_seletivo']);
        $routes->get('relatorio/(:num)', 'Home::delete/$1', ['as' => 'requisicoes_de_pessoal.relatorio']);

        $routes->group('relatorio-consolidado', ['namespace' => 'App\Controllers\RequisicoesDePessoal'], static function ($routes) {
            $routes->get('/', 'RelatorioConsolidado::index', ['as' => 'requisicoes_de_pessoal.relatorio_consolidado']);
            $routes->get('pdf', 'RelatorioConsolidado::pdf', ['as' => 'requisicoes_de_pessoal.relatorio_consolidado.pdf']);
        });
    });

    // Processos Seletivos
    $routes->group('processos-seletivos', static function ($routes) {
        $routes->group('modelos-de-teste', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\ModelosDeTesteOnline::index', ['as' => 'processos_seletivos.modelos_de_teste']);
            $routes->post('listar', 'ProcessosSeletivos\ModelosDeTesteOnline::list', ['as' => 'processos_seletivos.modelos_de_teste.list']);
            $routes->post('criar', 'ProcessosSeletivos\ModelosDeTesteOnline::create', ['as' => 'processos_seletivos.modelos_de_teste.create']);
            $routes->get('editar/(:num)', 'ProcessosSeletivos\ModelosDeTesteOnline::edit/$1', ['as' => 'processos_seletivos.modelos_de_teste.edit']);
            $routes->put('atualizar/(:num)', 'ProcessosSeletivos\ModelosDeTesteOnline::update/$1', ['as' => 'processos_seletivos.modelos_de_teste.update']);
            $routes->delete('excluir/(:num)', 'ProcessosSeletivos\ModelosDeTesteOnline::delete/$1', ['as' => 'processos_seletivos.modelos_de_teste.delete']);
        });
        $routes->group('emails-de-apoio', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\EmailsDeApoio::index', ['as' => 'processos_seletivos.emails_de_apoio']);
            $routes->post('listar', 'ProcessosSeletivos\EmailsDeApoio::list', ['as' => 'processos_seletivos.emails_de_apoio.list']);
            $routes->post('criar', 'ProcessosSeletivos\EmailsDeApoio::create', ['as' => 'processos_seletivos.emails_de_apoio.create']);
            $routes->get('editar/(:num)', 'ProcessosSeletivos\EmailsDeApoio::edit/$1', ['as' => 'processos_seletivos.emails_de_apoio.edit']);
            $routes->put('atualizar/(:num)', 'ProcessosSeletivos\EmailsDeApoio::update/$1', ['as' => 'processos_seletivos.emails_de_apoio.update']);
            $routes->delete('excluir/(:num)', 'ProcessosSeletivos\EmailsDeApoio::delete/$1', ['as' => 'processos_seletivos.emails_de_apoio.delete']);
        });
        $routes->group('questoes', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\ModelosDeTesteOnline::index', ['as' => 'recrutamento.questoes']);
            $routes->post('instrucoes', 'ProcessosSeletivos\ModelosDeTesteOnline::list', ['as' => 'recrutamento.questoes.instrucoes']);
            $routes->post('texto', 'ProcessosSeletivos\ModelosDeTesteOnline::createCargo', ['as' => 'recrutamento.questoes.texto']);
            $routes->get('eneagrama', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.eneagrama']);
            $routes->get('jung', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.jung']);
            $routes->get('lifo', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.lifo']);
            $routes->get('entrevistas', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.entrevistas']);
            $routes->get('preferencias', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.preferencias']);
            $routes->get('imprimir', 'ProcessosSeletivos\ModelosDeTesteOnline::editCargo/$1', ['as' => 'recrutamento.questoes.imprimir']);
        });
        $routes->group('fontes-aprovadores', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\FontesAprovadores::index', ['as' => 'processos_seletivos.fontes_aprovadores']);
            $routes->post('listar-fontes', 'ProcessosSeletivos\FontesAprovadores::listFontes', ['as' => 'processos_seletivos.fontes_aprovadores.list_fontes']);
            $routes->post('listar-aprovadores', 'ProcessosSeletivos\FontesAprovadores::listAprovadores', ['as' => 'processos_seletivos.fontes_aprovadores.list_aprovadores']);
            $routes->post('criar-fonte', 'ProcessosSeletivos\FontesAprovadores::createFonte', ['as' => 'processos_seletivos.fontes_aprovadores.create_fonte']);
            $routes->get('editar-fonte/(:num)', 'ProcessosSeletivos\FontesAprovadores::editFonte/$1', ['as' => 'processos_seletivos.fontes_aprovadores.edit_fonte']);
            $routes->put('atualizar-fonte/(:num)', 'ProcessosSeletivos\FontesAprovadores::updateFonte/$1', ['as' => 'processos_seletivos.fontes_aprovadores.update_fonte']);
            $routes->delete('excluir-fonte/(:num)', 'ProcessosSeletivos\FontesAprovadores::deleteFonte/$1', ['as' => 'processos_seletivos.fontes_aprovadores.delete_fonte']);
            $routes->get('novo-aprovador', 'ProcessosSeletivos\FontesAprovadores::newAprovador', ['as' => 'processos_seletivos.fontes_aprovadores.new_aprovador']);
            $routes->get('buscar-aprovadores', 'ProcessosSeletivos\FontesAprovadores::searchAprovadores', ['as' => 'processos_seletivos.fontes_aprovadores.search_aprovadores']);
            $routes->post('criar-aprovador', 'ProcessosSeletivos\FontesAprovadores::createAprovador', ['as' => 'processos_seletivos.fontes_aprovadores.create_aprovador']);
            $routes->delete('excluir-aprovador/(:num)', 'ProcessosSeletivos\FontesAprovadores::deleteAprovador/$1', ['as' => 'processos_seletivos.fontes_aprovadores.delete_aprovador']);
        });

        $routes->group('relatorios-de-gestao', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\RelatoriosDeGestao::index', ['as' => 'processos_seletivos.relatorios_de_gestao']);
            $routes->post('listar', 'ProcessosSeletivos\RelatoriosDeGestao::list', ['as' => 'processos_seletivos.relatorios_de_gestao.list']);
            $routes->get('exportar-xlsx', 'ProcessosSeletivos\RelatoriosDeGestao::exportarXlsx', ['as' => 'processos_seletivos.relatorios_de_gestao.export_xlsx']);
        });

        $routes->group('textos-de-emails-de-apoio', static function ($routes) {
            $routes->get('/', 'ProcessosSeletivos\TextosDeEmailsDeApoio::index', ['as' => 'processos_seletivos.textos_emails_de_apoio']);
            $routes->post('listar', 'ProcessosSeletivos\TextosDeEmailsDeApoio::list', ['as' => 'processos_seletivos.textos_emails_de_apoio.list']);
            $routes->post('criar', 'ProcessosSeletivos\TextosDeEmailsDeApoio::create', ['as' => 'processos_seletivos.textos_emails_de_apoio.create']);
            $routes->get('editar/(:num)', 'ProcessosSeletivos\TextosDeEmailsDeApoio::edit/$1', ['as' => 'processos_seletivos.textos_emails_de_apoio.edit']);
            $routes->put('atualizar/(:num)', 'ProcessosSeletivos\TextosDeEmailsDeApoio::update/$1', ['as' => 'processos_seletivos.textos_emails_de_apoio.update']);
            $routes->delete('excluir/(:num)', 'ProcessosSeletivos\TextosDeEmailsDeApoio::delete/$1', ['as' => 'processos_seletivos.textos_emails_de_apoio.delete']);
        });
    });

    $routes->group('gestao-de-vagas', static function ($routes) {
        $routes->get('/', 'GestaoDeVagas::index', ['as' => 'gestao_de_vagas.modelos']);
        $routes->post('listar', 'GestaoDeVagas::list', ['as' => 'gestao_de_vagas.list']);
        $routes->get('nova', 'GestaoDeVagas::new', ['as' => 'gestao_de_vagas.new']);
        $routes->post('criar', 'GestaoDeVagas::create', ['as' => 'gestao_de_vagas.create']);
        $routes->get('editar/(:num)', 'GestaoDeVagas::edit/$1', ['as' => 'gestao_de_vagas.edit']);
        $routes->get('buscar-funcoes', 'GestaoDeVagas::searchFuncoes', ['as' => 'gestao_de_vagas.search_funcoes']);
        $routes->get('buscar-cidades', 'GestaoDeVagas::searchCidades', ['as' => 'gestao_de_vagas.search_cidades']);
        $routes->put('atualizar/(:num)', 'GestaoDeVagas::update/$1', ['as' => 'gestao_de_vagas.update']);
        $routes->delete('excluir/(:num)', 'GestaoDeVagas::delete/$1', ['as' => 'gestao_de_vagas.delete']);
    });

    // Job Descriptor
    $routes->view('job-descriptor', 'manutencao');

    // Gestão de Pessoas
    $routes->view('colaboradores', 'manutencao');
    $routes->view('colaboradores/importacao', 'manutencao');
    $routes->view('gestao-de-pessoal', 'manutencao');
    $routes->view('colaboradores/exames-periodicos', 'manutencao');
    $routes->view('colaboradores/afastamentos', 'manutencao');
    $routes->view('colaboradores/admissoes', 'manutencao');
    $routes->view('colaboradores/demissoes', 'manutencao');
    $routes->view('colaboradores/documentos', 'manutencao');
    $routes->view('colaboradores/aniversariantes', 'manutencao');
    $routes->view('alocacoes-de-treinamentos', 'manutencao');
    $routes->view('avaliacoes-de-experiencia', 'manutencao');
    $routes->view('avaliacoes-periodicas', 'manutencao');
    $routes->view('pdi', 'manutencao');

//    $routes->view('modelos-de-testes-online', 'manutencao');
//    $routes->view('emails-de-apoio', 'manutencao');
//    $routes->view('banco-de-candidatos', 'manutencao');
//    $routes->view('vagas-publicadas', 'manutencao');
//    $routes->view('visualizar-vagas-publicadas', 'manutencao');
//    $routes->view('fontes-aprovadores', 'manutencao');
//    $routes->view('relatorios-de-gestao', 'manutencao');
//    $routes->view('texto-de-email-de-apoio', 'manutencao');

    // Programas de Capacitação
    $routes->view('treinamentos', 'manutencao');
    $routes->view('treinamentos-de-clientes', 'manutencao');
    $routes->view('pilulas-de-conhecimento', 'manutencao');

    $routes->view('documentos-corporativos', 'manutencao');

    // Ferramentas de Assessment
    $routes->view('modelos-de-pesquisa-assessment', 'manutencao');
    $routes->view('personalidade-eneagrama', 'manutencao');
    $routes->view('personalidade-jung', 'manutencao');
    $routes->view('personalidade-estilos-lifo', 'manutencao');

    $routes->view('mapeamento-de-competencias', 'manutencao');
    $routes->view('avaliacoes-de-competencias', 'manutencao');
    $routes->view('modelos-de-avaliacoes', 'manutencao');
    $routes->view('avaliacoes-por-periodo-de-experiencia', 'manutencao');
    $routes->view('avaliacoes-periodicas-de-desempenho', 'manutencao');

    $routes->group('pesquisas', static function ($routes) {
        $routes->group('clima', static function ($routes) {
            $routes->get('/', 'Pesquisas\Clima::index', ['as' => 'pesquisas.clima']);
            $routes->post('listar', 'Pesquisas\Clima::list', ['as' => 'pesquisas.clima.list']);
            $routes->get('editar/(:num)', 'Pesquisas\Clima::edit/$1', ['as' => 'pesquisas.clima.edit']);
            $routes->post('criar', 'Pesquisas\Clima::create', ['as' => 'pesquisas.clima.create']);
            $routes->put('atualizar/(:num)', 'Pesquisas\Clima::update/$1', ['as' => 'pesquisas.clima.update']);
            $routes->delete('excluir/(:num)', 'Pesquisas\Clima::delete/$1', ['as' => 'pesquisas.clima.delete']);
            $routes->get('participantes/(:num)', 'Pesquisas\Clima::participantes/$1', ['as' => 'pesquisas.clima.participantes']);
        });

        $routes->group('modelos', static function ($routes) {
            $routes->get('/', 'Pesquisas\Modelos::index', ['as' => 'pesquisas.modelos']);
            $routes->post('listar', 'Pesquisas\Modelos::list', ['as' => 'pesquisas.modelos.list']);
            $routes->post('criar', 'Pesquisas\Modelos::create', ['as' => 'pesquisas.modelos.create']);
            $routes->get('editar/(:num)', 'Pesquisas\Modelos::edit/$1', ['as' => 'pesquisas.modelos.edit']);
            $routes->put('atualizar/(:num)', 'Pesquisas\Modelos::update/$1', ['as' => 'pesquisas.modelos.update']);
            $routes->delete('excluir/(:num)', 'Pesquisas\Modelos::delete/$1', ['as' => 'pesquisas.modelos.delete']);
            $routes->get('instrucoes/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.modelos.instrucoes']);

            $routes->get('personalidade/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.personalidade']);
            $routes->get('jung/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.jung']);
            $routes->get('jung/estilos/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.jung.estilos']);
            $routes->get('lifo/estilos/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.lifo.estilos']);
            $routes->get('alternativas/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.alternativas']);
            $routes->get('orientacoes/(:num)', 'Pesquisas\Modelos::instrucoes/$1', ['as' => 'pesquisas.orientacoes']);
        });
        $routes->group('questoes', static function ($routes) {
            $routes->get('(:num)', 'Pesquisas\Questoes::index/$1', ['as' => 'pesquisas.questoes']);
            $routes->post('listar/(:num)', 'Pesquisas\Questoes::list/$1', ['as' => 'pesquisas.questoes.list']);
            $routes->get('nova/(:num)', 'Pesquisas\Questoes::new/$1', ['as' => 'pesquisas.questoes.new']);
            $routes->post('criar/(:num)', 'Pesquisas\Questoes::create/$1', ['as' => 'pesquisas.questoes.create']);
            $routes->get('editar/(:num)', 'Pesquisas\Questoes::edit/$1', ['as' => 'pesquisas.questoes.edit']);
            $routes->put('atualizar/(:num)', 'Pesquisas\Questoes::update/$1', ['as' => 'pesquisas.questoes.update']);
            $routes->delete('excluir/(:num)', 'Pesquisas\Questoes::delete/$1', ['as' => 'pesquisas.questoes.delete']);

            $routes->post('listar-categoria/(:num)', 'Pesquisas\Questoes::listCategoria/$1', ['as' => 'pesquisas.questoes.list_categorias']);
            $routes->post('criar-categoria/(:num)', 'Pesquisas\Questoes::createCategoria/$1', ['as' => 'pesquisas.questoes.create_categoria']);
            $routes->get('editar-categoria/(:num)', 'Pesquisas\Questoes::editCategoria/$1', ['as' => 'pesquisas.questoes.edit_categoria']);
            $routes->put('atualizar-categoria/(:num)', 'Pesquisas\Questoes::updateCategoria/$1', ['as' => 'pesquisas.questoes.update_categoria']);
            $routes->delete('excluir-categoria/(:num)', 'Pesquisas\Questoes::deleteCategoria/$1', ['as' => 'pesquisas.questoes.delete_categoria']);

            $routes->post('listar-resposta/(:num)', 'Pesquisas\Questoes::listRespostas/$1', ['as' => 'pesquisas.questoes.list_respostas']);
            $routes->get('editar-respostas/(:num)', 'Pesquisas\Questoes::editRespostas/$1', ['as' => 'pesquisas.questoes.edit_respostas']);
            $routes->put('salvar-respostas/(:num)', 'Pesquisas\Questoes::saveRespostas/$1', ['as' => 'pesquisas.questoes.save_respostas']);

        });
    });

    $routes->view('pesquisa-de-clima-organizacional', 'manutencao');
    $routes->view('pesquisa-de-perfil-profissional', 'manutencao');
    $routes->view('modelos-de-pesquisa-assessment', 'manutencao');

    $routes->group('facilities', static function ($routes) {
        $routes->view('itens-de-vistoria-manutencao', 'manutencao');
        $routes->view('cadastro-estrutural', 'manutencao');
        $routes->view('modelos-de-vistoria-manutencao', 'manutencao');
        $routes->view('vistorias', 'manutencao');
        $routes->view('manutencoes', 'manutencao');
        $routes->view('contas-mensais-de-facilities', 'manutencao');
        $routes->view('fornecedores', 'manutencao');

        $routes->view('ordens-de-servico', 'manutencao');
    });

    $routes->group('icom', static function ($routes) {
        $routes->view('produtos', 'manutencao');
        $routes->view('clientes', 'manutencao');
        $routes->view('propostas', 'manutencao');
        $routes->view('contratos', 'manutencao');
        $routes->view('modelos-de-propostas', 'manutencao');
    });

    $routes->view('relatorios-de-gestao', 'manutencao');

    $routes->view('pj/colaboradores', 'manutencao');

    $routes->view('dimensionamento/estruturas-processos', 'manutencao');
    $routes->view('dimensionamento/equipes', 'manutencao');
    $routes->view('dimensionamento/crono-analises', 'manutencao');
    $routes->view('dimensionamento/plano-de-trabalho', 'manutencao');

    $routes->view('st/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/st', 'manutencao');

    $routes->view('cd/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/cd', 'manutencao');

    $routes->view('ei/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/ei', 'manutencao');

    $routes->view('papd/pacientes', 'manutencao');
    $routes->view('papd/atividades-deficiencias', 'manutencao');
    $routes->view('papd/relatorio-de-medicao-individual', 'manutencao');
    $routes->view('papd/relatorio-de-medicao-equipe', 'manutencao');
    $routes->view('papd/relatorio-de-medicao-consolidado', 'manutencao');
    $routes->view('requisicoes-de-pessoal/papd', 'manutencao');

    $routes->view('cdh/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/cdh', 'manutencao');

    $routes->view('icom/sessoes-de-libras', 'manutencao');
    $routes->view('icom/produtos', 'manutencao');
    $routes->view('icom/clientes', 'manutencao');

    $routes->view('icom/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/icom', 'manutencao');
    $routes->view('icom/recursos-de-apoio-sp', 'manutencao');
    $routes->view('icom/recursos-de-apoio-op', 'manutencao');
    $routes->view('icom/pesos', 'manutencao');
    $routes->view('icom/parametros-comportamentais', 'manutencao');
    $routes->view('icom/parametros-de-qualidade', 'manutencao');
    $routes->view('icom/parametros-de-infraestrutura', 'manutencao');
    $routes->view('icom/parametros-quantitativos', 'manutencao');

    $routes->view('adm-fin/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/adm-fin', 'manutencao');

    $routes->view('gexec/apontamentos', 'manutencao');
    $routes->view('requisicoes-de-pessoal/gexec', 'manutencao');

    $routes->view('gestao-de-processos', 'manutencao');
    $routes->view('backups', 'manutencao');
    $routes->view('logs-acessos', 'manutencao');
    $routes->view('paginas-visitadas', 'manutencao');
    $routes->view('termos-de-uso-consentimento', 'manutencao');

    $routes->view('analises-ife', 'manutencao');
    $routes->view('analises-efe', 'manutencao');
    $routes->view('analises-cfe', 'manutencao');
    $routes->view('analises-swot', 'manutencao');
    $routes->view('analises-concorrencia-multicriterios', 'manutencao');
    $routes->view('analises-percepcao-grupos', 'manutencao');
    $routes->view('analises-adl', 'manutencao');
    $routes->view('analises-lucratividade', 'manutencao');
    $routes->view('analises-ge', 'manutencao');
    $routes->view('analises-estrutura-das-industrias', 'manutencao');
    $routes->view('analises-forcas-competitivas', 'manutencao');
    $routes->view('analises-elasticidade', 'manutencao');
    $routes->view('analises-equilibrio', 'manutencao');
    $routes->view('analises-tomada-de-decisao', 'manutencao');
    $routes->view('analises-maturidade-digital', 'manutencao');
    $routes->view('analises-bcg', 'manutencao');
    $routes->view('analises-portifolio', 'manutencao');
    $routes->view('analises-industrias', 'manutencao');
    $routes->view('analises-grupos', 'manutencao');
});
