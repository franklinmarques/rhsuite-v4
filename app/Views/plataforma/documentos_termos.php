<?php

/**
 * @var array $urlPaginas
 */

use App\Cells\FileinputCell;
use App\Enums\DocumentoTermo\TipoEnum;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Documentos/termos']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Documentos/termos</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-2">
            <button class="btn btn-sm btn-primary" onclick="addTermo()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modal_termo"></i> Termo
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_termos"
                   class="table align-middle table-striped table-sm mt-2 w-100">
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
<div class="modal fade" id="modal_termo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar termo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_termo" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input id="nome" name="nome" type="text" class="form-control" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <?= form_dropdown('tipo', TipoEnum::dropdown(), '', 'id="tipo" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="arquivo" class="form-label">Arquivo</label>
                        <?= view_cell(FileinputCell::class, ['name' => 'arquivo', 'type' => 'file', 'accept' => '.pdf', 'required' => true]); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveTermo" onclick="saveTermo()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_termo = '';

    const modalTermo = new bootstrap.Modal('#modal_termo');

    const tableTermos = new DataTable('#table_termos', {
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        lengthChange: false,
        searching: false,
        ajax: {
            url: '<?= url_to('documentos_termos.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [0]
            },
            {
                width: '70%',
                targets: [1]
            },
            {
                className: 'text-center text-nowrap',
                targets: [-1],
                orderable: false
            }
        ]
    });

    window.addTermo = () => {
        save_method = 'add';
        $('#form_termo')[0].reset();
        clearErrors('#form_termo');
        modalTermo.show();
        $('#modal_termo .modal-title').text('Novo termo');
    };

    window.editTermo = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_termo')[0].reset();
                clearErrors('#form_termo');
            },
            success: json => {
                fillForm('#form_termo', json);
                id_termo = json.id;
                $('#modal_termo .modal-title').text('Editar termo');
                modalTermo.show();
            }
        });
    };

    window.saveTermo = () => {
        if (!formValidate('#form_termo')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('documentos_termos.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('documentos_termos.update', 0) ?>').replace('0', id_termo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_termo').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveTermo').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalTermo.hide();
                tableTermos.draw();
            },
            error: event => {
                showErrors('#form_termo', event);
            },
            complete: () => {
                $('#btnSaveTermo').text('Salvar');
            }
        });
    };

    window.deleteTermo = (url, label) => {
        confirmDeletion('Deseja remover o termo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableTermos.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
