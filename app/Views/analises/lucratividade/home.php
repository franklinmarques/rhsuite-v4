<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Matriz de Lucratividade x Produtos x Clientes']) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Matriz de Lucratividade x Mercados x Clientes</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button class="btn btn-sm btn-primary" onclick="addAnaliseLucratividade()"><i class="fa fa-plus"></i>
                    Análise de lucratividade
                </button>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_pdf"><i
                            class="fa fa-exclamation-circle"></i> Sobre a análise
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_analises_lucratividade" class="table align-middle table-striped table-sm mt-2 w-100">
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
<div class="modal fade" id="modal_analise_lucratividade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar análise de lucratividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_analise_lucratividade" class="row row-cols-1">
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
                <button type="button" class="btn btn-success" id="btnSaveAnaliseLucratividade"
                        onclick="saveAnaliseLucratividade()">Salvar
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

    let save_method, id_analise_lucratividade = '';

    const modalAnaliseLucratividade = new bootstrap.Modal('#modal_analise_lucratividade');

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        altInput: true,
        static: true,
    });

    const tableAnalisesLucratividade = new DataTable('#table_analises_lucratividade', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('analises_lucratividade.list') ?>',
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

    window.addAnaliseLucratividade = () => {
        save_method = 'add';
        $('#form_analise_lucratividade')[0].reset();
        clearErrors('#form_analise_lucratividade');
        modalAnaliseLucratividade.show();
        $('#modal_analise_lucratividade .modal-title').text('Nova análise de lucratividade');
    };

    window.editAnaliseLucratividade = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_analise_lucratividade')[0].reset();
                clearErrors('#form_analise_lucratividade');
            },
            success: json => {
                fillForm('#form_analise_lucratividade', json);
                id_analise_lucratividade = json.id;
                $('#modal_analise_lucratividade .modal-title').text('Editar análise de lucratividade');
                modalAnaliseLucratividade.show();
            }
        });
    };

    window.saveAnaliseLucratividade = () => {
        if (!formValidate('#form_analise_lucratividade')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('analises_lucratividade.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('analises_lucratividade.update', 0) ?>').replace('0', id_analise_lucratividade);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_analise_lucratividade').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveAnaliseLucratividade').text('Salvando...');
            },
            success: json => {
                toastSuccess(json?.message);
                modalAnaliseLucratividade.hide();
                tableAnalisesLucratividade.draw();
            },
            error: event => {
                showErrors('#form_analise_lucratividade', event);
            },
            complete: () => {
                $('#btnSaveAnaliseLucratividade').text('Salvar');
            }
        });
    };

    window.deleteAnaliseLucratividade = (url, label) => {
        confirmDeletion('Deseja remover a análise de lucratividade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableAnalisesLucratividade.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
