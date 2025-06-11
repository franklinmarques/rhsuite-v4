<?php

use App\Enums\RecrutamentoPergunta\TipoEneagramaEnum;

/**
 * @var int $idModelo
 * @var string $modelo
 * @var array $tiposEmail
 * @var array $tiposColaborador
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['modelos_de_testes_online' => 'Modelos de Testes de Seleção'],
    'active' => 'Questões de Personalidade (Eneagrama)'
]) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Questões para teste de seleção - <?= $modelo ?></span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md">
                <div class="row-cols-auto mb-3">
                    <button id="new_office" class="btn btn-sm btn-primary" onclick="addPergunta()">
                        <i class="fa fa-plus"></i> Pergunta
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_perguntas" class="table align-middle table-striped table-sm mt-3 w-100">
                        <thead>
                        <tr>
                            <th scope="col">N&ordm;</th>
                            <th scope="col">Pergunta</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                        </thead>
                        <tbody class="table-group-divider align-top"></tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 col-md">
                <div class="row-cols-auto mb-3">
                    <button id="new_office" class="btn btn-sm btn-primary" onclick="editRespostas()">
                        <i class="fa fa-pencil"></i> Respostas
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_respostas" class="table align-middle table-striped table-sm mt-3 w-100">
                        <thead>
                        <tr>
                            <th scope="col">Resposta</th>
                            <th scope="col">Peso</th>
                        </tr>
                        </thead>
                        <tbody class="table-group-divider align-top"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_pergunta" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Nova pergunta</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_pergunta" class="row">
                    <div class="col-12 mb-3">
                        <label for="pergunta" class="form-label">Pergunta</label>
                        <textarea class="form-control" name="pergunta" id="pergunta" rows="3" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="tipo_eneagrama" class="form-label">Tipo de personalidade</label>
                        <?= form_dropdown('tipo_eneagrama', TipoEneagramaEnum::dropdown(), '', 'id="tipo_eneagrama" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="savePergunta()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_respostas" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Editar respostas</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_respostas" class="row">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <div class="row alternativa mb-3">
                            <input type="hidden" name="id_alternativa[]" id="id_alternativa_<?= $i ?>">
                            <label for="alternativa_<?= $i ?>" class="form-label col-auto">Resposta <?= $i ?></label>
                            <div class="col">
                                <textarea id="alternativa_<?= $i ?>" name="alternativa[]" class="form-control"
                                          rows="1"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                            <label for="peso_<?= $i ?>" class="form-label col-auto">Peso</label>
                            <div class="col-1">
                                <input id="peso_<?= $i ?>" name="peso[]" class="form-control" type="text">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-secondary" onclick="clearRespostas()">Limpar</button>
                <button type="button" class="btn btn-success" onclick="saveRespostas()">Salvar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let id_pergunta = '';

    const modalPergunta = new bootstrap.Modal('#modal_pergunta');
    const modalRespostas = new bootstrap.Modal('#modal_respostas');

    const tablePerguntas = new DataTable('#table_perguntas', {
        info: false,
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
        order: [],
        ajax: {
            url: '<?= url_to('modelos_de_testes_online_eneagrama.list_perguntas', $idModelo) ?>',
        },
        columnDefs: [
            {
                className: 'text-end',
                targets: 0
            },
            {
                width: '100%',
                targets: 1
            },
            {
                className: 'text-center text-nowrap',
                orderable: false,
                searchable: false,
                targets: -1
            }
        ]
    });
    const tableRespostas = new DataTable('#table_respostas', {
        info: false,
        order: [],
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('modelos_de_testes_online_eneagrama.list_respostas', $idModelo) ?>',
        },
        columnDefs: [
            {
                width: '100%',
                targets: 0
            },
            {
                className: 'text-end',
                targets: 1
            },
        ]
    });

    window.addPergunta = () => {
        Alpine.store('saveMethod', 'add');
        $('#form_pergunta')[0].reset();
        clearErrors('#form_pergunta');
        modalPergunta.show('');
        $('#modal_pergunta .modal-title').text('Nova pergunta');
    };

    window.editPergunta = url => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                Alpine.store('saveMethod', 'update');
                $('#form_pergunta')[0].reset();
                clearErrors('#form_pergunta');
            },
            success: json => {
                fillForm('#form_pergunta', json);
                id_pergunta = json.id;
                $('#modal_pergunta .modal-title').text('Editar pergunta');
                modalPergunta.show(null);
            }
        });
    };

    window.editRespostas = () => {
        $.ajax({
            url: '<?= url_to('modelos_de_testes_online_eneagrama.edit_respostas', $idModelo) ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                $('#form_respostas')[0].reset();
                clearErrors('#form_respostas');
            },
            success: json => {
                fillForm('#form_respostas', json);
                json.forEach((field, index) => {
                    $(`#id_alternativa_${index + 1}`).val(field.id);
                    $(`#alternativa_${index + 1}`).val(field.alternativa);
                    $(`#peso_${index + 1}`).val(field.peso);
                });
                modalRespostas.show(null);
            }
        });
    };

    window.clearRespostas = () => {
        $('#form_respostas .alternativa').find('textarea, input[type="text"]').val('');
    }

    window.savePergunta = () => {
        if (!formValidate('#form_pergunta')) {
            return false;
        }
        let url, type;
        if (Alpine.store('saveMethod') === 'add') {
            url = '<?= url_to('modelos_de_testes_online_eneagrama.create_pergunta', $idModelo) ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('modelos_de_testes_online_eneagrama.update_pergunta', 0) ?>').replace('0', id_fonte);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_pergunta').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalPergunta.hide();
                    tablePerguntas.draw();
                }
            },
            error: event => {
                showErrors('#form_pergunta', event);
            }
        });
    };

    window.saveRespostas = () => {
        if (!formValidate('#form_aprovador')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('modelos_de_testes_online_eneagrama.save_respostas', $idModelo) ?>',
            type: 'POST',
            data: $('#form_respostas').serialize(),
            dataType: 'json',
            success: json => {
                toastSuccess(json?.message);
                modalRespostas.hide();
                tableRespostas.draw();
            },
            error: event => {
                showErrors('#form_respostas', event);
            }
        });
    };

    window.deletePergunta = (url, label) => {
        confirmDeletion('Deseja remover a pergunta "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tablePerguntas.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
