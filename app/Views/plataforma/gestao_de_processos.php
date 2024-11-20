<?php

/**
 * @var array $urlPaginas
 */

use App\Cells\FileinputCell;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Gestão de Processos']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gestão de processos</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-2">
            <button class="btn btn-sm btn-primary" onclick="addProcesso()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalProcesso"></i> Processo
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_processos"
                   class="table align-middle table-striped table-sm mt-2 w-100">
                <thead>
                <tr>
                    <th scope="col">URL da página</th>
                    <th scope="col">Orientações gerais</th>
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
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar processo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_processo" class="row">
                    <div class="col-12 mb-3">
                        <label for="url_pagina" class="form-label">URL da página</label>
                        <?= form_dropdown('url_pagina', $urlPaginas, '', 'id="url_pagina" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="orientacoes_gerais" class="form-label">Orientações gerais</label>
                        <textarea type="text" class="form-control" name="orientacoes_gerais" id="orientacoes_gerais"
                                  rows="5" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <fieldset>
                        <legend>Processo 1</legend>
                        <div class="row row-cols-2 align-items-center">
                            <div class="col mb-3">
                                <label for="nome_processo_1" class="form-label">Nome</label>
                                <input type="text" class="form-control" name="nome_processo_1" id="nome_processo_1"
                                       placeholder="Padrão: Processo 1">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col mb-3">
                                <label for="arquivo_processo_1"
                                       class="col-sm-2 col-form-label d-flex justify-content-end">Arquivo</label>
                                <div class="col-sm-10">
                                    <?= view_cell(FileinputCell::class, ['name' => 'arquivo_processo_1', 'type' => 'file', 'accept' => '.pdf']); ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Processo 2</legend>
                        <div class="row row-cols-2 align-items-center">
                            <div class="col mb-3">
                                <label for="nome_processo_2" class="form-label">Nome</label>
                                <input type="text" class="form-control" name="nome_processo_2" id="nome_processo_2"
                                       placeholder="Padrão: Processo 2">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col mb-3">
                                <label for="arquivo_processo_2"
                                       class="col-sm-2 col-form-label d-flex justify-content-end">Arquivo</label>
                                <div class="col-sm-10">
                                    <?= view_cell(FileinputCell::class, ['name' => 'arquivo_processo_2', 'type' => 'file', 'accept' => '.pdf']); ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Documentação 1</legend>
                        <div class="row row-cols-2 align-items-center">
                            <div class="col mb-3">
                                <label for="nome_documentacao_1" class="form-label">Nome</label>
                                <input type="text" class="form-control" name="nome_documentacao_1"
                                       id="nome_documentacao_1"
                                       placeholder="Padrão: Documentação 1">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col mb-3">
                                <label for="arquivo_documentacao_1"
                                       class="col-sm-2 col-form-label d-flex justify-content-end">Arquivo</label>
                                <div class="col-sm-10">
                                    <?= view_cell(FileinputCell::class, ['name' => 'arquivo_documentacao_1', 'type' => 'file', 'accept' => '.pdf']); ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Documentação 2</legend>
                        <div class="row row-cols-2 align-items-center">
                            <div class="col mb-3">
                                <label for="nome_documentacao_2" class="form-label">Nome</label>
                                <input type="text" class="form-control" name="nome_documentacao_2"
                                       id="nome_documentacao_2"
                                       placeholder="Padrão: Documentação 2">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col mb-3">
                                <label for="arquivo_documentacao_2"
                                       class="col-sm-2 col-form-label d-flex justify-content-end">Arquivo</label>
                                <div class="col-sm-10">
                                    <?= view_cell(FileinputCell::class, ['name' => 'arquivo_documentacao_2', 'type' => 'file', 'accept' => '.pdf']); ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveProcesso" onclick="saveProcesso()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_processo = '';

    const modalProcesso = new bootstrap.Modal('#modal_processo');

    const tableProcessos = new DataTable('#table_processos', {
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        lengthChange: false,
        searching: false,
        ajax: {
            url: '<?= url_to('gestao_de_processos.list') ?>',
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

    window.addProcesso = () => {
        save_method = 'add';
        $('#form_processo')[0].reset();
        clearErrors('#form_processo');
        modalProcesso.show();
        $('#modal_processo .modal-title').text('Novo processo');
    };

    window.editProcesso = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_processo')[0].reset();
                clearErrors('#form_processo');
            },
            success: json => {
                fillForm2('#form_processo', json);
                id_processo = json.id;
                $('#modal_processo .modal-title').text('Editar processo');
                modalProcesso.show();
            }
        });
    };

    window.saveProcesso = () => {
        if (!formValidate('#form_processo')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('gestao_de_processos.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('gestao_de_processos.update', 0) ?>').replace('0', id_processo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_processo').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveProcesso').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalProcesso.hide();
                tableProcessos.draw();
            },
            error: event => {
                showErrors('#form_processo', event);
            },
            complete: () => {
                $('#btnSaveProcesso').text('Salvar');
            }
        });
    };

    window.deleteProcesso = (url, label) => {
        confirmDeletion('Deseja remover o processo da URL "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableProcessos.draw();
                }
            });
        })
    };


    const fillForm2 = (form, json) => {
        $.each(json, (key, value) => {
            const input = $(form).find('[name="' + key + '"]');
            if (input.length === 0) {
                return;
            }
            if (input.is(':radio')) {
                $(form).find('[name="' + key + '"][value="' + value + '"]').prop('checked', true);
            } else if (input.is(':checkbox')) {
                if (typeof value === 'boolean') {
                    value = value ? 1 : 0;
                }
                input.prop('checked', input.val() === value.toString());
            } else if (typeof value === 'object' && value?.date !== undefined) {
                if (input[0]._flatpickr !== undefined) {
                    input[0]._flatpickr.setDate(value.date);
                } else {
                    input.val(new Date(value.date).toLocaleString('en-GB').replace(',', ''));
                }
            } else if (value === null || typeof value === 'object') {
                input.val('');
            } else {
                input.val(value.toString());
            }
        });
    }

</script>
<?= $this->endSection() ?>
