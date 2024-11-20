<?php

/**
 * @var array $dias
 * @var array $meses
 */

use App\Cells\FileinputCell;

?>
<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    #busca .btn-check:checked + label.btn {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Scheduler de Atividades']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Scheduler de atividades recorrentes</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <form id="busca" action="#" class="form-horizontal" autocomplete="off">
            <div class="btn-toolbar mb-3" role="toolbar" aria-label="Atividades mensais">
                <label class="col-sm-3 col-form-label">Atividades recorrentes mensais</label>
                <div class="btn-group btn-group-sm me-2" role="group" aria-label="Meses">
                    <?php foreach (['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'] as $k => $v): ?>
                        <?php $v = str_pad($k + 1, 2, '0', STR_PAD_LEFT); ?>
                        <?= form_checkbox('mes[]', $v, in_array($v, $meses), 'class="btn-check mes" id="mes' . ($k + 1) . '"') ?>
                        <label class="btn btn-outline-secondary" for="mes<?= $k + 1 ?>"><?= $v ?></label>
                    <?php endforeach; ?>
                    <button type="button" class="btn-check" id="limpar_meses"></button>
                    <label class="btn btn-secondary" for="limpar_meses">Limpar</label>
                </div>
            </div>
            <div class="btn-toolbar flex mb-3" role="toolbar" aria-label="Atividades diárias">
                <label class="col-sm-3 col-form-label">Atividades recorrentes diárias</label>
                <div class="btn-group btn-group-sm me-2" role="group" aria-label="Dias">
                    <?php for ($i = 1; $i <= 31; $i++): ?>
                        <?php $v = str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                        <?= form_checkbox('dia[]', $v, in_array($v, $dias), 'class="btn-check dia" id="dia' . $i . '"') ?>
                        <label class="btn btn-outline-secondary" for="dia<?= $i ?>"><?= $v ?></label>
                    <?php endfor; ?>
                    <button type="button" class="btn-check" id="limpar_dias"></button>
                    <label class="btn btn-secondary" for="limpar_dias">Limpar</label>
                </div>
            </div>
        </form>
        <hr>
        <div class="row-cols-auto mb-5">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addAtividade()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modal_atividade"></i> Atividade
            </button>
            <a class="btn btn-sm btn-primary" href="<?= url_to('empresas.new') ?>">
                <i class="fa fa-print"></i> Imprimir atividade
            </a>
        </div>
        <div class="table-responsive">
            <table id="table_atividades" class="table table-striped table-sm align-middle mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col" class="text-end">#</th>
                    <th scope="col" class="text-end">Dia</th>
                    <th scope="col" class="text-center">Mês</th>
                    <th scope="col">Atividade</th>
                    <th scope="col">Objetivos</th>
                    <th scope="col" class="text-center">Data limite</th>
                    <th scope="col">Envolvido(s)</th>
                    <th scope="col">Observações</th>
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
<div class="modal fade" id="modal_atividade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Nova atividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_atividade" class="row">
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="atividade" class="form-label">Atividade</label>
                        <textarea class="form-control" name="atividade" id="atividade" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="objetivos" class="form-label">Objetivos</label>
                        <textarea class="form-control" name="objetivos" id="objetivos"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_limite" class="form-label">Data limite</label>
                        <input type="text" class="form-control" name="data_limite" id="data_limite">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="envolvidos" class="form-label">Envolvidos</label>
                        <textarea class="form-control" name="envolvidos" id="envolvidos"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-lg-6 mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control" name="observacoes" id="observacoes"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_1" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            1</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_1', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_2" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            2</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_2', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="documento_3" class="col-sm-2 col-form-label d-flex justify-content-end">Documento
                            3</label>
                        <div class="col-sm-10">
                            <?= view_cell(FileinputCell::class, ['name' => 'documento_3', 'type' => 'file', 'accept' => '.pdf']); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveCargo" onclick="saveAtividade()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_documentos" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar função</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button id="documento_1_tab" data-bs-toggle="tab" data-bs-target="#documento_1" type="button"
                                role="tab" aria-controls="home-tab-pane" aria-selected="true" class="nav-link active">
                            Documento 1
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="documento_2_tab" data-bs-toggle="tab" data-bs-target="#documento_2" type="button"
                                role="tab" aria-controls="profile-tab-pane" aria-selected="false" class="nav-link">
                            Documento 2
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="documento_3_tab" data-bs-toggle="tab" data-bs-target="#documento_3" type="button"
                                role="tab" aria-controls="contact-tab-pane" aria-selected="false" class="nav-link">
                            Documento 3
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div id="documento_1" role="tabpanel" aria-labelledby="documento_1_tab" tabindex="0"
                         class="tab-pane fade show active">
                        <iframe id="iframe_documento_2" src="" width="100%" height="450px" allowfullscreen></iframe>
                    </div>
                    <div id="documento_2" role="tabpanel" aria-labelledby="documento_2_tab" tabindex="0"
                         class="tab-pane fade">
                        <iframe id="iframe_documento_2" src="" width="100%" height="450px" allowfullscreen></iframe>
                    </div>
                    <div id="documento_3" role="tabpanel" aria-labelledby="documento_3_tab" tabindex="0"
                         class="tab-pane fade">
                        <iframe id="iframe_documento_2" src="" width="100%" height="450px" allowfullscreen></iframe>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_atividade = '';

    const modalAtividade = new bootstrap.Modal('#modal_atividade');
    const modalDocumentos = new bootstrap.Modal('#modal_documentos');

    const tableAtividades = new DataTable('#table_atividades', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('scheduler_de_atividades.list') ?>',
            type: 'POST',
            data: d => {
                d.dias = Array.from(document.getElementsByClassName('dia')).filter(el => el.checked).map(el => el.value);
                d.meses = Array.from(document.getElementsByClassName('mes')).filter(el => el.checked).map(el => el.value);
                return d;
            },
        },
        columnDefs: [
            {
                name: 'id',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                width: '5%',
                className: 'text-end pe-4',
                targets: 0
            },
            {
                name: 'dia',
                className: 'text-end',
                targets: 1
            },
            {
                className: 'text-center',
                targets: [2, 5]
            },
            {
                width: '25%',
                targets: [3, 4, 6, 7]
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

    $('#busca .btn').on('click', function (el) {
        if (el.currentTarget.htmlFor === 'limpar_meses') {
            document.querySelectorAll('.mes').forEach(e => e.checked = false);
        } else if (el.currentTarget.htmlFor === 'limpar_dias') {
            document.querySelectorAll('.dia').forEach(e => e.checked = false);
        }
        setTimeout(function () {
            $('#btnAdd').prop('disabled', $('#busca .btn.active').length === 0);
            const dias = Array.from(document.getElementsByClassName('dia')).filter(el => el.checked).map(el => el.value);
            const meses = Array.from(document.getElementsByClassName('mes')).filter(el => el.checked).map(el => el.value);
            let q = {};
            if (dias.length > 0) {
                q['dias'] = dias.join(',');
            }
            if (meses.length > 0) {
                q['meses'] = meses.join(',');
            }
            const new_url = encodeURI('<?= url_to('scheduler_de_atividades') ?>' + (Object.keys(q).length > 0 ? '?' + $.param(q) : ''));
            history.replaceState({}, null, new_url);
            tableAtividades.draw();
        });
    });

    window.addAtividade = () => {
        save_method = 'add';
        $('#form_atividade')[0].reset();
        clearErrors('#form_atividade');
        modalAtividade.show();
        $('#modal_atividade .modal-title').text('Nova atividade');
    };

    window.editAtividade = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_atividade')[0].reset();
                clearErrors('#form_atividade');
            },
            success: json => {
                fillForm('#form_atividade', json);
                id_atividade = json.id;
                $('#modal_atividade .modal-title').text('Editar atividade');
                modalAtividade.show('');
            }
        });
    };

    window.visualizarDocumentos = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: json => {
                $('#documento_1').attr('src', json?.documento_1);
                $('#documento_2').attr('src', json?.documento_2);
                $('#documento_3').attr('src', json?.documento_3);
                // POG para renderização de conteúdo no iframe em abas dentro da modal
                $('#modal_processo .nav-tabs li:eq(2) a').tab('show');
                $('#modal_processo .nav-tabs li:eq(1) a').tab('show');
                $('#modal_processo .nav-tabs li:eq(0) a').tab('show');
                modalDocumentos.show('');
            }
        });
    }

    window.deleteAtividade = (url, label) => {
        confirmDeletion('Deseja excluir a atividade "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableAtividades.draw();
                }
            });
        })
    };
</script>
<?= $this->endSection() ?>
