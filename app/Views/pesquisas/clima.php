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
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Pesquisa de Clima Organizacional</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-5">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addPesquisa()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalPesquisa"></i> Pesquisa
            </button>
        </div>
        <table id="table_pesquisas" class="table align-middle table-striped table-sm mt-3 w-100">
            <thead>
            <tr>
                <th scope="col">Nome</th>
                <th scope="col">Início</th>
                <th scope="col">Término</th>
                <th scope="col" class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody class="table-group-divider"></tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_pesquisa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar pesquisa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_pesquisa" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_inicio" class="form-label">Data de início <i class="text-danger">*</i></label>
                        <input type="text" class="form-control text-center flatpickr" name="data_inicio"
                               id="data_inicio" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_termino" class="form-label">Data de término <i
                                    class="text-danger">*</i></label>
                        <input type="text" class="form-control text-center flatpickr" name="data_termino"
                               id="data_termino" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSavePesquisa" onclick="savePesquisa()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_pesquisa = '';

    const modalPesquisa = new bootstrap.Modal('#modal_pesquisa');

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        // enableTime: true,
        altInput: true,
        static: true,
        // wrap: true,
    });

    const tablePesquisas = new DataTable('#table_pesquisas', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('pesquisas.clima.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '100%',
                targets: 0
            },
            {
                className: 'text-center',
                targets: [1, 2]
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

    window.addPesquisa = () => {
        save_method = 'add';
        $('#form_pesquisa')[0].reset();
        clearErrors('#form_pesquisa');
        $('#modal_pesquisa .modal-title').text('Nova pesquisa');
        modalPesquisa.show();
    };

    window.editPesquisa = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_pesquisa')[0].reset();
                clearErrors('#form_pesquisa');
            },
            success: json => {
                fillForm('#form_pesquisa', json);
                id_pesquisa = json.id;
                $('#modal_pesquisa .modal-title').text('Editar pesquisa');
                modalPesquisa.show();
            }
        });
    };

    window.savePesquisa = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('pesquisas.clima.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('pesquisas.clima.update', 0) ?>').replace('0', id_pesquisa);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_pesquisa').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_pesquisa');
                $('#btnSavePesquisa').text('Salvando...').attr('disabled', true);
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json.message);
                    modalPesquisa.hide();
                    tablePesquisas.draw();
                }
            },
            error: event => {
                showErrors('#form_pesquisa', event);
            },
            complete: () => {
                $('#btnSavePesquisa').text('Salvar').attr('disabled', false);
            }
        });
    };

    window.deletePesquisa = (url, label) => {
        confirmDeletion('Deseja remover a pesquisa "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json.message);
                    tablePesquisas.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
