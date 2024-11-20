<?php

/**
 * @var array $tipos
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Modelos de Pesquisa/Avaliação</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-5">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addModelo()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalModelo"></i> Modelo
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_modelos" class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Tipo</th>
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
<div class="modal fade" id="modal_modelo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar modelo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_modelo" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <?= form_dropdown('tipo', $tipos, '', 'id="tipo" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea type="text" class="form-control" name="observacoes" id="observacoes"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="exclusao_bloqueada"
                                   name="exclusao_bloqueada" value="1">
                            <label class="form-check-label" for="exclusao_bloqueada">Bloquear alterações </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveModelo" onclick="saveModelo()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_modelo = '';

    const modalModelo = new bootstrap.Modal('#modal_modelo');

    const tagify = new Tagify(document.getElementById('tags'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    const tableModelos = new DataTable('#table_modelos', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('pesquisas.modelos.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '50%',
                targets: [0, 1]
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

    window.addModelo = () => {
        save_method = 'add';
        $('#form_modelo')[0].reset();
        $('#form_modelo [name="id"]').val('');
        clearErrors('#form_modelo');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalModelo.show();
        $('#modal_modelo .modal-title').text('Novo modelo');
        $('#modal_modelo .combo_nivel1').hide();
    };

    window.editModelo = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_modelo')[0].reset();
                clearErrors('#form_modelo');
                $('#form_modelo.form-group').removeClass('has-error');
                $('#form_modelo .help-block').empty();
            },
            success: json => {
                fillForm('#form_modelo', json);
                id_modelo = json.id;
                $('#modal_modelo .modal-title').text('Editar modelo');
                modalModelo.show();
            }
        });
    };

    window.saveModelo = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('pesquisas.modelos.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('pesquisas.modelos.update', 0) ?>').replace('0', id_modelo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_modelo').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_modelo');
                $('#btnSaveModelo').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalModelo.hide();
                    tableModelos.draw();
                }
            },
            error: event => {
                showErrors('#form_modelo', event);
            },
            complete: () => {
                $('#btnSaveModelo').text('Salvar');
            }
        });
    };

    window.deleteModelo = (url, label) => {
        confirmDeletion('Deseja remover o modelo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableModelos.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
