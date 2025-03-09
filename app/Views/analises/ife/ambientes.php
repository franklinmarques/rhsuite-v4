<?php

/**
 * @var int $idAnalise
 * @var string $nomeAnalise
 */

use App\Enums\AnaliseIfeAmbiente\StatusEnum;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['analises_ife' => 'Análises IFE'],
    'active' => 'Pontos Fortes X Pontos Fracos de "' . $nomeAnalise . '"',
]) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Análise de ambiente interno</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button class="btn btn-sm btn-primary" onclick="addAmbienteInterno()"><i class="fa fa-plus"></i>
                    Ambiente interno
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_ambientes" class="table align-middle table-striped table-sm mt-2 w-100">
                <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Data</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Descrição</th>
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
<div class="modal fade" id="modal_ambiente" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar ambiente interno</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_ambiente">
                    <div class="row row-cols-1">
                        <div class="col mb-3">
                            <label for="ponto_fraco_forte" class="form-label">Tipo de ponto</label>
                            <?= form_dropdown('status', StatusEnum::dropdown(), '', 'id="status", class="form-select" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col mb-3">
                            <label for="ponto_fraco_forte" class="form-label">Descrição</label>
                            <textarea class="form-control" name="ponto_fraco_forte" id="ponto_fraco_forte"
                                      rows="5" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row row-cols-3" x-data="{peso: null, impacto: null, resultado: null}"
                         x-effect="resultado = (peso !== null && impacto > 0 ? peso * impacto : null)">
                        <div class="col mb-3">
                            <label for="peso" class="form-label">Peso</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control text-end" name="peso" id="peso"
                                       aria-describedby="peso_addon" x-model="peso">
                                <span class="input-group-text" id="peso_addon">%</span>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col mb-3">
                            <label for="impacto" class="form-label">Impacto</label>
                            <select name="impacto" id="impacto" class="form-select text-end" x-model="impacto">
                                <option value="0">selecione...</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col mb-3">
                            <label for="resultado" class="form-label">Resultado</label>
                            <input type="text" class="form-control text-end" name="resultado" id="resultado" readonly
                                   x-model="resultado">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveAmbiente" onclick="saveAmbienteInterno()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    let save_method, id_ambiente = '';

    const modalAmbiente = new bootstrap.Modal('#modal_ambiente');

    Inputmask({regex: '([0-9][0-9]|[1][0][0])'}).mask(document.getElementById('peso'));

    const tableAnalisesIfe = new DataTable('#table_ambientes', {
        ajax: {
            url: '<?= url_to('analises_ife.ambientes.list', $idAnalise) ?>'
        },
        columnDefs: [
            {
                type: 'string',
                width: '50%',
                targets: [0, 3]
            },
            {
                className: 'text-center text-nowrap',
                targets: [1, 2]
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

    window.addAmbienteInterno = () => {
        save_method = 'add';
        $('#form_ambiente')[0].reset();
        clearErrors('#form_ambiente');
        modalAmbiente.show();
        $('#modal_ambiente .modal-title').text('Novo ambiente interno');
    };

    window.editAmbienteInterno = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_ambiente')[0].reset();
                clearErrors('#form_ambiente');
            },
            success: json => {
                fillForm('#form_ambiente', json);
                $('#peso').trigger('change');
                id_ambiente = json.id;
                $('#modal_ambiente .modal-title').text('Editar ambiente interno');
                modalAmbiente.show();
            }
        });
    };

    window.saveAmbienteInterno = () => {
        if (!formValidate('#form_ambiente')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('analises_ife.ambientes.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('analises_ife.ambientes.update', 0) ?>').replace('0', id_ambiente);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_ambiente').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveAmbiente').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalAmbiente.hide();
                tableAnalisesIfe.draw();
            },
            error: event => {
                showErrors('#form_ambiente', event);
            },
            complete: () => {
                $('#btnSaveAmbiente').text('Salvar');
            }
        });
    };

    window.deleteAmbienteInterno = (url, label) => {
        confirmDeletion('Deseja remover o ambiente interno "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableAnalisesIfe.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
