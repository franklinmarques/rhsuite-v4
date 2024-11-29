<?php
/**
 * @var int $totalFilters
 */
?>
<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Logs de Acessos']) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Logs de acessos</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <div class="row justify-content-between">
                <div class="col">
                    <button id="btnFiltro" class="btn btn-sm btn-secondary" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseFiltro" aria-expanded="false"
                            aria-controls="collapseFiltro" title="Exibir filtros">
                        <i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Filtros</span>
                        <?php if ($totalFilters): ?>
                            <span class="badge rounded-pill text-bg-warning"><?= $totalFilters ?></span>
                        <?php endif; ?>
                    </button>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal_exclusao">
                        <i class="fa fa-trash"></i> Excluir todos
                    </button>
                </div>
            </div>
            <div class="collapse mt-3" id="collapseFiltro">
                <form id="form_filtro" action="<?= url_to('logs_de_acessos.filters') ?>">
                    <div class="card card-body">
                        <div class="row row-cols-3">
                            <div class="col mb-3">
                                <label for="filtro_departamento" class="form-label">Departamento</label>
                                <select id="filtro_departamento" name="departamento" class="form-select"
                                        form="form_filtro">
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
                        <div class="row row-cols-3">
                            <div class="col mb-3">
                                <label for="filtro_cargo" class="form-label">Cargo</label>
                                <select id="filtro_cargo" name="cargo" class="form-select" form="form_filtro">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_funcao" class="form-label">Função</label>
                                <select id="filtro_funcao" name="funcao" class="form-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>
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
            <table id="table_logs_de_acessos"
                   class="table align-middle table-striped table-sm mt-2 w-100">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col" nowrap>Nome do perfil</th>
                    <th scope="col" nowrap>Data e hora de acesso</th>
                    <th scope="col" nowrap>Data e hora de saída</th>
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
<div class="modal fade" id="modal_log_de_acesso" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Detalhes do log de acesso</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_log_de_acesso" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input id="nome" name="nome" type="text" class="form-control" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btnAtualizarLogDeAcesso"
                        onclick="atualizarLogDeAcesso()">
                    <i class="fa fa-refresh"></i> Atualizar detalhes
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal_exclusao" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-normal text-center w-100 fw-medium">Exclusão de registros</h5>
            </div>
            <div class="modal-body">
                <form action="#" id="form_exclusao">
                    <div class="row row-cols-1">
                        <div class="col mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="quantidade" id="quantidade_todos"
                                       value="1" required checked>
                                <label class="form-check-label" for="quantidade_todos">
                                    Todos
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="quantidade" id="quantidade_datas"
                                       value="0" required>
                                <label class="form-check-label" for="quantidade_datas">
                                    Entre as datas
                                </label>
                            </div>
                            <label for="datas"></label>
                            <input id="datas" name="datas" type="text" class="form-control text-center flatpickr"
                                   required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <div class="form-check">
                                <input id="filtrados" name="filtrados" class="form-check-input" type="checkbox"
                                       value="1">
                                <label for="filtrados" class="form-check-label">
                                    Apenas dados filtrados
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnDeleteAll" onclick="deleteAll()">Confirmar exclusão
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    const modalLogDeAcesso = new bootstrap.Modal('#modal_log_de_acesso');
    const modalDeleteAll = new bootstrap.Modal('#modal_exclusao');

    document.getElementById('modal_exclusao').addEventListener('show.bs.modal', () => {
        document.getElementById('form_exclusao').reset();
        $('#quantidade_todos').trigger('change');
    });

    $('#form_exclusao input[name="quantidade"]').on('change', function (el) {
        $('#datas + .flatpickr').prop('disabled', el.currentTarget.value === '1');
    });

    const fp = flatpickr('.flatpickr', {
        mode: 'range',
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
        allowInput: true,
    });

    const filtro = new SearchFilter('#btnFiltro', () => tableLogsDeAcessos.draw());

    const tableLogsDeAcessos = new DataTable('#table_logs_de_acessos', {
        info: false,
        iDisplayLength: 1000,
        lengthMenu: [[5, 10, 25, 50, 100, 500, 1000, 1500, 2000, -1], [5, 10, 25, 50, 100, 500, 1000, 1500, 2000, 'Todos']],
        order: [[1, 'desc'], [2, 'desc']],
        ajax: {
            url: '<?= url_to('logs_de_acessos.list') ?>',
            data: function (d) {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: json => {
                filtro.fillForm(json.dropdown);
                return json.data;
            }
        },
        columnDefs: [
            {
                className: 'text-end',
                targets: 0
            },
            {
                width: '100%',
                targets: 1
            },
            {
                className: 'text-center',
                targets: [2, 3]
            },
            {
                className: 'text-nowrap',
                orderable: false,
                searchable: false,
                targets: -1
            }
        ]
    });

    window.detalhesDoLogDeAcesso = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: json => {
                fillForm('#form_log_de_acesso', json);
                modalLogDeAcesso.show();
            }
        });
    };

    window.atualizarLogDeAcesso = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: json => {
                fillForm('#form_log_de_acesso', json);
            }
        });
    };

    window.deleteLogDeAcesso = (url, label) => {
        confirmDeletion('Deseja remover o item "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableLogsDeAcessos().draw();
                }
            });
        })
    };

    window.deleteAll = () => {
        if (!formValidate('#form_exclusao')) {
            console.log(1)
            return false;
        }
        $.ajax({
            url: '<?= url_to('logs_de_acessos.delete_all') ?>',
            type: 'DELETE',
            dataType: 'json',
            data: $('#form_exclusao').serialize(),
            success: () => {
                $('#form_exclusao')[0].reset();
                modalDeleteAll.hide();
                tableLogsDeAcessos().draw();
            }
        });
    };

</script>
<?= $this->endSection() ?>
