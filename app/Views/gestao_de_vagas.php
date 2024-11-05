<?php
/**
 * @var array $estados
 * @var array $escolaridades
 * @var array $tiposDeVinculo
 * @var array $status
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    #codigo {
        cursor: not-allowed;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Gestão de Vagas']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciamento de vagas </span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addVaga()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalVaga"></i> Vaga
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_vagas"
                   class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">Cód.</th>
                    <th scope="col" class="text-center">N&ordm; da Requisição</th>
                    <th scope="col">Status</th>
                    <th scope="col">Data de abertura</th>
                    <th scope="col">Cargo/Função</th>
                    <th scope="col">Qtde. vagas</th>
                    <th scope="col">Cidade</th>
                    <th scope="col">Bairro</th>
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
<div class="modal fade" id="modal_vaga" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar Vaga</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_vaga" class="row">
                    <div class="col-4 mb-3">
                        <label for="codigo" class="form-label">Código <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="codigo" id="codigo" required readonly>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="status" class="form-label">Status <i class="text-danger">*</i></label>
                        <?= form_dropdown('status', $status, '', 'id="status" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="id_requisicao_pessoal" class="form-label">Requisição de Pessoal <i
                                    class="text-danger">*</i></label>
                        <select class="form-select" name="id_requisicao_pessoal" id="id_requisicao_pessoal" required>
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="id_cargo" class="form-label">Cargo</label>
                        <select class="form-select" name="id_cargo" id="id_cargo" onchange="searchFuncoes()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="id_funcao" class="form-label">Função</label>
                        <select class="form-select" name="id_funcao" id="id_funcao">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="cargo_funcao_alternativo" class="form-label">Cargo/função alternativos</label>
                        <input type="text" class="form-control" name="cargo_funcao_alternativo"
                               id="cargo_funcao_alternativo">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="formacao_minima" class="form-label">Formação mínima</label>
                        <?= form_dropdown('formacao_minima', $escolaridades, '', 'id="formacao_minima" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="mensagem" class="form-label">Formação específica mínima</label>
                        <textarea class="form-control" name="formacao_especifica_minima" id="mensagem"
                                  rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="perfil_profissional_desejado" class="form-label">Perfil profissional
                            desejado</label>
                        <textarea class="form-control" name="perfil_profissional_desejado"
                                  id="perfil_profissional_desejado" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-3">
                        <label for="quantidade" class="form-label">Qtde. vagas <i
                                    class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="quantidade" id="quantidade" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-3">
                        <label for="estado_vaga" class="form-label">Estado da vaga</label>
                        <?= form_dropdown('estado_vaga', $estados, '', 'id="estado_vaga" class="form-select" onchange="searchCidades()"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="cidade_vaga" class="form-label">Cidade da vaga</label>
                        <select class="form-select" name="cidade_vaga" id="cidade_vaga">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="bairro_vaga" class="form-label">Bairro da vaga</label>
                        <input type="text" class="form-control" name="bairro_vaga" id="bairro_vaga">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-3">
                        <label for="tipo_vinculo" class="form-label">Tipo de vínculo <i
                                    class="text-danger">*</i></label>
                        <?= form_dropdown('tipo_vinculo', $tiposDeVinculo, '', 'id="tipo_vinculo" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-3">
                        <label for="remuneracao" class="form-label">Remuneração <i class="text-danger">*</i></label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input name="remuneracao" id="remuneracao" type="text" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="beneficios" class="form-label">Benefícios</label>
                        <textarea class="form-control" name="beneficios" id="beneficios" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="horario_trabalho" class="form-label">Horário de trabalho</label>
                        <textarea class="form-control" name="horario_trabalho" id="horario_trabalho"
                                  rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="contato_selecionador" class="form-label">Contato do selecionador</label>
                        <textarea class="form-control" name="contato_selecionador" id="contato_selecionador"
                                  rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveVaga"
                        onclick="saveVaga()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, codigo = '';

    const modalVaga = new bootstrap.Modal('#modal_vaga');

    const tableVagas = new DataTable('#table_vagas', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('gestao_de_vagas.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                className: 'text-center',
                targets: [2, 3]
            },
            {
                type: 'string',
                className: 'text-end',
                targets: [0, 1, 5]
            },
            {
                type: 'string',
                width: '34%',
                targets: 4
            },
            {
                type: 'string',
                width: '33%',
                targets: [6, 7]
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

    window.addVaga = () => {
        $.ajax({
            url: '<?= url_to('gestao_de_vagas.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_vaga')[0].reset();
                clearErrors('#form_vaga');
            },
            success: json => {
                fillForm('#form_vaga', json);
                $('#id_requisicao_pessoal').html($(json?.requisicoes_pessoal).html());
                $('#id_cargo').html($(json?.cargos).html());
                $('#id_funcao').html($(json?.funcoes).html());
                $('#cidade_vaga').html($(json?.cidades).html());
                codigo = json.codigo;
                $('#modal_vaga .modal-title').text('Nova vaga');
                modalVaga.show();
            }
        });
    };

    window.editVaga = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_vaga')[0].reset();
                clearErrors('#form_vaga');
            },
            success: json => {
                fillForm('#form_vaga', json);
                $('#id_requisicao_pessoal').html($(json?.requisicoes_pessoal).html());
                $('#id_cargo').html($(json?.cargos).html());
                $('#id_funcao').html($(json?.funcoes).html());
                $('#cidade_vaga').html($(json?.cidades).html());
                codigo = json.codigo;
                $('#modal_vaga .modal-title').text('Editar vaga');
                modalVaga.show();
            }
        });
    };

    window.searchFuncoes = () => {
        $.ajax({
            url: '<?= url_to('gestao_de_vagas.search_funcoes') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                id_cargo: $('#id_cargo').val()
            },
            success: json => {
                $('#id_funcao').html($(json?.funcoes).html());
            }
        });
    };

    window.searchCidades = () => {
        $.ajax({
            url: '<?= url_to('gestao_de_vagas.search_cidades') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                uf: $('#estado_vaga').val()
            },
            success: json => {
                $('#cidade_vaga').html($(json?.cidades).html());
            }
        });
    };

    window.saveVaga = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('gestao_de_vagas.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('gestao_de_vagas.update', 0) ?>').replace('0', codigo);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_vaga').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_vaga');
                $('#btnSaveVaga').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalVaga.hide();
                    tableVagas.draw();
                }
            },
            error: event => {
                showErrors('#form_vaga', event);
            },
            complete: () => {
                $('#btnSaveVaga').text('Salvar');
            }
        });
    };

    window.deleteVaga = (url, label) => {
        confirmDeletion('Deseja remover a vaga com código "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableVagas.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
