<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Cargos/Funções']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar Cargos/Funções</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addCargo()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalCargo"></i> Cargo
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_cargos_funcoes"
                   class="table align-middle table-striped table-bordered table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary">
                    <th class="text-center" colspan="3">Cargo</th>
                    <th class="text-center" colspan="3">Função</th>
                </tr>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col" nowrap>Família CBO</th>
                    <th scope="col" class="text-center">Ações</th>
                    <th scope="col">Nome</th>
                    <th scope="col" nowrap>Ocupação CBO</th>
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
<div class="modal fade" id="modal_cargo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar cargo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_cargo" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-3 mb-3">
                        <label for="familia_cbo" class="form-label">Família CBO</label>
                        <input type="text" class="form-control text-end" name="familia_cbo" id="familia_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveCargo" onclick="saveCargo()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_funcao" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar função</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_funcao" class="row">
                    <input type="hidden" name="id_cargo">
                    <div class="col-12 mb-3">
                        <label for="nome_cargo" class="form-label">Cargo</label>
                        <input type="text" class="form-control" name="nome_cargo" id="nome_cargo" disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="nome_funcao" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome_funcao" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="ocupacao_cbo" class="form-label">Ocupação CBO</label>
                        <input type="text" class="form-control text-end" name="ocupacao_cbo" id="ocupacao_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveFuncao" onclick="saveFuncao()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_cargo, id_funcao = '';

    Inputmask('999999').mask(document.getElementById('familia_cbo'));
    Inputmask('99').mask(document.getElementById('ocupacao_cbo'));

    const modalCargo = new bootstrap.Modal('#modal_cargo');
    const modalFuncao = new bootstrap.Modal('#modal_funcao');

    const tableCargosFuncoes = new DataTable('#table_cargos_funcoes', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc'], [3, 'asc']],
        ajax: {
            url: '<?= url_to('cargos_funcoes.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '50%',
                targets: [0, 3]
            },
            {
                type: 'int',
                className: 'text-end',
                targets: [1, 4]
            },
            {
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhuma registro encontrado</span>';
                    }
                    return data;
                },
                targets: 3
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: [-1, -4],
                orderable: false,
                searchable: false
            }
        ],
        rowsGroup: [2, 0, 1, 5]
    });

    window.addCargo = () => {
        save_method = 'add';
        $('#form_cargo')[0].reset();
        clearErrors('#form_cargo');
        modalCargo.show();
        $('#modal_cargo .modal-title').text('Novo cargo');
    };

    window.editCargo = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_cargo')[0].reset();
                clearErrors('#form_cargo');
            },
            success: json => {
                fillForm('#form_cargo', json);
                id_cargo = json.id;
                $('#modal_cargo .modal-title').text('Editar cargo');
                modalCargo.show();
            }
        });
    };

    window.addFuncao = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_funcao')[0].reset();
                clearErrors('#form_funcao');
            },
            success: json => {
                fillForm('#form_funcao', json);
                $('#modal_funcao .modal-title').text('Nova função');
                modalFuncao.show();
            }
        });
    };

    window.editFuncao = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_funcao')[0].reset();
                clearErrors('#form_funcao');
            },
            success: json => {
                fillForm('#form_funcao', json);
                id_funcao = json.id;
                $('#modal_funcao .modal-title').text('Editar função');
                modalFuncao.show();
            }
        });
    };

    window.saveCargo = () => {
        if (!formValidate('#form_cargo')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('cargos_funcoes.create_cargo') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('cargos_funcoes.update_cargo', 0) ?>').replace('0', id_cargo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_cargo').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveCargo').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalCargo.hide();
                tableCargosFuncoes.draw();
            },
            error: event => {
                showErrors('#form_cargo', event);
            },
            complete: () => {
                $('#btnSaveCargo').text('Salvar');
            }
        });
    };

    window.saveFuncao = () => {
        if (!formValidate('#form_funcao')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('cargos_funcoes.create_funcao') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('cargos_funcoes.update_funcao', 0) ?>').replace('0', id_funcao);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_funcao').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveFuncao').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalFuncao.hide();
                tableCargosFuncoes.draw();
            },
            error: event => {
                showErrors('#form_funcao', event);
            },
            complete: () => {
                $('#btnSaveFuncao').text('Salvar');
            }
        });
    };

    window.deleteCargo = (url, label) => {
        confirmDeletion('Deseja remover o cargo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableCargosFuncoes.draw();
                }
            });
        })
    };

    window.deleteFuncao = (url, label) => {
        confirmDeletion('Deseja remover a função "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableCargosFuncoes.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
