<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Análises Multicritérios']) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Análises concorrências - multicritérios</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button class="btn btn-sm btn-primary" onclick="addAnaliseMulticriterio()"><i class="fa fa-plus"></i>
                    Análise multicritério
                </button>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_pdf"><i
                            class="fa fa-exclamation-circle"></i> Sobre a análise
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_analises_multicriterios" class="table align-middle table-striped table-sm mt-2 w-100">
                <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Data</th>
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
<div class="modal fade" id="modal_analise_multicriterio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar análise multicritério</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_analise_multicriterio" class="row row-cols-1">
                    <div class="col mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="data" class="form-label w-100">Data</label>
                        <input type="text" class="form-control text-center flatpickr" name="data" id="data" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao" id="descricao" rows="5"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveAnaliseMulticriterio"
                        onclick="saveAnaliseMulticriterio()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_pdf" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Sobre esta análise</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <embed data="" type="application/pdf" width="100%" height="500">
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

    let save_method, id_analise_multicriterio = '';

    const modalAnaliseMulticriterio = new bootstrap.Modal('#modal_analise_multicriterio');

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        altInput: true,
        static: true,
    });

    const tableAnalisesMulticriterios = new DataTable('#table_analises_multicriterios', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('analises_multicriterios.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '100%',
                targets: 0
            },
            {
                type: 'date',
                className: 'text-center',
                targets: 1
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

    window.addAnaliseMulticriterio = () => {
        save_method = 'add';
        $('#form_analise_multicriterio')[0].reset();
        clearErrors('#form_analise_multicriterios');
        modalAnaliseMulticriterio.show();
        $('#modal_analise_multicriterio .modal-title').text('Nova análise multicritério');
    };

    window.editAnaliseMulticriterio = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_analise_multicriterio')[0].reset();
                clearErrors('#form_analise_multicriterio');
            },
            success: json => {
                fillForm('#form_analise_multicriterio', json);
                id_analise_multicriterio = json.id;
                $('#modal_analise_multicriterio .modal-title').text('Editar análise multicritério');
                modalAnaliseMulticriterio.show();
            }
        });
    };

    window.saveAnaliseMulticriterio = () => {
        if (!formValidate('#form_analise_multicriterio')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('analises_multicriterios.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('analises_multicriterios.update', 0) ?>').replace('0', id_analise_multicriterio);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_analise_multicriterio').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveAnaliseMulticriterio').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalAnaliseMulticriterio.hide();
                tableAnalisesMulticriterios.draw();
            },
            error: event => {
                showErrors('#form_analise_multicriterio', event);
            },
            complete: () => {
                $('#btnSaveAnaliseMulticriterio').text('Salvar');
            }
        });
    };

    window.deleteAnaliseMulticriterio = (url, label) => {
        confirmDeletion('Deseja remover a análise multicritério "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableAnalisesMulticriterios.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
