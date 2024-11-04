<?php
/**
 * @var array $tipos
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Modelos de Testes de Seleção']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Modelos de Testes de Seleção</span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addTeste()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalTeste"></i> Teste
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_testes"
                   class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col" nowrap>Tipo</th>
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
<div class="modal fade" id="modal_teste" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar teste</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_teste" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tipo" class="form-label">Tipo <i class="text-danger">*</i></label>
                        <?= form_dropdown('tipo', $tipos, '', 'id="tipos" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="observacoes" class="form-label">Observações <i class="text-danger">*</i></label>
                        <textarea class="form-control" name="observacoes" id="observacoes" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="P" name="perguntas" id="perguntas">
                            <label class="form-check-label" for="perguntas">
                                Permitir a exibição de perguntas em ordem aleatória
                            </label>
                        </div>
                        <div class="invalid-feedback"></div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="A" name="alternativas"
                                   id="alternativas">
                            <label class="form-check-label" for="alternativas">
                                Permitir a exibição de alternativas em ordem aleatória
                            </label>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveTeste" onclick="saveTeste()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_teste = '';

    const modalTeste = new bootstrap.Modal('#modal_teste');

    const tableTestes = new DataTable('#table_testes', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('processos_seletivos.modelos_de_teste.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '50%',
                targets: [0, 1]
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

    window.addTeste = () => {
        save_method = 'add';
        $('#form_teste')[0].reset();
        clearErrors('#form_teste');
        modalTeste.show();
        $('#modal_teste .modal-title').text('Novo teste');
    };

    window.editTeste = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_teste')[0].reset();
                clearErrors('#form_teste');
            },
            success: json => {
                fillForm('#form_teste', json);
                id_teste = json.id;
                $('#modal_teste .modal-title').text('Editar teste');
                modalTeste.show();
            }
        });
    };

    window.saveTeste = () => {
        if (!formValidate('#form_teste')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('processos_seletivos.modelos_de_teste.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('processos_seletivos.modelos_de_teste.update', 0) ?>').replace('0', id_teste);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_teste').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveTeste').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalTeste.hide();
                    tableTestes.draw();
                }
            },
            error: event => {
                showErrors('#form_teste', event);
            },
            complete: () => {
                $('#btnSaveTeste').text('Salvar');
            }
        });
    };

    window.deleteTeste = (url, label) => {
        confirmDeletion('Deseja remover o teste "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableTestes.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
