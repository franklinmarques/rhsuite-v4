<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar Descritivos de Cargo/Função</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-5">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addCargo()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalCargo"></i> Cargo
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_job_descriptor"
                   class="table align-middle table-striped table-bordered table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary">
                    <th class="text-center" colspan="4">Cargo/Função</th>
                    <th class="text-center" colspan="2">Candidato</th>
                </tr>
                <tr>
                    <th scope="col">Cargo</th>
                    <th scope="col">Função</th>
                    <th scope="col">CBO</th>
                    <th scope="col" class="text-center">Ações</th>
                    <th scope="col">Versão</th>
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
                        <label for="nome" class="form-label">Nome</label>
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
                        <label for="nome_funcao" class="form-label">Nome</label>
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

    const tableJobDescriptor = new DataTable('#table_job_descriptor', {
        processing: true,
        serverSide: true,
        iDisplayLength: 500,
        lengthMenu: [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
        order: [[0, 'asc'], [1, 'asc'], [2, 'asc'], [4, 'asc']],
        ajax: {
            url: '<?= url_to('job_descriptor.list') ?>',
            type: 'POST'
        },
        rowsGroup: [0, 1, 2],
        columnDefs: [
            {
                width: '50%',
                targets: [0, 1]
            },
            {
                className: 'text-center text-nowrap',
                searchable: false,
                targets: 4
            },
            {
                className: 'text-nowrap',
                targets: [2, 5],
                orderable: false,
                searchable: false
            }
        ]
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
                clearErrors('#form_cargo');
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
                clearErrors('#form_funcao');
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
