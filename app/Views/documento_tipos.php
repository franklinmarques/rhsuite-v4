<?php
/**
 * @var string[] $categorias
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Tipos de Documentos</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row-cols-auto mb-4">
                <button id="new_office" class="btn btn-sm btn-primary" onclick="addDocumentoTipo()">
                    <i class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalDocumentoTipo"></i> Novo tipo de
                    documento
                </button>
            </div>
            <div class="table-responsive">
                <table id="table_documento_tipos" class="table table-striped table-sm mt-4 w-100">
                    <thead>
                    <tr>
                        <th scope="col" class="text-end">#</th>
                        <th scope="col" class="text-center">Categoria</th>
                        <th scope="col">Descrição</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider align-top"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_documento_tipo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Adicionar tipo de documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_documento_tipo" class="row">
                    <div class="col-12 mb-3">
                        <label for="categoria" class="form-label">Tipo de categoria</label><br>
                        <?php foreach ($categorias as $id_categoria => $categoria): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="categoria"
                                       id="categoria_<?= $id_categoria ?>" value="<?= $id_categoria ?>">
                                <label class="form-check-label"
                                       for="categoria_<?= $id_categoria ?>"><?= $categoria ?></label>
                            </div>
                        <?php endforeach; ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea type="text" class="form-control" name="descricao" id="descricao"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDocumentoTipo" onclick="saveDocumentoTipo()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_documentoTipo = '';

    const modalDocumentoTipo = new bootstrap.Modal('#modal_documento_tipo');

    const tableDocumentoTipo = new DataTable('#table_documento_tipos', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('documento_tipos.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                name: 'id',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                width: '5%',
                className: 'text-end pe-4',
                targets: 0
            },
            {
                name: 'categoria',
                width: '15%',
                className: 'text-center',
                targets: 1
            },
            {
                name: 'descricao',
                width: '85%',
                targets: 2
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

    window.addDocumentoTipo = () => {
        save_method = 'add';
        $('#form_documento_tipo')[0].reset();
        $('#form_documento_tipo [name="id"]').val('');
        clearErrors('#form_documento_tipo');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalDocumentoTipo.show();
        $('#modal_documento_tipo .modal-title').text('Novo tipo de documento');
        $('#modal_documento_tipo .combo_nivel1').hide();
    };

    window.editDocumentoTipo = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_documento_tipo')[0].reset();
                clearErrors('#form_documento_tipo');
                $('#form_documento_tipo.form-group').removeClass('has-error');
                $('#form_documento_tipo .help-block').empty();
            },
            success: json => {
                fillForm('#form_documento_tipo', json);
                id_documentoTipo = json.id;
                $('#modal_documento_tipo .modal-title').text('Editar tipo de documento');
                modalDocumentoTipo.show();
            }
        });
    };

    window.saveDocumentoTipo = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('documento_tipos.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('documento_tipos.update', 0) ?>').replace('0', id_documentoTipo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_documento_tipo').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_documento_tipo');
                $('#btnSaveDocumentoTipo').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalDocumentoTipo.hide();
                tableDocumentoTipo.draw();
            },
            error: event => {
                showErrors('#form_documento_tipo', event);
            },
            complete: () => {
                $('#btnSaveDocumentoTipo').text('Salvar');
            }
        });
    };

    window.deleteDocumentoTipo = (url, label) => {
        confirmDeletion('Deseja remover o item "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableDocumentoTipo.draw();
                }
            });
        });
    };

</script>
<?= $this->endSection() ?>
