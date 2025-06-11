<?php

use App\Enums\GeneroEnum;

/**
 * @var array $totalFilters
 * @var int $idade_minima
 * @var int $idade_maxima
 * @var int $qtde_anos
 * @var int $periodo_analise
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Banco de Candidatos']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciamento de candidatos</span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <div class="row justify-content-between">
                <div class="col">
                    <a href="<?= url_to('banco_de_candidatos.new') ?>" class="btn btn-sm btn-default">
                        <i class="fa fa-plus"></i> Candidato
                    </a>
                    <button class="btn btn-sm btn-warning" onclick="abrirNotificacaoAtualizacaoDados()">
                        E-mail atualização de dados/consentimento
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal_exclusao">
                        Limpeza banco
                    </button>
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
                <form id="form_filtro" action="<?= url_to('banco_de_candidatos.filters') ?>">
                    <div class="card card-body">
                        <div class="row row-cols-4">
                            <div class="col-auto mb-3">
                                <label for="filtro_uf" class="form-label">Estado</label>
                                <select id="filtro_uf" name="uf" class="form-select" form="form_filtro">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_cidade" class="form-label">Cidade</label>
                                <select id="filtro_cidade" name="cidade" class="form-select" form="form_filtro">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_bairro" class="form-label">Bairro</label>
                                <select id="filtro_bairro" name="bairro" class="form-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_deficiencia" class="form-label">Deficiência</label>
                                <select id="filtro_deficiencia" name="deficiencia" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                        </div>
                        <div class="row row-cols-4">
                            <div class="col mb-3">
                                <label for="filtro_escolaridade" class="form-label">Escolaridade</label>
                                <select id="filtro_escolaridade" name="escolaridade" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_sexo" class="form-label">Sexo</label>
                                <select id="filtro_sexo" name="sexo" class="form-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_idade_minima" class="form-label">Idade mínima</label>
                                <input type="text" id="filtro_idade_minima" name="idade_minima" class="form-control"
                                       value="<?= esc($idade_minima) ?>">
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_idade_maxima" class="form-label">Idade máxima</label>
                                <input type="text" id="filtro_idade_maxima" name="idade_maxima" class="form-control"
                                       value="<?= esc($idade_maxima) ?>">
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_qtde_anos" class="form-label">Qtde. anos</label>
                                <input type="text" id="filtro_qtde_anos" name="qtde_anos" class="form-control"
                                       value="<?= esc($qtde_anos) ?>">
                            </div>
                            <div class="col-auto mb-3">
                                <label for="filtro_periodo_analise" class="form-label">Período de análise (anos)</label>
                                <input type="text" id="filtro_periodo_analise" name="periodo_analise"
                                       class="form-control" value="<?= esc($periodo_analise) ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col align-content-end mb-3">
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
            <table id="table_candidatos" class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">Data de inscrição</th>
                    <th scope="col">Candidato(a)</th>
                    <th scope="col">Consentimento</th>
                    <th scope="col">Deficiência</th>
                    <th scope="col">Escolaridade</th>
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
<div class="modal fade" id="modal_email_atualizacao_dados" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">E-mail para atualização de dados</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_email_atualizacao_dados" class="row">
                    <div class="col-12 mb-3">
                        <label for="email_atualizacao_dados" class="form-label">Mensagem</label>
                        <textarea id="email_atualizacao_dados" class="form-control" rows="18" required>Prezado(a) candidato

        Você se inscreveu como candidato a uma vaga de emprego em nosso site (www.ame-sp.org.br). Visto que já se passaram mais de dois anos desde sua inscrição solicitamos que você atualize seus dados cadastrais em nosso site bem como renove o termo de consentimento de uso de seus dados para que continuemos a buscar oportunidades de emprego para você.

        A Lei Geral de Proteção de Dados (LGPD) solicita que os titulares (donos) de dados pessoais renovem periodicamente o seu consentimento para que as empresas possam continuar a usar seus dados pessoais (Nome, endereço, RG, CPF...) para determinados fins.

        Neste sentido solicitamos que acessem nosso site (www.rhsuite.com.br/ame/ame) e renovem o seu consentimento bem como atualizem seus dados cadastrais.

        A não renovação do termo de seu consentimento de uso de dados implicará na exclusão de seu cadastro de nosso banco de candidatos.

        Atenciosamente

        Recursos Humanos
        AME</textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="btn_atualizacao_dados"
                        onclick="notificarAtualizacaoDados()">
                    Enviar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_historico_de_processos" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Histórico de processos</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="table_historico_de_processos" class="table align-middle table-striped table-sm mt-3 w-100">
                    <thead>
                    <tr>
                        <th rowspan="2">RP</th>
                        <th rowspan="2">Cargo</th>
                        <th rowspan="2">Função</th>
                        <th colspan="2" class="text-center">Seleção</th>
                        <th colspan="2" class="text-center">Requisitante</th>
                        <th class="text-center">Antecedentes criminais</th>
                        <th class="text-center">Restrições financeiras</th>
                        <th rowspan="2">Observações</th>
                    </tr>
                    <tr>
                        <th scope="col" class="text-center">Data</th>
                        <th scope="col" class="text-center">Resultado</th>
                        <th scope="col" class="text-center">Data</th>
                        <th scope="col" class="text-center">Resultado</th>
                        <th scope="col" class="text-center">Resultado</th>
                        <th scope="col" class="text-center">Resultado</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider align-top"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method = '';
    // let save_method; //for save method string
    let table, tabe_historico;

    //const texto_notificacao = <?php //= json_encode([$mensagem_notificacao]) ?>//;
    // const modalCandidato = new bootstrap.Modal('#modal_candidato');
    const modalHistoricoDeProcessos = new bootstrap.Modal('#modal_historico_de_processos');
    const modalEmailAtualizacaoDados = new bootstrap.Modal('#modal_email_atualizacao_dados');

    const filtro = new SearchFilter('#btnFiltro', () => tableCandidatos.draw());

    const tableCandidatos = new DataTable('#table_candidatos', {
        iDisplayLength: 500,
        lengthMenu: [[5, 10, 25, 50, 100, 500, 1000, -1], [5, 10, 25, 50, 100, 500, 1000, 'Todos']],
        ajax: {
            url: '<?= url_to('banco_de_candidatos.list') ?>',
            data: d => {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: json => {
                filtro.fillForm(json.multiselect);
                return json.data;
            }
        },
        columnDefs: [
            {
                className: 'text-center',
                targets: 0
            },
            {
                width: '50%',
                targets: 1
            },
            {
                width: '25%',
                targets: [3, 4]
            },
            {
                className: 'text-nowrap',
                orderable: false,
                searchable: false,
                targets: -1
            }
        ]
    });

    const tableHistoricoDeProcessos = new DataTable('#table_historico_de_processos', {
        info: false,
        lengthChange: false,
        searching: false,
        paging: false,
        order: [['1', 'asc']],
        ajax: {
            url: '<?= url_to('banco_de_candidatos.list_historico', 0) ?>'
        },
        columnDefs: [
            {
                width: '18%',
                targets: [1, 2, 7, 8, 9]
            },
            {
                className: 'text-center',
                targets: [0, 3, 4, 5, 6, 7, 8]
            }
        ]
    });

    window.deleteCandidato = (url, label, gender) => {
        let usuario = 'o(a) candidato(a)';
        if (gender === '<?= GeneroEnum::MASCULINO->value ?>') {
            usuario = 'o candidato';
        } else if (gender === '<?= GeneroEnum::FEMININO->value ?>') {
            usuario = 'a candidata';
        }
        confirmDeletion('Deseja remover ' + usuario + ' "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableCandidatos.draw();
                }
            });
        })
    };

    window.visualizarHistoricoDeProcessos = id => {
        const new_url = ('<?= url_to('banco_de_candidatos.list_historico', 0) ?>').replace('0', id);
        tableHistoricoDeProcessos.ajax.url(new_url).load();
        modalHistoricoDeProcessos.show(null);
    };

    window.abrirNotificacaoAtualizacaoDados = () => {
        $('#form_email_atualizacao_dados')[0].reset();
        modalEmailAtualizacaoDados.show(null);
    };

    window.notificarAtualizacaoDados = () => {
        $.ajax({
            'url': '<?= url_to('banco_de_candidatos.notificar_atualizacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mensagem': $('#email_atualizacao_dados').val(),
                'qtde_anos': $('#qtde_anos').val()
            },
            'beforeSend': function () {
                $('#btn_atualizacao_dados').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro)
                } else {
                    $('#btn_atualizacao_dados').prop('disabled', false);
                    $('#modal_email_atualizacao_dados').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao notificar candidatos');
            },
            'complete': function () {
                $('#btn_atualizacao_dados').prop('disabled', false);
            }
        });
    };

    window.limparBancoCandidatos = () => {
        confirmDeletion('Deseja limpar o banco de candidatos?', () => {
            $.ajax({
                url: '<?= url_to('banco_de_candidatos.truncate') ?>',
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableCandidatos.draw();
                }
            });
        })
    };
</script>
<?= $this->endSection() ?>
