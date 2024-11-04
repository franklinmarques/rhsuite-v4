<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Departamentos/Áreas/Setores']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar Departamentos/Áreas/Setores</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addDepartamento()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalDepartamento"></i> Departamento
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_departamentos_areas_setores"
                   class="table align-middle table-striped table-bordered table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary">
                    <th class="text-center" colspan="2">Departamento</th>
                    <th class="text-center" colspan="2">Área</th>
                    <th class="text-center" colspan="2">Setor</th>
                </tr>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col" class="text-center">Ações</th>
                    <th scope="col">Nome</th>
                    <th scope="col" class="text-center">Ações</th>
                    <th scope="col">Nome</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody class="table-group-divider"></tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_departamento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar departamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_departamento" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDepartamento" onclick="saveDepartamento()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_area" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar área</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_area" class="row">
                    <input type="hidden" name="id_departamento">
                    <div class="col-12 mb-3">
                        <label for="nome_departamento" class="form-label">Departamento</label>
                        <input type="text" class="form-control" name="nome_departamento" id="nome_departamento"
                               disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="nome_area" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome_area" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveArea" onclick="saveArea()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_setor" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar setor</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_setor" class="row">
                    <input type="hidden" name="id_area">
                    <div class="col-12 mb-3">
                        <label for="nome_area_departamento" class="form-label">Departamento</label>
                        <input type="text" class="form-control" name="nome_departamento" id="nome_area_departamento"
                               disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="nome_area_area" class="form-label">Área</label>
                        <input type="text" class="form-control" name="nome_area" id="nome_area_area" disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="nome_setor" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome_setor" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveSetor" onclick="saveSetor()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_departamento, id_area, id_setor = '';

    const modalDepartamento = new bootstrap.Modal('#modal_departamento');
    const modalArea = new bootstrap.Modal('#modal_area');
    const modalSetor = new bootstrap.Modal('#modal_setor');

    const tableDepartamentosAreasSetores = new DataTable('#table_departamentos_areas_setores', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc'], [2, 'asc'], [4, 'asc']],
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
        ajax: {
            url: '<?= url_to('departamentos_areas_setores.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '34%',
                targets: [0]
            },
            {
                type: 'string',
                width: '33%',
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhuma registro encontrado</span>';
                    }
                    return data;
                },
                targets: [2, 4]
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: [-1, -3, -5],
                orderable: false,
                searchable: false
            }
        ],
        rowsGroup: [1, 0, 3, 2, 5, 4]
    });

    window.addDepartamento = () => {
        save_method = 'add';
        $('#form_departamento')[0].reset();
        clearErrors('#form_departamento');
        modalDepartamento.show();
        $('#modal_departamento .modal-title').text('Novo departamento');
    };

    window.editDepartamento = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_departamento')[0].reset();
                clearErrors('#modal_departamento');
            },
            success: json => {
                fillForm('#modal_departamento', json);
                id_departamento = json.id;
                $('#modal_departamento .modal-title').text('Editar departamento');
                modalDepartamento.show();
            }
        });
    };

    window.addArea = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_area')[0].reset();
                clearErrors('#form_area');
            },
            success: json => {
                fillForm('#form_area', json);
                $('#modal_area .modal-title').text('Nova área');
                modalArea.show();
            }
        });
    };

    window.editArea = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_area')[0].reset();
                clearErrors('#form_area');
            },
            success: json => {
                fillForm('#form_area', json);
                id_area = json.id;
                $('#modal_area .modal-title').text('Editar área');
                modalArea.show();
            }
        });
    };

    window.addSetor = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_setor')[0].reset();
                clearErrors('#form_setor');
            },
            success: json => {
                fillForm('#form_setor', json);
                $('#modal_setor .modal-title').text('Novo setor');
                modalSetor.show();
            }
        });
    };

    window.editSetor = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_setor')[0].reset();
                clearErrors('#form_setor');
            },
            success: json => {
                fillForm('#form_setor', json);
                id_setor = json.id;
                $('#modal_setor .modal-title').text('Editar setor');
                modalSetor.show();
            }
        });
    };

    window.saveDepartamento = () => {
        if (!formValidate('#form_departamento')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('departamentos_areas_setores.create_departamento') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departamentos_areas_setores.update_departamento', 0) ?>').replace('0', id_departamento);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_departamento').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveDepartamento').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalDepartamento.hide();
                tableDepartamentosAreasSetores.draw();
            },
            error: event => {
                showErrors('#form_departamento', event);
            },
            complete: () => {
                $('#btnSaveDepartamento').text('Salvar');
            }
        });
    };

    window.saveArea = () => {
        if (!formValidate('#form_area')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('departamentos_areas_setores.create_area') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departamentos_areas_setores.update_area', 0) ?>').replace('0', id_area);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_area').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveArea').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalArea.hide();
                tableDepartamentosAreasSetores.draw();
            },
            error: event => {
                showErrors('#form_area', event);
            },
            complete: () => {
                $('#btnSaveArea').text('Salvar');
            }
        });
    };

    window.saveSetor = () => {
        if (!formValidate('#form_setor')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('departamentos_areas_setores.create_setor') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departamentos_areas_setores.update_setor', 0) ?>').replace('0', id_setor);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_setor').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveSetor').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalSetor.hide();
                tableDepartamentosAreasSetores.draw();
            },
            error: event => {
                showErrors('#form_setor', event);
            },
            complete: () => {
                $('#btnSaveSetor').text('Salvar');
            }
        });
    };

    window.deleteDepartamento = (url, label) => {
        confirmDeletion('Deseja remover o departamento "' + label + '"?', () => {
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

    window.deleteArea = (url, label) => {
        confirmDeletion('Deseja remover a área "' + label + '"?', () => {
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

    window.deleteSetor = (url, label) => {
        confirmDeletion('Deseja remover o setor "' + label + '"?', () => {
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
