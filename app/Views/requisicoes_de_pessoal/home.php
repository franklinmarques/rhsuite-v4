<?php

/**
 * @var string $modulo
 * @var int $totalFilters
 * @var string $inicio
 * @var string $termino
 */

use App\Cells\BreadcrumbCell;
use App\Enums\GestaoDeVaga\TipoVinculoEnum;
use App\Enums\RequisicaoDePessoal\ConfidencialEnum;
use App\Enums\RequisicaoDePessoal\EstagioEnum;
use App\Enums\RequisicaoDePessoal\JustificativaContratacaoEnum;
use App\Enums\RequisicaoDePessoal\StatusEnum;
use App\Enums\RequisicaoDePessoal\TipoVagaEnum;
use App\Enums\Usuario\NivelAcessoEnum;
use App\Enums\Usuario\TipoEnum;

?>
<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    #id {
        cursor: not-allowed;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view_cell(BreadcrumbCell::class, ['active' => 'Requisições de pessoal' . $modulo]) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar requisições de pessoal<?= $modulo ?></span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <div class="row justify-content-between">
                <div class="col">
                    <button id="addRequisicaoDePessoal" class="btn btn-sm btn-primary"
                            onclick="addRequisicaoDePessoal()" title="Adicionar requisição de pessoal">
                        <i class="fa fa-plus"></i><span class="d-none d-sm-inline"> Requisição de pessoal</span>
                    </button>
                    <a class="btn btn-sm btn-default"
                       href="<?= url_to('requisicoes_de_pessoal.relatorio_consolidado') ?>"
                       title="Relatório consolidado">
                        <i class="fa fa-print"></i><span class="d-none d-sm-inline"> Relatório consolidado</span>
                    </a>
                </div>
                <div class="col-auto">
                    <button id="btnFiltro" class="btn btn-sm btn-secondary" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseFiltro" aria-expanded="false"
                            aria-controls="collapseFiltro" title="Exibir filtros">
                        <i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Filtros</span>
                        <?php if ($totalFilters): ?>
                            <span class="badge rounded-pill text-bg-warning"><?= $totalFilters ?></span>
                        <?php endif; ?>
                    </button>
                </div>
            </div>
            <div class="collapse mt-3" id="collapseFiltro">
                <form action="#" id="form_filtro">
                    <div class="card card-body">
                        <div class="row">
                            <div class="col mb-3">
                                <label for="filtro_status" class="form-label">Status</label>
                                <select name="status" id="filtro_status" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_estagio" class="form-label">Estágio</label>
                                <select name="estagio" id="filtro_estagio" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_municipio" class="form-label">Município</label>
                                <select id="filtro_municipio" name="municipio" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 mb-3">
                                <label for="filtro_departamento" class="form-label">Departamento</label>
                                <select id="filtro_departamento" name="departamento" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col-4 mb-3">
                                <label for="filtro_cargo" class="form-label">Cargo</label>
                                <select id="filtro_cargo" name="cargo" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col-2 mb-3">
                                <label for="filtro_data_inicio" class="form-label">Data início</label>
                                <input id="filtro_data_inicio" name="inicio" type="text" value="<?= $inicio ?>"
                                       class="form-control text-center flatpickr">
                            </div>
                            <div class="col-2 mb-3">
                                <label for="filtro_data_termino" class="form-label">Data término</label>
                                <input id="filtro_data_termino" name="termino" type="text"
                                       value="<?= $termino ?>" class="form-control text-center flatpickr">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <button type="reset" class="btn btn-sm btn-secondary" id="btnLimparFiltros">
                                    <i class="fa fa-eraser"></i> Limpar filtros
                                </button>
                                <button type="submit" class="btn btn-sm btn-default float-end"
                                        id="btnFiltrarResultados">
                                    <i class="fa fa-filter"></i> Filtrar resultados
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_requisicoes_de_pessoal" class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col" class="text-end">#</th>
                    <th scope="col">Abertura</th>
                    <th scope="col">Fech.</th>
                    <th scope="col">Canc.</th>
                    <th scope="col">Justificativa contratação</th>
                    <th scope="col">Status</th>
                    <th scope="col">Estágio</th>
                    <th scope="col">Selecionador(a)</th>
                    <th scope="col">Total vagas</th>
                    <th scope="col">Cargo/função</th>
                    <th scope="col">Depto./Área/requisitante - Empresa/requisitante</th>
                    <th scope="col">Qtde. vagas</th>
                    <th scope="col">Previsão início</th>
                    <th scope="col">Cargo/função</th>
                    <th scope="col">Qtd vgs. abertas</th>
                    <th scope="col">Qtd vgs. preenchidas</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody class="table-group-divider align-top"></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_requisicao_de_pessoal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar requisição de pessoal</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_requisicao_de_pessoal">
                    <input type="hidden" name="numero" value="">
                    <div class="row align-items-start">
                        <div class="col-2 mb-3">
                            <label for="id" class="form-label">N&ordm; da requisição</label>
                            <input type="text" class="form-control" name="id" id="id" readonly required>
                        </div>
                        <div class="col-auto mb-3">
                            <label for="requisicao_confidencial" class="form-label">Perfil</label>
                            <?= form_dropdown('requisicao_confidencial', ConfidencialEnum::dropdown(), '', 'id="requisicao_confidencial" class="form-select" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col mb-3 pt-4">
                            <div class="float-end">
                                <button type="button" class="btn btn-success" disabled id="btnAprovarContratacao1"
                                        onclick="aprovarContratacao()">Aprovar contratação
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar
                                </button>
                                <button type="button" class="btn btn-success" id="btnSaveRequisicaoPessoal"
                                        onclick="saveRequisicaoDePessoal()">Salvar
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-9 mb-3">
                            <label for="selecionador" class="form-label">Nome do(a) selecionador(a)</label>
                            <input type="text" class="form-control" name="selecionador" id="selecionador">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="spa" class="form-label">SPA</label>
                            <input type="text" class="form-control number" name="spa" id="spa">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row align-items-start">
                        <div class="col-auto mb-3">
                            <label for="tipo_vaga" class="form-label">Tipo de vaga</label>
                            <?= form_dropdown('tipo_vaga', TipoVagaEnum::dropdown(), '', 'id="tipo_vaga" class="form-select" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="data_abertura" class="form-label">Data abertura RP</label>
                            <input type="text" class="form-control text-center flatpickr" name="data_abertura"
                                   id="data_abertura" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-auto mb-3 pt-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" name="vagas_deficiente"
                                       id="vagas_deficiente">
                                <label class="form-check-label" for="vagas_deficiente">
                                    Vagas para deficientes
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8 mb-3">
                            <label for="descricao_pendencias" class="form-label">Pendências na RP</label>
                            <textarea id="descricao_pendencias" name="descricao_pendencias"
                                      class="form-control text-danger" rows="4" readonly></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="row-cols">
                                <label for="data_processo_seletivo" class="form-label">Data início processo
                                    seletivo</label>
                                <input type="text" class="form-control text-center flatpickr"
                                       name="data_processo_seletivo" id="data_processo_seletivo">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="row-cols">
                                <br>
                                <button type="button" class="btn btn-warning" id="informar_pendencia"
                                        onclick="informarPendenciaRequisicao()">Informar requisitante sobre pendência
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php if (session('tipo') != TipoEnum::FUNCIONARIO->value): ?>
                        <div class="row align-items-start">
                            <div class="col-auto mb-3">
                                <label for="estagio" class="form-label">Estágio</label>
                                <?= form_dropdown('estagio', EstagioEnum::dropdown(), '', 'id="estagio" class="form-select" required') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="status" class="form-label">Status</label>
                                <?= form_dropdown('status', StatusEnum::dropdown(), '', 'id="status" class="form-select" required') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto mb-3 pt-4">
                                <button type="button" class="btn btn-success" disabled id="btnAprovarContratacao2"
                                        onclick="aprovarContratacao()">Aprovar contratação
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('departamento') === 'Gestão de Pessoas' or session('tipo') === TipoEnum::EMPRESA->value): ?>
                        <div class="row gestao_pessoas">
                            <div class="col-3 mb-3">
                                <label for="data_fechamento" class="form-label">Data fechamento RP</label>
                                <input type="text" class="form-control text-center flatpickr" name="data_fechamento"
                                       id="data_fechamento">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="data_solicitacao_exame" class="form-label">Data solicitação exame
                                    médico</label>
                                <input type="text" class="form-control text-center flatpickr"
                                       name="data_solicitacao_exame" id="data_solicitacao_exame">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="dias_ativos" class="form-label">Dias ativos</label>
                                <input type="text" class="form-control" name="dias_ativos" id="dias_ativos" x-data
                                       x-mask="99999">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="data_suspensao" class="form-label">Data suspensão RP</label>
                                <input type="text" class="form-control text-center flatpickr" name="data_suspensao"
                                       id="data_suspensao">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="data_cancelamento" class="form-label">Data cancelamento RP</label>
                                <input type="text" class="form-control text-center flatpickr" name="data_cancelamento"
                                       id="data_cancelamento">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row-cols mb-3">
                        <label for="id_departamento" class="form-label">Departamento</label>
                        <select name="id_departamento" id="id_departamento" class="form-select estruturas" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-cols mb-3">
                        <label for="id_area" class="form-label">Área</label>
                        <select name="id_area" id="id_area" class="form-select estruturas" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-cols mb-3">
                        <label for="id_setor" class="form-label">Setor</label>
                        <select name="id_setor" id="id_setor" class="form-select estruturas" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-cols mb-3">
                        <label for="requisitante_interno" class="form-label">Requisitante interno</label>
                        <select name="requisitante_interno" id="requisitante_interno" class="form-select" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-cols mb-3">
                        <label for="requisitante_externo" class="form-label">Requisitante externo</label>
                        <select name="requisitante_externo" id="requisitante_externo" class="form-select" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <hr>
                    <fieldset>
                        <legend>Dados do contrato e centro de custo</legend>
                        <div class="row">
                            <div class="col-3 mb-3">
                                <label for="numero_contrato" class="form-label">Número do contrato</label>
                                <input type="text" class="form-control number" name="numero_contrato"
                                       id="numero_contrato">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="regime_contratacao" class="form-label">Regime de contratação</label>
                                <?= form_dropdown('regime_contratacao', TipoVinculoEnum::dropdown(), '', 'id="regime_contratacao" class="form-select" required') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="centro_custo" class="form-label">Centro de custo</label>
                                <input type="text" class="form-control" name="centro_custo" id="centro_custo">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Dados da vaga</legend>
                        <div class="row-cols mb-3">
                            <label for="cargo_externo" class="form-label">Cargo externo</label>
                            <input type="text" class="form-control" name="cargo_externo" id="cargo_externo">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="cargo_interno" class="form-label">Cargo interno</label>
                            <select name="cargo_interno" id="cargo_interno" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="funcao_externa" class="form-label">Função externa</label>
                            <input type="text" class="form-control" name="funcao_externa" id="funcao_externa">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="funcao_interna" class="form-label">Função interna</label>
                            <select name="funcao_interna" id="funcao_interna" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="cargo_funcao_alternativo" class="form-label">Cargo/função</label>
                            <input type="text" class="form-control" name="cargo_funcao_alternativo"
                                   id="cargo_funcao_alternativo" aria-describedby="cargo_funcao_alternativo_help"
                                   placeholder="Digite o nome do cargo/função não cadastrado">
                            <div id="cargo_funcao_alternativo_help" class="form-text">Utilize o campo acima caso a
                                requisição se tratar de um novo Cargo/Função não cadastrado.
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row">
                            <div class="col-3 mb-3">
                                <label for="numero_vagas" class="form-label">Quantidade de vagas</label>
                                <input type="text" class="form-control number" name="numero_vagas" id="numero_vagas"
                                       x-data x-mask="99999999999" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="justificativa_contratacao" class="form-label">Justificativa da
                                    contratação</label>
                                <?= form_dropdown('justificativa_contratacao', JustificativaContratacaoEnum::dropdown(), '', 'id="justificativa_contratacao" class="form-select" required') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="colaborador_substituto" class="form-label">Colaborador(a) a ser
                                substituído(a)</label>
                            <textarea name="colaborador_substituto" id="colaborador_substituto" class="form-control"
                                      rows="1" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="aprovado_por" class="form-label">Responsável pela aprovação</label>
                            <select name="aprovado_por" id="aprovado_por" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row align-items-start">
                            <div class="col-3 mb-3">
                                <label for="data_aprovacao" class="form-label">Data de aprovação</label>
                                <input type="text" class="form-control text-center flatpickr" name="data_aprovacao"
                                       id="data_aprovacao">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto mb-3 pt-4">
                                <button type="button" class="btn btn-success" disabled id="btnAprovarContratacao"
                                        onclick="aprovarContratacao()">Aprovar contratação
                                </button>
                            </div>
                            <div class="col-auto mb-3 pt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="possui_indicacao"
                                           id="possui_indicacao">
                                    <label class="form-check-label" for="possui_indicacao">
                                        A vaga possui indicação
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row-cols mb-3">
                            <p class="text-danger"><strong>Indicações para preenchimento de vagas devem ser realizadas
                                    com bastante critério e consciência; preferencialmente quando os indicados são
                                    conhecidos e apresentam real potencial para desempenhar a função exigida pela
                                    vaga.<br> No campo "Responsável pela indicação" preencha os seguintes dados: nome da
                                    pessoa responsável pela indicação, Empresa, Cargo, Telefone de contato.</strong>
                            </p>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="colaboradores_indicados" class="form-label">Colaboradores indicados</label>
                            <textarea name="colaboradores_indicados" id="colaboradores_indicados" class="form-control"
                                      rows="2" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="indicador_responsavel" class="form-label">Responsável pela indicação</label>
                            <textarea name="indicador_responsavel" id="indicador_responsavel" class="form-control"
                                      rows="2" maxlength="255" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </fieldset>
                    <fieldset id="dados_cuidadores">
                        <legend>Candidatos departamento Cuidadores - dados complementares</legend>
                        <div class="row-cols mb-3">
                            <label for="nome_mae" class="form-label">Nome da mãe</label>
                            <input type="text" class="form-control" name="nome_mae" id="nome_mae" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row-cols mb-3">
                            <label for="nome_pai" class="form-label">Nome do pai</label>
                            <input type="text" class="form-control" name="nome_pai" id="nome_pai" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="row">
                            <div class="col-3 mb-3">
                                <label for="data_nascimento" class="form-label">Data de nascimento</label>
                                <input type="text" class="form-control text-center flatpickr" name="data_nascimento"
                                       id="data_nascimento">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="rg" class="form-label">RG</label>
                                <input type="text" class="form-control" name="rg" id="rg" x-data x-mask="99.999.999-9"
                                       required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="rg_data_emissao" class="form-label">Data de emissão do RG</label>
                                <input type="text" class="form-control text-center flatpickr" name="rg_data_emissao"
                                       id="rg_data_emissao" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="rg_orgao_emissor" class="form-label">Órgão emissor do RG</label>
                                <input type="text" class="form-control" name="rg_orgao_emissor" id="rg_orgao_emissor"
                                       required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" name="cpf" id="cpf" x-data
                                       x-mask="999.999.999-99" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="pis" class="form-label">PIS</label>
                                <input type="text" class="form-control" name="pis" id="pis" x-data
                                       x-mask="99.999.999.999" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="row-col">
                                <label for="departamento_informacoes" class="form-label">Para situações com dois ou mais
                                    colaboradores, cadastre os dados de um colaborador nos campos acima e utilize o
                                    campo abaixo para cadastrar os dados dos demais colaboradores.</label>
                                <textarea name="departamento_informacoes" id="departamento_informacoes"
                                          class="form-control" rows="8"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset class="mt-4">
                        <legend>Valor dos benefícios (opcional)</legend>
                        <div class="row row-cols-2">
                            <div class="col">
                                <label for="vale_transporte" class="form-label">Vale transporte</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="vale_transporte" name="vale_transporte" value="1"
                                                   x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_vale_transporte" id="valor_vale_transporte" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept"
                                           x-mask:dynamic="$money($input, ',', '.', 2)">
                                </div>
                            </div>
                            <div class="col">
                                <label for="assistencia_medica" class="form-label">Assistência médica</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="assistencia_medica" name="assistencia_medica" value="1"
                                                   x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_assistencia_medica" id="valor_assistencia_medica" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                            <div class="col">
                                <label for="vale_alimentacao" class="form-label">Vale alimentação</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="vale_alimentacao" name="vale_alimentacao" value="1"
                                                   x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_vale_alimentacao" id="valor_vale_alimentacao" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                            <div class="col">
                                <label for="plano_odontologico" class="form-label">Plano odontológico</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="plano_odontologico" name="plano_odontologico" value="1"
                                                   x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_plano_odontologico" id="valor_plano_odontologico" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                            <div class="col">
                                <label for="vale_refeicao" class="form-label">Vale refeição</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="vale_refeicao" name="vale_refeicao" value="1" x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_vale_refeicao" id="valor_vale_refeicao" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                            <div class="col">
                                <label for="participacao_resultados" class="form-label">Ajuda de custo</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="participacao_resultados" name="participacao_resultados"
                                                   value="1" x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_participacao_resultados" id="valor_participacao_resultados"
                                           type="text" class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                            <div class="col">
                                <label for="cesta_basica" class="form-label">Cesta básica</label>
                                <div class="input-group mb-3" x-data="{accept: false}">
                                    <div class="input-group-text">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input beneficio" type="checkbox" role="switch"
                                                   id="cesta_basica" name="cesta_basica" value="1" x-model="accept">
                                        </div>
                                    </div>
                                    <span class="input-group-text">R$</span>
                                    <input name="valor_cesta_basica" id="valor_cesta_basica" type="text"
                                           class="form-control valor_beneficio" x-bind:disabled="!accept">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <hr>
                    <div class="col mb-3">
                        <label for="local_trabalho" class="form-label">Local de trabalho</label>
                        <input type="text" class="form-control" name="local_trabalho" id="local_trabalho" required>
                        <div class="form-text">Ex.: DE-Suzano / 009/2014 ou EMTU - 015/2011</div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="municipio" class="form-label">Município</label>
                        <input type="text" class="form-control" name="municipio" id="municipio" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="horario_trabalho" class="form-label">Horário de trabalho (dias da semana e
                            horários)</label>
                        <textarea cols="2" class="form-control" name="horario_trabalho"
                                  id="horario_trabalho" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row align-items-end">
                        <div class="col-3 mb-3">
                            <label for="previsao_inicio" class="form-label">Previsão de início</label>
                            <input type="text" class="form-control text-center flatpickr" name="previsao_inicio"
                                   id="previsao_inicio" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="remuneracao_mensal" class="form-label">Remuneração mensal</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input name="remuneracao_mensal" id="remuneracao_mensal" type="text"
                                       class="form-control" required>
                            </div>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Exames necessários:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="exame_clinico" name="exame_clinico"
                                       value="1">
                                <label class="form-check-label" for="exame_clinico">Clínico</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="audiometria" name="audiometria"
                                       value="1">
                                <label class="form-check-label" for="audiometria">Audiometria</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="laudo_cotas" name="laudo_cotas"
                                       value="1">
                                <label class="form-check-label" for="laudo_cotas">Laudo de cotas</label>
                            </div>
                        </div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="exame_outros" class="form-label">Outros exames</label>
                        <input type="text" class="form-control" name="exame_outros" id="exame_outros">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="perfil_geral" class="form-label">Perfil geral</label>
                        <textarea cols="2" class="form-control" name="perfil_geral" id="perfil_geral"
                                  required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="competencias_tecnicas" class="form-label">Competências técnicas necessárias</label>
                        <textarea cols="2" class="form-control" name="competencias_tecnicas"
                                  id="competencias_tecnicas" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="competencias_comportamentais" class="form-label">Competências comportamentais
                            necessárias</label>
                        <textarea cols="2" class="form-control" name="competencias_comportamentais"
                                  id="competencias_comportamentais" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="atividades_associadas" class="form-label">Atividades e Responsabilidades associadas
                            ao cargo-função</label>
                        <textarea cols="2" class="form-control" name="atividades_associadas"
                                  id="atividades_associadas" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea cols="2" class="form-control" name="observacoes" id="observacoes"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <label for="observacoes_selecionador" class="form-label">Para uso exclusivo do(a)
                            selecionador(a)</label>
                        <textarea cols="2" class="form-control" name="observacoes_selecionador"
                                  id="observacoes_selecionador" <?= session('nivel') == NivelAcessoEnum::SELECIONADOR->value ? '' : 'disabled'; ?>></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveRequisicaoDePessoal"
                        onclick="saveRequisicaoDePessoal()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_status" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Observações sobre o processo seletivo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_status" class="row">
                    <div class="col-auto mb-3">
                        <label for="status_id" class="form-label">Número da requisição</label>
                        <input type="text" class="form-control" name="id" id="status_id" disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="status_observacoes_gerais" class="form-label">Observações gerais</label>
                        <textarea type="text" class="form-control" name="observacoes_gerais"
                                  id="status_observacoes_gerais" rows="6"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveStatus" onclick="saveStatus()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_aprovados" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Candidatos aprovados</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="table_aprovados" class="table align-middle table-striped table-sm w-100">
                        <thead>
                        <tr>
                            <th scope="col" colspan="7" class="text-center">
                                <h4><strong>Datas do Processo Seletivo</strong></h4>
                            </th>
                        </tr>
                        <tr class="table-active">
                            <th scope="col">Candidatos</th>
                            <th scope="col">Abertura da vaga</th>
                            <th scope="col">Aprovação aumento de quadro</th>
                            <th scope="col">Entrevista seleção</th>
                            <th scope="col">Entrevista requisitante</th>
                            <th scope="col">Fechamento</th>
                            <th scope="col">Admissão</th>
                        </tr>
                        <tr id="qtde_dias">
                            <th scope="col" colspan="2">Qtde. dias</th>
                            <th scope="col" class="text-center"></th>
                            <th scope="col" class="text-center"></th>
                            <th scope="col" class="text-center"></th>
                            <th scope="col" class="text-center"></th>
                            <th scope="col" class="text-center"></th>
                        </tr>
                        </thead>
                        <tbody class="table-group-divider align-top"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_requisicao_de_pessoal = '';
    const tipo_empresa = <?= session('tipo') == TipoEnum::EMPRESA->value ? 'true' : 'false'; ?>;
    const nivel = <?= session('nivel') == NivelAcessoEnum::SELECIONADOR->value ? 'true' : 'false'; ?>;

    const modalRequisicaoDePessoal = new bootstrap.Modal('#modal_requisicao_de_pessoal');
    const modalStatus = new bootstrap.Modal('#modal_status');
    const modalAprovados = new bootstrap.Modal('#modal_aprovados');

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        // enableTime: true,
        altInput: true,
        static: true,
        // wrap: true,
    });

    // Inputmask('#99.999.999-ZZ', {
    //     'reverse': true,
    //     'translation': {
    //         '#': {
    //             'pattern': /[0-9]/, 'optional': true
    //         },
    //         'Z': {
    //             'pattern': /[0-9A-Za-z]/, 'optional': true
    //         }
    //     }
    // }).mask(document.getElementsByClassName('rg'));
    // Inputmask('999.999.999-99').mask(document.getElementsByClassName('cpf'));
    // Inputmask('99.999.999.999').mask(document.getElementsByClassName('pis'));
    // Inputmask('99999999999').mask(document.getElementsByClassName('numero'));
    // Inputmask('##.###.##9,99', {reverse: true}).mask(document.getElementsByClassName('valor, valor_beneficio'));
    // Inputmask('currency', {digits: 2, max: 9999999999}).mask(document.getElementsByClassName('valor_beneficio'));
    // Inputmask('99.999,99', {}).mask(document.getElementsByClassName('valor_beneficio'));
    // Inputmask('##.###.##9,99', {
    //     // radixPoint:",",
    //     // groupSeparator: ".",
    //     autoGroup: true,
    //     digits: 2,
    //     digitsOptional: false,
    //     placeholder: '0',
    //     // rightAlign: false,
    // }).mask(document.getElementsByClassName('valor_beneficio'));
    // Inputmask('##.##9,99').mask(document.getElementsByClassName('valor_beneficio'));

    const filtro = new SearchFilter('#btnFiltro', () => tableRequisicoesDePessoal.draw());

    const tableRequisicoesDePessoal = new DataTable('#table_requisicoes_de_pessoal', {
        dom: "<'row'<'col-sm-4'l><'#dt_filtro.col-sm-4'><'col-sm-4'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        processing: true,
        serverSide: true,
        iDisplayLength: 100,
        lengthMenu: [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
        order: [[0, 'desc']],
        ajax: {
            url: '<?= url_to('requisicoes_de_pessoal.list') ?>',
            type: 'POST',
            data: d => {
                d.filtro = filtro.serializeData();
                return d;
            },
            dataSrc: function (json) {
                filtro.fillForm(json.dropdowns);
                return json.data;
            }
        },
        columnDefs: [
            {
                name: 'id',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                width: '5%',
                className: 'text-end pe-4',
                targets: 0
            },
            {
                visible: false,
                targets: tipo_empresa ? [4, 6, 7, 9, 11, 12, 13, 14, 15] : [4, 5, 6, 7, 11, 12, 13]
            },
            {
                createdCell: function (td, cellData, rowData, row, col) {
                    if ((rowData[5] === 'Aguardando aprovação' || rowData[5] === 'Pendências na RP') && rowData[17] === 'A' && rowData[18] === null) {
                        $(td).css({'background-color': '#f00', 'color': '#fff'});
                    }
                },
                searchable: false,
                targets: 5
            },
            {
                visible: (nivel !== true),
                targets: [14, 15]
            },
            {
                createdCell: function (td, cellData, rowData, row, col) {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                },
                targets: 7
            },
            {
                width: '20%',
                targets: [6, 12]
            },
            {
                width: '30%',
                targets: [6, 10]
            },
            {
                className: 'text-center',
                targets: [1, 2, 3, 5, 12]
            },
            {
                className: 'text-end',
                targets: [8, 11, 14, 15]
            },
            {
                searchable: true,
                targets: [4, 6, 11, 12, 13, 14, 15, 16]
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ],
        preDrawCallback: () => {
            $('#form_filtro button').prop('disabled', true);
        },
        drawCallback: () => {
            $('#form_filtro  button').prop('disabled', false);
        }
    });

    const tableAprovados = new DataTable('#table_aprovados', {
        processing: true,
        serverSide: true,
        ordering: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('requisicoes_de_pessoal.list_aprovados') ?>',
            type: 'POST',
            data: d => {
                d.id = id_requisicao_de_pessoal;
                return d;
            },
            dataSrc: function (json) {
                $.each(json.total_dias, function (index, value) {
                    $(tableAprovados.columns(index + 2).header(2)).html(value);
                });
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                className: 'text-center',
                targets: [1, 2, 3, 4, 5, 6]
            }
        ]
    });

    window.addRequisicaoDePessoal = () => {
        $.ajax({
            url: '<?= url_to('requisicoes_de_pessoal.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_requisicao_de_pessoal')[0].reset();
                clearErrors('#form_requisicao_de_pessoal');
            },
            success: json => {
                $('#id').val(json.id);
                $('#data_abertura').val(json.data_abertura);
                $('#departamento_informacoes').val(json.departamento_informacoes);

                $('#requisicao_confidencial').html($(json.requisicoes_confidenciais).html());
                $('#tipo_vaga').html($(json.tipos_vaga).html());
                $('#status').html($(json.grupo_status).html());
                $('#estagio').html($(json.estagios).html());
                $('#id_departamento').html($(json.departamentos).html());
                $('#cargo_interno').html($(json.cargos).html());
                $('#regime_contratacao').html($(json.regimes_contratacao).html());
                $('#justificativa_contratacao').html($(json.justificativas_contratacao).html());
                $('#aprovado_por').html($(json.aprovadores).html());
                $('#id_area, #id_setor, #funcao_interna, #requisitante_interno, #requisitante_externo, #aprovado_por').html($(json.dropdown_vazia).html());
                $('#modal_requisicao_de_pessoal .modal-title').text('Nova requisição de pessoal');
                modalRequisicaoDePessoal.show();
            }
        });
    };

    window.editRequisicaoDePessoal = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_requisicao_de_pessoal')[0].reset();
                clearErrors('#form_requisicao_de_pessoal');
                $('#form_requisicao_de_pessoal.form-group').removeClass('has-error');
                $('#form_requisicao_de_pessoal .help-block').empty();
            },
            success: json => {
                fillForm('#form_requisicao_de_pessoal', json);
                id_requisicao_de_pessoal = json.id;
                $('#modal_requisicao_de_pessoal .modal-title').text('Editar requisição de pessoal');
                modalRequisicaoDePessoal.show();
            }
        });
    };

    window.editStatus = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_status')[0].reset();
                clearErrors('#form_status');
            },
            success: json => {
                fillForm('#form_status', json);
                id_requisicao_de_pessoal = json.id;
                modalStatus.show();
            }
        });
    };

    window.mostrarAprovados = (id) => {
        id_requisicao_de_pessoal = id;
        tableAprovados.ajax.reload(json => {
            if (json.alert) {
                toastDanger(json.alert);
            } else {
                modalAprovados.show();
            }
        });
    };

    window.aprovarContratacao = () => {
        $('[name="status"]').val('A');
        $('[name="data_aprovacao"]').val(moment().format('DD/MM/YYYY'));
        bootbox.confirm({
            message: 'Deseja aprovar a requisição?',
            buttons: {
                confirm: {
                    label: 'Sim',
                    className: 'btn-success'
                },
                cancel: {
                    label: 'Não',
                    className: 'btn-secondary'
                }
            },
            callback: () => saveRequisicaoDePessoal()
        });
    }

    window.informarPendenciaRequisicao = () => {
        $.ajax({
            url: ('<?= url_to('requisicoes_de_pessoal.informar_pendencia', 0) ?>').replace('0', id_requisicao_de_pessoal),
            type: 'POST',
            dataType: 'json',
            data: {
                requisitante_interno: $('#form [name="requisitante_interno"]').val(),
                descricao_pendencias: $('#form [name="descricao_pendencias"]').val()
            },
            beforeSend: () => {
                $('#informar_pendencia').text('Informando pendência ao requisitante...');
            },
            success: json => {
                toastSuccess(json?.message);
            },
            error: json => {
                toastDanger(json?.error);
            },
            complete: () => {
                $('#informar_pendencia').text('Informar requisitante sobre pendência');
            }
        });
    }

    window.saveRequisicaoDePessoal = () => {
        if (!formValidate('#form_requisicao_de_pessoal')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('requisicoes_de_pessoal.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('requisicoes_de_pessoal.update', 0) ?>').replace('0', id_requisicao_de_pessoal);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_requisicao_de_pessoal').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_requisicao_de_pessoal');
                $('#btnSaveRequisicaoDePessoal').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalRequisicaoDePessoal.hide();
                tableRequisicoesDePessoal.draw();
            },
            error: event => {
                showErrors('#form_requisicao_de_pessoal', event);
            },
            complete: () => {
                $('#btnSaveRequisicaoDePessoal').text('Salvar');
            }
        });
    };

    window.saveStatus = () => {
        $.ajax({
            url: ('<?= url_to('requisicoes_de_pessoal.save_status', 0) ?>').replace('0', id_requisicao_de_pessoal),
            type: 'POST',
            data: $('#form_status').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_status');
                $('#btnSaveStatus').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalStatus.hide();
                }
            },
            error: event => {
                showErrors('#form_status', event);
            },
            complete: () => {
                $('#btnSaveStatus').text('Salvar');
            }
        });
    };

    window.deleteRequisicaoDePessoal = (url, label) => {
        confirmDeletion('Deseja remover a requisição de pessoal "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableRequisicoesDePessoal.draw();
                }
            });
        })
    };

    window.publicarVagaConfidencial = (url, id) => {
        bootbox.dialog({
            closeButton: false,
            centerVertical: true,
            backdrop: true,
            size: 'small',
            title: 'Vaga #' + id,
            message: 'Esta vaga é confidencial.<br>Deseja publicá-la mesmo assim?',
            buttons: {
                cancel: {
                    label: 'Não', className: 'btn-secondary'
                }, confirm: {
                    label: 'Sim', className: 'btn-success', callback: () => publicarVaga(url)
                }
            }
        });
    }

    window.publicarVaga = url => {
        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            success: json => {
                toastSuccess(json?.message);
            },
            error: event => {
                toastDanger(event);
            },
        });
    };

    window.relatorioConsolidado = () => {
        let q = [];
        q.push("status=" + $('#status').val());
        q.push("data_inicio=" + $('#data_inicio').val());
        q.push("data_termino=" + $('#data_termino').val());
        window.open('<?= url_to('requisicoes_de_pessoal.relatorio_consolidado') ?>/q?' + q.join('&'), '_blank');
    }

</script>
<?= $this->endSection() ?>
