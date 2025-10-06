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
            <button class="btn btn-sm btn-primary" onclick="addProcesso(this)"><i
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
                <form action="#" id="form_processo" class="row" enctype="multipart/form-data">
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
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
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
        order: [],
        iDisplayLength: -1,
        lengthChange: false,
        searching: false,
        ajax: {
            url: '<?= url_to('gestao_de_processos.list') ?>'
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
        id_processo = '';
        $('#form_processo')[0].reset();
        clearErrors('#form_departamento');
        modalProcesso.show(null);
        $('#modal_processo .modal-title').text('Novo processo');
    };

    window.editProcesso = url => {
        ajaxEdit(url, '#form_processo', json => {
            id_processo = json.id;
            $('#modal_processo .modal-title').text('Editar processo');
            modalProcesso.show(null);
        });
    };

    window.saveProcesso = () => {
        ajaxSave(id_processo,
            '<?= url_to('gestao_de_processos.update', 0) ?>',
            '<?= url_to('gestao_de_processos.create') ?>',
            '#form_processo', () => {
                modalProcesso.hide();
                tableProcessos.draw();
            }
        );
    };

    window.deleteProcesso = (url, label) => {
        ajaxDelete(url, 'Deseja remover o processo da URL "' + label + '"?', () => tableProcessos.draw());
    };

</script>
<?= $this->endSection() ?>
