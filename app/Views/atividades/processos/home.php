<?php

/**
 * @var int $totalFilters
 * @var bool $isMobile
 * @var array $prioridades
 */

use App\Cells\FileinputCell;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Processos de Atividades']) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Processos de Atividades</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row justify-content-between">
            <div class="col">
                <button class="btn btn-sm btn-primary" onclick="addProcesso()"
                        title="Adicionar requisição de pessoal">
                    <i class="fa fa-plus"></i><span class="d-none d-sm-inline"> Processo</span>
                </button>
                <a class="btn btn-sm btn-default"
                   href="<?= url_to('requisicoes_de_pessoal.relatorio_consolidado') ?>"
                   title="Relatório consolidado">
                    <i class="fa fa-print"></i><span class="d-none d-sm-inline"> Relatório</span>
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
            <form action="<?= url_to('processos_de_atividades.filters') ?>" id="form_filtro">
                <div class="card card-body">
                    <div class="row">
                        <div class="col mb-3">
                            <label for="filtro_departamento" class="form-label">Departamento</label>
                            <select id="filtro_departamento" name="departamento" class="form-select" form="form_filtro">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_area" class="form-label">Área</label>
                            <select id="filtro_area" name="area" class="form-select" form="form_filtro">
                                <option value="">Todas</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_setor" class="form-label">Setor</label>
                            <select id="filtro_setor" name="setor" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 mb-3">
                            <label for="filtro_colaborador" class="form-label">Colaborador</label>
                            <select id="filtro_colaborador" name="colaborador" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col-4 mb-3">
                            <label for="filtro_cliente_solicitante" class="form-label">Cliente/solicitante</label>
                            <select id="filtro_cliente_solicitante" name="cliente_solicitante" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col-2 mb-3">
                            <label for="filtro_prioridade" class="form-label">Prioridades</label>
                            <select id="filtro_prioridade" name="prioridade" class="form-select">
                                <option value="">Todas</option>
                            </select>
                        </div>
                        <div class="col-2 mb-3">
                            <label for="filtro_status" class="form-label">Status</label>
                            <select id="filtro_status" name="status" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <button type="reset" class="btn btn-sm btn-secondary" id="btnLimparFiltros">
                                <i class="fa fa-eraser"></i> Limpar filtros
                            </button>
                            <button type="submit" class="btn btn-sm btn-default float-end" id="btnFiltrarResultados">
                                <i class="fa fa-filter"></i> Filtrar resultados
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="alert alert-info my-3">
            <p>* ID - Identificador | * ST - Status: [ NF - Não-finalizado; DL - Próximo à data limite; L - Limite
                expirado; F - Finalizado ] | * TP - Tipo: [ G - Gestão; O - Operação ] | * PR - Prioridade: [ AL - Alta;
                MD - Média; BX - Baixa
                ] </p>
        </div>
        <div class="table-responsive">
            <table id="table_processos" class="table table-striped table-bordered table-sm align-middle w-100">
                <thead>
                <tr>
                    <th scope="col" class="text-end"><abbr title="Identificador">ID</abbr> <span
                                class="text-primary">*</span></th>
                    <th scope="col" class="text-end">Processo</th>
                    <th scope="col" class="text-center">Cliente/solicitante</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Próximos passos</th>
                    <th scope="col" class="text-center">Pendências</th>
                    <th scope="col" nowrap=""><abbr title="Prioridade">PR</abbr> <span class="text-primary">*</span>
                    </th>
                    <th scope="col" nowrap=""><abbr title="Status">ST</abbr> <span class="text-primary">*</span></th>
                    <th scope="col">Responsável execução</th>
                    <th scope="col">Data de cadastro</th>
                    <th scope="col">Data limite</th>
                    <th scope="col">Data de fechamento</th>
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
<div class="modal fade" id="modal_processo" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Nova atividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_processo" class="row">
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="atividade" class="form-label">Atividade</label>
                        <textarea class="form-control" name="atividade" id="atividade" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="objetivos" class="form-label">Objetivos</label>
                        <textarea class="form-control" name="objetivos" id="objetivos"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_limite" class="form-label">Data limite</label>
                        <input type="text" class="form-control" name="data_limite" id="data_limite">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="envolvidos" class="form-label">Envolvidos</label>
                        <textarea class="form-control" name="envolvidos" id="envolvidos"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control" name="observacoes" id="observacoes"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_1" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            1</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_1', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_2" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            2</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_2', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_3" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            3</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_3', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveCargo" onclick="saveAtividade()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    const filtro = new SearchFilter('#btnFiltro', () => tableProcessos.draw());

    const tableProcessos = new DataTable('#table_processos', {
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, 500, 1000, -1], [5, 10, 25, 50, 100, 500, 1000, 'Todos']],
        searching: false,
        bLengthChange: false,
        order: [[1, 'desc']],
        ajax: {
            url: '<?= url_to('processos_de_atividades.list') ?>',
            timeout: 90000,
            data: function (d) {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: function (json) {
                filtro.fillForm(json.dropdown);
                return json.data;
            }
        },
        createdRow: function (row, data) {
            if (data[14] === '<?= session('id') ?>') {
                if (data[15] === '1') {
                    $('td:eq(0)', row).css({'background-color': '#151570', 'color': '#fff'});
                    $('td:lt(8)', row).on('click touchend', function () {
                        if ($('td:eq(0)', row).hasClass('active')) {
                            $('td:eq(0)', row).removeClass('active');
                            $('tr[data-mae="' + data[0] + '"]').slideUp();
                        } else {
                            $('td:eq(0)', row).addClass('active');
                            $('tr[data-mae="' + data[0] + '"]').slideDown();
                        }
                    }).css('cursor', 'pointer');
                }
            } else {
                $(row).attr('data-mae', data[13]).hide();
            }
            if (data[13] !== null) {
                $(row).addClass('info');
            }
        },
        columnDefs: [
            {
                width: '100%',
                targets: 1
            },
            {
                visible: <?= $isMobile ? 'false' : 'true'; ?>,
                targets: [0, 6, 8, 9, 10, 11]
            },
            {
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css({'font-weight': 'bold', 'cursor': 'pointer'});
                    switch (rowData[col]) {
                        case '0':
                            $(td).addClass('atv-success').html('BX');
                            break;
                        case '1':
                            $(td).addClass('atv-warning').html('MD');
                            break;
                        case '2':
                            $(td).addClass('atv-danger').html('AL');
                    }
                },
                targets: 6
            },
            {
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css({'font-weight': 'bold', 'cursor': 'pointer'});
                    switch (rowData[col]) {
                        case '0':
                            $(td).html('NF');
                            break;
                        case '1':
                            $(td).addClass('atv-success').html('F');
                            break;
                        case '2':
                            $(td).addClass('atv-warning').html('DL');
                            break;
                        case '3':
                            $(td).addClass('atv-danger').html('L');
                    }
                },
                targets: 7
            },
            {
                className: 'text-center',
                targets: [0, 6, 7, 9, 10, 11]
            },
            {
                className: 'text-center text-nowrap',
                orderable: false,
                searchable: false,
                targets: 12
            }
        ]
    });

</script>
<?= $this->endSection() ?>
