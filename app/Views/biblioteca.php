<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Biblioteca</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row-cols-auto mb-5">
                <button id="new_office" class="btn btn-sm btn-primary" onclick="addBiblioteca()"><i
                            class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalBiblioteca"></i> Nova
                    biblioteca
                </button>
            </div>
            <table id="table_biblioteca" class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col" class="text-end">#</th>
                    <th scope="col">Título</th>
                    <th scope="col">Categoria</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody class="table-group-divider"></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_biblioteca" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar biblioteca</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_biblioteca" class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="titulo" class="form-label">Título <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="titulo" id="titulo">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="produzido_por" class="form-label">Produzido por <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="produzido_por" id="produzido_por">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" aria-label="Default select example" name="tipo" id="tipo">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="id_categoria" class="form-label">Categoria</label>
                        <select class="form-select" aria-label="Default select example" name="id_categoria"
                                id="id_categoria">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="link" class="form-label">Link <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="link" id="link">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="disciplina" class="form-label">Disciplina <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="disciplina" id="disciplina">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="ano_serie" class="form-label">Ano/série <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="ano_serie" id="ano_serie">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="tema_curricular" class="form-label">Tema curricular <i
                                    class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="tema_curricular" id="tema_curricular">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="uso" class="form-label">Uso <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="uso" id="uso">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="licenca" class="form-label">Licença <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="licenca" id="licenca">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="descricao" class="form-label">Descrição <i class="text-danger">*</i></label>
                        <textarea type="text" class="form-control" name="descricao" id="descricao"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <?php if (request()->getUserAgent()->getPlatform() == 'Mac OS X'): ?>
                            <label for="tags" class="form-label">Tags <i>(separe os valores com vírgula ou RETURN)</i><i
                                        class="text-danger">*</i></label>
                        <?php else: ?>
                            <label for="tags" class="form-label">Tags <i>(separe os valores com vírgula ou ENTER)</i><i
                                        class="text-danger">*</i></label>
                        <?php endif; ?>
                        <textarea type="text" class="form-control" name="tags" id="tags"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveBiblioteca" onclick="saveBiblioteca()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_biblioteca = '';

    const modalBiblioteca = new bootstrap.Modal('#modal_biblioteca');

    const tagify = new Tagify(document.getElementById('tags'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    const tableBiblioteca = new DataTable('#table_biblioteca', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('biblioteca.list') ?>',
            type: 'POST'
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
                name: 'titulo',
                targets: 1
            },
            {
                name: 'disciplina',
                targets: 2
            },
            {
                type: 'string',
                width: '50%',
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

    window.addBiblioteca = () => {
        save_method = 'add';
        $('#form_biblioteca')[0].reset();
        $('#form_biblioteca [name="id"]').val('');
        clearErrors('#form_biblioteca');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalBiblioteca.show();
        $('#modal_biblioteca .modal-title').text('Nova biblioteca');
        $('#modal_biblioteca .combo_nivel1').hide();
    };

    window.editBiblioteca = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_biblioteca')[0].reset();
                clearErrors('#form_biblioteca');
                $('#form_biblioteca.form-group').removeClass('has-error');
                $('#form_biblioteca .help-block').empty();
            },
            success: json => {
                fillForm('#form_biblioteca', json);
                id_biblioteca = json.id;
                $('#modal_biblioteca .modal-title').text('Editar biblioteca');
                modalBiblioteca.show();
            }
        });
    };

    window.saveBiblioteca = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('biblioteca.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('biblioteca.update', 0) ?>').replace('0', id_biblioteca);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_biblioteca').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_biblioteca');
                $('#btnSaveBiblioteca').text('Salvando...').attr('disabled', true);
            },
            success: json => {
                toastSuccess(json.message);
                modalBiblioteca.hide();
                tableBiblioteca.draw();
            },
            error: event => {
                showErrors('#form_biblioteca', event);
            },
            complete: () => {
                $('#btnSaveBiblioteca').text('Salvar').attr('disabled', false);
            }
        });
    };

    window.deleteBiblioteca = (url, label) => {
        confirmDeletion('Deseja remover o item "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json.message);
                    tableBiblioteca.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
