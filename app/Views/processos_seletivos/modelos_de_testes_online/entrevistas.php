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
    'active' => 'Questões Dissertativas Para Entrevistas'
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
                    <th scope="col">Competência</th>
                    <th scope="col">Pergunta</th>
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
                        <div class="col">
                            <label for="cargo" class="form-label">Filtrar por cargo</label>
                            <select id="cargo" name="cargo" class="form-select" onchange="filtrarCompetencias()">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <label for="funcao" class="form-label">Filtrar por função</label>
                            <select id="funcao" name="funcao" class="form-select" onchange="filtrarCompetencias()">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label for="id_competencia" class="form-label">Filtrar por competência</label>
                            <select id="id_competencia" name="id_competencia" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <label for="competencia" class="form-label">Nome da competência</label>
                            <input type="text" class="form-control" name="competencia" id="competencia" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <hr>
                    <fieldset class="row pergunta mb-3">
                        <legend class="text-primary"><h6>Parte 1/4 - Situação</h6></legend>
                        <input type="hidden" value="" name="id[]"/>
                        <div class="col">
                            <label for="pergunta_1" class="form-label">
                                Exemplo de pergunta: Descreva brevemente uma situação real da sua vida
                                pessoal/profissional a qual você teve que lidar com a seguinte situação... (Complete a
                                pergunta a partir deste ponto expondo a situação onde a competência alvo a ser
                                identificada no candidato deveria ser colocada em prática).
                            </label>
                            <textarea id="pergunta_1" name="pergunta[]" class="form-control" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </fieldset>
                    <fieldset class="row pergunta mb-3">
                        <legend class="text-primary"><h6>Parte 2/4 - Tarefas</h6></legend>
                        <input type="hidden" value="" name="id[]"/>
                        <div class="col">
                            <label for="pergunta_2" class="form-label">
                                Exemplo de pergunta: Para a situação que você mencionou acima, descreva brevemente quais
                                foram as tarefas, atividades, posturas as quais você teve que assumir para resolver a
                                situação apresentada com sucesso pleno ou parcial.
                            </label>
                            <textarea id="pergunta_2" name="pergunta[]" class="form-control" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </fieldset>
                    <fieldset class="row pergunta mb-3">
                        <legend class="text-primary"><h6>Parte 3/4 - Ações</h6></legend>
                        <input type="hidden" value="" name="id[]"/>
                        <div class="col">
                            <label for="pergunta_3" class="form-label">
                                Exemplo de pergunta: Complementando as perguntas anteriores; descreva brevemente quais
                                foram as ações e atitudes as quais você desenvolveu, participou ou coordenou. Mencione
                                que tipos de dificuldades ou problemas eventualmente apareceram e como você os resolveu.
                            </label>
                            <textarea id="pergunta_3" name="pergunta[]" class="form-control" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </fieldset>
                    <fieldset class="row pergunta mb-3">
                        <legend class="text-primary"><h6>Parte 4/4 - Resultados</h6></legend>
                        <input type="hidden" value="" name="id[]"/>
                        <div class="col">
                            <label for="pergunta_4" class="form-label">
                                Exemplo de pergunta: Descreva brevemente os resultados que você alcançou; mesmo que não
                                tenham sido plenos ou apenas parciais. Com base nesta experiência, cite o que você teria
                                feito de diferente e o porquê desta mudança; cite o que aprendeu com a experiência desta
                                situação.
                            </label>
                            <textarea id="pergunta_4" name="pergunta[]" class="form-control" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </fieldset>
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
        ajax: {
            url: '<?= url_to('modelos_de_testes_online_entrevistas.list', $idModelo) ?>'
        },
        columnDefs: [
            {
                className: 'text-end',
                targets: 0
            },
            {
                width: '100%',
                targets: 2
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

    window.addQuestao = () => {
        $.ajax({
            url: '<?= url_to('modelos_de_testes_online_entrevistas.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_questao')[0].reset();
                clearErrors('#form_questao');
            },
            success: json => {
                id_questao = null;
                $('#cargo').html($(json.cargos).html());
                $('#modal_questao .modal-title').text('Nova questão');
                modalQuestao.show(null);
            }
        });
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
                $('#modal_questao .modal-title').text('Editar questão');
                modalQuestao.show(null);
            }
        });
    };

    window.filtrarCompetencias = () => {
        $.ajax({
            url: '<?= url_to('modelos_de_testes_online_entrevistas.competencias') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                cargo: $('#cargo').val(),
                funcao: $('#funcao').val(),
                competencia: $('#id_competencia').val()
            },
            success: json => {
                $('#cargo').html($(json.cargos).html());
                $('#funcao').html($(json.funcoes).html());
                $('#id_competencia').html($(json.competencias).html());
                $('#competencia').val(json.competencia);
            }
        });
    };

    window.saveQuestao = () => {
        if (!formValidate('#form_questao')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('modelos_de_testes_online_entrevistas.create', $idModelo) ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('modelos_de_testes_online_entrevistas.update', 0) ?>').replace('0', id_questao);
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
