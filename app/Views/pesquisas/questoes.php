<?php

use App\Entities\PesquisaModeloEntity;

/**
 * @var array $tipos
 * @var PesquisaModeloEntity $modelo
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Questões para pesquisa <?= $modelo->nome ?></span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols mb-4">
            <button class="btn btn-primary" onclick="addCategoria()"><i
                        class="fa fa-plus"></i> Categoria
            </button>
            <button class="btn btn-primary" onclick="addPergunta()"><i
                        class="fa fa-plus"></i> Pergunta
            </button>
        </div>
        <div class="row">
            <div class="col">
                <table id="table_questoes" class="table align-middle table-striped table-sm mt-3 w-100">
                    <thead>
                    <tr>
                        <th scope="col">Categoria</th>
                        <th scope="col">Editar categoria</th>
                        <th scope="col">Pergunta</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider"></tbody>
                </table>
            </div>
            <div class="col">
                <button class="btn btn-primary" onclick="editRespostas()"><i
                            class="fa fa-pencil"></i> Respostas
                </button>
                <table id="table_respostas" class="table align-middle table-striped table-sm mt-2 w-100">
                    <thead>
                    <tr>
                        <th scope="col">Resposta</th>
                        <th scope="col" class="text-left">Peso</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_categoria" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Formulário de categoria</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_categoria" class="row">
                    <div class="col-12 mb-3">
                        <label for="categoria" class="form-label">Nome categoria <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="categoria" id="categoria">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveCategoria" onclick="saveCategoria()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_pergunta" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Formulário de pergunta</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_pergunta" class="row">
                    <div class="col-12 mb-3">
                        <label for="pergunta_categoria" class="form-label">Categoria <i
                                    class="text-danger">*</i></label>
                        <select name="categoria" id="pergunta_categoria" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="pergunta" class="form-label">Pergunta <i class="text-danger">*</i></label>
                        <textarea id="pergunta" name="pergunta" class="form-control" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSavePergunta" onclick="savePergunta()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_respostas" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Formulário de respostas</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_respostas">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <div class="row mb-3 alternativa">
                            <input type="hidden" value="" name="id_alternativa[]"/>
                            <label for="alternativa<?= $i ?>" class="col-auto col-form-label">Resposta <?= $i ?></label>
                            <div class="col">
                                <input type="text" class="form-control" name="alternativa[]" id="alternativa<?= $i ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                            <label for="peso<?= $i ?>" class="col-auto col-form-label">Peso</label>
                            <div class="col-2 col-lg-1">
                                <input type="text" class="form-control text-end peso" name="peso[]" id="peso<?= $i ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="btnLimparResposta" onclick="limparRespostas()">Limpar
                    tudo
                </button>
                <button type="button" class="btn btn-success" id="btnSaveResposta" onclick="saveRespostas()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_categoria = '', id_pergunta = '';

    const modalCategoria = new bootstrap.Modal('#modal_categoria');
    const modalPergunta = new bootstrap.Modal('#modal_pergunta');
    const modalRespostas = new bootstrap.Modal('#modal_respostas');

    const tableQuestoes = new DataTable('#table_questoes', {
        info: false,
        processing: true,
        serverSide: true,
        searching: false,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('pesquisas.questoes.list', $modelo->id) ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                visible: false,
                targets: [0, 1]
            },
            {
                width: '100%',
                targets: 2
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ],
        drawCallback: function () {
            const api = this.api();
            const rows = api.rows({page: 'current'}).nodes();
            let last = null;
            api.column(0, {page: 'current'}).data().each(function (group, i) {
                if (last !== group) {
                    const rowData = api.row(i).data();
                    $(rows).eq(i).before(
                        '<tr scope="col" class="group text-nowrap"><th>' + group + '</th><th>' + rowData[1] + '</th></tr>'
                    );
                    if (rowData[2] === null) {
                        $(rows).eq(i).before(
                            '<tr scope="col" class="dataTables_empty" style="vertical-align: top;">' +
                            '<td colspan="2" class="text-muted">Nenhuma pergunta cadastrada</td>' +
                            '</tr>').after().remove();
                    }
                    last = group;
                }
            });
        }
    });

    const tableRespostas = new DataTable('#table_respostas', {
        info: false,
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('pesquisas.questoes.list_respostas', $modelo->id) ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                className: 'text-end',
                targets: 1
            }
        ]
    });

    window.addCategoria = () => {
        save_method = 'add';
        $('#form_categoria')[0].reset();
        clearErrors('#form_categoria');
        id_categoria = '';
        $('#modal_categoria .modal-title').text('Nova categoria');
        modalCategoria.show();
    };

    window.editCategoria = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_categoria')[0].reset();
                clearErrors('#form_categoria');
            },
            success: json => {
                fillForm('#form_categoria', json);
                id_categoria = json.id;
                $('#modal_categoria .modal-title').text('Editar categoria');
                modalCategoria.show();
            }
        });
    };

    window.addPergunta = () => {
        $.ajax({
            url: '<?= url_to('pesquisas.questoes.new', $modelo->id) ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_pergunta')[0].reset();
                clearErrors('#form_pergunta');
            },
            success: json => {
                fillForm('#form_pergunta', json);
                id_categoria = json.id;
                id_pergunta = '';
                $('#pergunta_categoria').html($(json.categorias).html());
                $('#modal_pergunta .modal-title').text('Nova pergunta');
                modalPergunta.show();
            }
        });
    };

    window.editPergunta = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_pergunta')[0].reset();
                clearErrors('#form_pergunta');
            },
            success: json => {
                fillForm('#form_pergunta', json);
                id_pergunta = json.id;
                $('#pergunta_categoria').html($(json.categorias).html());
                $('#modal_pergunta .modal-title').text('Editar pergunta');
                modalPergunta.show();
            }
        });
    };

    window.editRespostas = () => {
        $.ajax({
            url: '<?= url_to('pesquisas.questoes.edit_respostas', $modelo->id) ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_respostas')[0].reset();
                clearErrors('#form_respostas');
            },
            success: json => {
                $(json).each(function (index, field) {
                    $('#form_respostas .alternativa:eq(' + index + ') input[name="id_alternativa[]"]').val(field.id);
                    $('#form_respostas .alternativa:eq(' + index + ') input[name="alternativa[]"]').val(field.alternativa);
                    $('#form_respostas .alternativa:eq(' + index + ') input[name="peso[]"]').val(field.peso);
                });
                $('#modal_respostas .modal-title').text('Editar respostas');
                modalRespostas.show();
            }
        });
    };

    window.limparRespostas = () => {
        $('#form_respostas')[0].reset();
    }

    window.saveCategoria = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('pesquisas.questoes.create_categoria') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('pesquisas.questoes.update_categoria', 0) ?>').replace('0', id_categoria);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_categoria').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_categoria');
                $('#btnSaveCategoria').text('Salvando...').attr('disabled', true);
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json.message);
                    modalCategoria.hide();
                    tableQuestoes.draw();
                }
            },
            error: event => {
                showErrors('#form_categoria', event);
            },
            complete: () => {
                $('#btnSaveCategoria').text('Salvar').attr('disabled', false);
            }
        });
    };

    window.savePergunta = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('pesquisas.questoes.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('pesquisas.questoes.update', 0) ?>').replace('0', id_pergunta);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_pergunta').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_pergunta');
                $('#btnSavePergunta').text('Salvando...').attr('disabled', true);
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json.message);
                    modalPergunta.hide();
                    tableQuestoes.draw();
                }
            },
            error: event => {
                showErrors('#form_pergunta', event);
            },
            complete: () => {
                $('#btnSavePergunta').text('Salvar').attr('disabled', false);
            }
        });
    };

    window.saveRespostas = () => {
        $.ajax({
            url: ('<?= url_to('pesquisas.questoes.save_respostas', 0) ?>').replace('0', id_pergunta),
            type: 'PUT',
            data: $('#form_respostas').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_respostas');
                $('#btnLimparRespostas').text('Limpar tudo').attr('disabled', true);
                $('#btnSaveRespostas').text('Salvando...').attr('disabled', true);
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json.message);
                    modalRespostas.hide();
                    tableRespostas.draw();
                }
            },
            error: event => {
                showErrors('#form_respostas', event);
            },
            complete: () => {
                $('#btnLimparRespostas').text('Limpar tudo').attr('disabled', false);
                $('#btnSaveRespostas').text('Salvar').attr('disabled', false);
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
                    toastSuccess(json.message);
                    tableModelos.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
