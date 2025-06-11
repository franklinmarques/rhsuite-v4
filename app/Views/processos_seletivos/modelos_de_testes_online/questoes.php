<?php

/**
 * @var int $idModelo
 * @var string $modelo
 * @var string $tipo
 */

use App\Enums\RecrutamentoPergunta\TipoRespostaEnum;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['modelos_de_testes_online' => 'Modelos de Testes de Seleção'],
    'active' => 'Questões Objetivas'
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
        <div class="row-cols-auto mb-3">
            <button class="btn btn-sm btn-primary" onclick="addQuestao()">
                <i class="fa fa-plus"></i> Questão
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_questoes" class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">N&ordm;</th>
                    <th scope="col">Pergunta</th>
                    <th scope="col">Resposta</th>
                    <th scope="col">Peso</th>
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
<div class="modal fade" id="modal_questao" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Nova questão</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_questao">
                    <div class="row mb-3">
                        <label for="pergunta" class="form-label col-auto">Pergunta</label>
                        <div class="col">
                            <textarea class="form-control" name="pergunta" id="pergunta" rows="1" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="tipo_resposta" class="form-label col-auto">Tipo</label>
                        <div class="col-auto">
                            <?= form_dropdown('tipo_resposta', TipoRespostaEnum::dropdown(), $tipo, 'id="tipo_resposta" class="form-select" onchange="ativarCampos()" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <hr>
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
                <button type="button" class="btn btn-success" onclick="saveQuestao()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_questao = '';

    const modalQuestao = new bootstrap.Modal('#modal_questao');

    const tableQuestoes = new DataTable('#table_questoes', {
        info: false,
        order: [],
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        ajax: {
            url: '<?= url_to('modelos_de_testes_online_questoes.list', $idModelo) ?>'
        },
        columnDefs: [
            {
                className: 'text-end',
                targets: [0, 3]
            },
            {
                width: '50%',
                targets: [1, 2]
            },
            {
                className: 'text-center text-nowrap',
                orderable: false,
                searchable: false,
                targets: -1
            }
        ],
        rowsGroup: [0, 1, -1]
    });

    window.ativarCampos = () => {
        $('.alternativa textarea, .alternativa input').prop('disabled', ['<?= TipoRespostaEnum::ABERTA->value ?>', '<?= TipoRespostaEnum::NUMERICA->value ?>'].includes($('#tipo_resposta').val()));
    }

    window.addQuestao = () => {
        save_method = 'add';
        $('#form_questao')[0].reset();
        clearErrors('#form_questao');
        modalQuestao.show(null);
        $('#modal_questao .modal-title').text('Nova questão');
    };

    window.editQuestao = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_questao')[0].reset();
                clearErrors('#form_questao');
            },
            success: json => {
                fillForm('#form_questao', json);
                id_questao = json.id;
                json.alternativas.forEach((field, index) => {
                    $(`#id_alternativa_${index + 1}`).val(field.id);
                    $(`#alternativa_${index + 1}`).val(field.alternativa);
                    $(`#peso_${index + 1}`).val(field.peso);
                });
                ativarCampos();
                $('#modal_questao .modal-title').text('Editar questão');
                modalQuestao.show(null);
            }
        });
    };

    window.saveQuestao = () => {
        if (!formValidate('#form_questao')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('modelos_de_testes_online_questoes.create', $idModelo) ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('modelos_de_testes_online_questoes.update', 0) ?>').replace('0', id_questao);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_questao').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalQuestao.hide();
                    tableQuestoes.draw();
                }
            },
            error: event => {
                showErrors('#form_questao', event);
            }
        });
    };

    window.deleteQuestao = (url, label) => {
        confirmDeletion('Deseja remover a questão "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableQuestoes.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
