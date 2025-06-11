<?php
/**
 * @var array $tiposEmail
 * @var array $tiposColaborador
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Fontes/Aprovadores']) ?>
<div id="alert"></div>
<div class="row row-cols-1 row-cols-lg-2 g-4">
    <div class="col">
        <section class="card h-100 border-secondary">
            <header class="card-header text-bg-default d-flex align-items-center">
                <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar fontes</span>
                <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
            </header>
            <div class="card-body">
                <div class="row-cols-auto mb-3">
                    <button id="new_office" class="btn btn-sm btn-primary" onclick="addFonte()"><i
                                class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalFonte"></i> Fonte
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_fontes"
                           class="table align-middle table-striped table-sm mt-3 w-100">
                        <thead>
                        <tr>
                            <th scope="col">Fonte</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="table-group-divider align-top"></tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
    <div class="col">
        <section class="card h-100 border-secondary">
            <header class="card-header text-bg-default d-flex align-items-center">
                <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar aprovadores</span>
                <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
            </header>
            <div class="card-body">
                <div class="row-cols-auto mb-3">
                    <button id="new_office" class="btn btn-sm btn-primary" onclick="addAprovador()"><i
                                class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalAprovador"></i>
                        Aprovador(a)
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_aprovadores"
                           class="table align-middle table-striped table-sm mt-3 w-100">
                        <thead>
                        <tr>
                            <th scope="col">Aprovador(a)</th>
                            <th scope="col" class="text-center">Ação</th>
                        </tr>
                        </thead>
                        <tbody class="table-group-divider align-top"></tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_fonte" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar fonte de candidatos</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_fonte" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome da fonte</label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveFonte" onclick="saveFonte()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_aprovador" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar aprovador(a)</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_aprovador" class="row">
                    <div class="col-12 mb-3">
                        <label for="cargo" class="form-label">Filtrar por cargo</label>
                        <select id="cargo" name="cargoo" class="form-select" onchange="filtrarAprovadorPorCargo()"
                                required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="id_usuario" class="form-label">Aprovador(a)</label>
                        <select id="id_usuario" name="id_usuario" class="form-select" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveFonte" onclick="saveAprovador()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let id_fonte = '';

    // const v = new FormValidation('#form', {
    //     nome: ['required', 'max_length[255]'],
    // }).required();


    const modalFonte = new bootstrap.Modal('#modal_fonte');
    const modalAprovador = new bootstrap.Modal('#modal_aprovador');

    const tableFontes = new DataTable('#table_fontes', {
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        iDisplayLength: 5,
        ajax: {
            url: '<?= url_to('fontes_aprovadores.list_fontes') ?>'
        },
        columnDefs: [
            {
                type: 'string',
                width: '100%',
                targets: 0
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]
    });
    const tableAprovadores = new DataTable('#table_aprovadores', {
        processing: true,
        serverSide: true,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        iDisplayLength: 5,
        ajax: {
            url: '<?= url_to('fontes_aprovadores.list_aprovadores') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '100%',
                targets: 0
            },
            {
                type: 'html',
                className: 'text-center text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]
    });

    window.addFonte = () => {
        Alpine.store('saveMethod', 'add');
        $('#form_fonte')[0].reset();
        clearErrors('#form_fonte');
        modalFonte.show('');
        $('#modal_fonte .modal-title').text('Nova fonte de candidatos');
    };

    window.editFonte = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                Alpine.store('saveMethod', 'update');
                $('#form_fonte')[0].reset();
                clearErrors('#form_fonte');
            },
            success: json => {
                fillForm('#form_fonte', json);
                id_fonte = json.id;
                $('#modal_fonte .modal-title').text('Editar fonte de candidatos');
                modalFonte.show(null);
            }
        });
    };

    window.addAprovador = () => {
        $.ajax({
            url: '<?= url_to('fontes_aprovadores.new_aprovador') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                Alpine.store('saveMethod', 'add');
                $('#form_aprovador')[0].reset();
                clearErrors('#form_aprovador');
            },
            success: json => {
                $('#cargo').html($(json.cargo).html());
                $('#id_usuario').html($(json.id_usuario).html());
                $('#form_aprovador .modal-title').text('Novo aprovador de candidatos');
                modalAprovador.show(null);
            }
        });
    };

    window.filtrarAprovadorPorCargo = () => {
        $.ajax({
            url: '<?= url_to('fontes_aprovadores.search_aprovadores') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                cargo: $('#cargo').val()
            },
            success: json => {
                $('#id_usuario').html($(json.id_usuario).html());
            }
        });
    }

    window.saveFonte = () => {
        if (!formValidate('#form_fonte')) {
            return false;
        }
        let url, type;
        if (Alpine.store('saveMethod') === 'add') {
            url = '<?= url_to('fontes_aprovadores.create_fonte') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('fontes_aprovadores.update_fonte', 0) ?>').replace('0', id_fonte);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_fonte').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveFonte').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalFonte.hide();
                    tableFontes.draw();
                }
            },
            error: event => {
                showErrors('#form_fonte', event);
            },
            complete: () => {
                $('#btnSaveFonte').text('Salvar');
            }
        });
    };

    window.saveAprovador = () => {
        if (!formValidate('#form_aprovador')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('fontes_aprovadores.create_aprovador') ?>',
            type: 'POST',
            data: $('#form_aprovador').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveAprovador').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalAprovador.hide();
                tableAprovadores.draw();
            },
            error: event => {
                showErrors('#form_aprovador', event);
            },
            complete: () => {
                $('#btnSaveAprovador').text('Salvar');
            }
        });
    };

    window.deleteFonte = (url, label) => {
        confirmDeletion('Deseja remover a fonte de candidato "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableFontes.draw();
                }
            });
        })
    };

    window.deleteAprovador = (url, label) => {
        confirmDeletion('Deseja remover o(a) aprovador(a) de candidatos "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableFontes.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
