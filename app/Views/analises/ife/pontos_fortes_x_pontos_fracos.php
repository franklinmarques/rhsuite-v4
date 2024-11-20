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
                    <th scope="col">Pontos fortes/fracos</th>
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
                <form action="#" id="form_ambiente" class="row row-cols-1">
                    <div class="col mb-3">
                        <label for="ponto_fraco_forte" class="form-label">Tipo de ponto</label>
                        <?= form_dropdown('status', StatusEnum::dropdown(), '', 'id="status", class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="ponto_fraco_forte" class="form-label">Ponto fraco/forte a ser analisado</label>
                        <textarea class="form-control" name="ponto_fraco_forte" id="ponto_fraco_forte"
                                  rows="5"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="nome" class="form-label">ponto fraco/forte a ser analisado</label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="data" class="form-label w-100">Data</label>
                        <input type="text" class="form-control text-center flatpickr" name="data" id="data" required>
                        <div class="invalid-feedback"></div>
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

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        altInput: true,
        static: true,
    });

    const tableAnalisesIfe = new DataTable('#table_ambientes', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('analises_ife.ambientes.list', $idAnalise) ?>',
            type: 'POST'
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
        $('#modal_ambiente .modal-title').text('Novo tipo de ponto');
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
                id_ambiente = json.id;
                $('#modal_ambiente .modal-title').text('Editar tipo de ponto');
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
        confirmDeletion('Deseja remover o tipo de ponto "' + label + '"?', () => {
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
