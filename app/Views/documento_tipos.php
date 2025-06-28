<?php
/**
 * @var string[] $categorias
 * @var int $totalFilters
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Tipos de Documentos']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Tipos de Documentos</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row-cols-auto mb-3">
                <div class="row justify-content-between">
                    <div class="col">
                        <button id="new_office" class="btn btn-sm btn-primary" onclick="addDocumentoTipo()">
                            <i class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalDocumentoTipo"></i> Novo
                            tipo de documento
                        </button>
                    </div>
                    <div class="col-auto">
                        <button id="btnFiltro" class="btn btn-sm btn-secondary" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFiltro" aria-expanded="false"
                                aria-controls="collapseFiltro" title="Exibir filtros">
                            <i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Filtros</span>
                            <?php if ($totalFilters): ?>
                                <span class="badge rounded-pill text-bg-warning"><?= $totalFilters ?></span>
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
                <div class="collapse mt-3" id="collapseFiltro">
                    <form id="form_filtro">
                        <div class="card card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="categoria"
                                               id="filtro_categoria" value="" checked>
                                        <label class="form-check-label" for="filtro_categoria">Todas as
                                            categorias</label>
                                    </div>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="categoria"
                                                   id="filtro_categoria_<?= strtolower($categoria) ?>"
                                                   value="<?= $categoria ?>">
                                            <label class="form-check-label"
                                                   for="filtro_categoria_<?= strtolower($categoria) ?>"><?= $categoria ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="col-auto">
                                    <button type="reset" class="btn btn-sm btn-secondary" id="btnLimparFiltros">
                                        <i class="fa fa-eraser"></i> Limpar filtros
                                    </button>
                                    <button type="submit" class="btn btn-sm btn-default" id="btnFiltrarResultados">
                                        <i class="fa fa-filter"></i> Filtrar resultados
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table_documento_tipos" class="table table-striped table-sm mt-4 w-100">
                    <thead>
                    <tr>
                        <th scope="col" class="text-end">#</th>
                        <th scope="col" class="text-center">Categoria</th>
                        <th scope="col">Descrição</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider align-top"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_documento_tipo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Adicionar tipo de documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_documento_tipo" class="row">
                    <div class="col-12 mb-3">
                        <label for="categoria" class="form-label">Tipo de categoria</label><br>
                        <?php foreach ($categorias as $id_categoria => $categoria): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="categoria"
                                       id="categoria_<?= $id_categoria ?>" value="<?= $id_categoria ?>">
                                <label class="form-check-label"
                                       for="categoria_<?= $id_categoria ?>"><?= $categoria ?></label>
                            </div>
                        <?php endforeach; ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <input type="text" class="form-control" name="descricao" id="descricao" required
                               maxlength="200">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDocumentoTipo" onclick="saveDocumentoTipo()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_documentoTipo = '';

    const filtro = new SearchFilter('#btnFiltro', () => tableDocumentoTipo.draw());

    const modalDocumentoTipo = new bootstrap.Modal('#modal_documento_tipo');

    const tableDocumentoTipo = new DataTable('#table_documento_tipos', {
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('tipos_de_documentos.list') ?>',
            data: d => {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: ({filtroCategoria, data}) => {
                filtro.fillForm(filtroCategoria);
                return data;
            }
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
                name: 'categoria',
                width: '15%',
                className: 'text-center',
                targets: 1
            },
            {
                name: 'descricao',
                width: '85%',
                targets: 2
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

    window.addDocumentoTipo = () => {
        id_documentoTipo = '';
        $('#form_documento_tipo')[0].reset();
        clearErrors('#form_documento_tipo');
        $('#modal_documento_tipo .modal-title').text('Novo tipo de documento');
        modalDocumentoTipo.show(null);
    };

    window.editDocumentoTipo = (url) => {
        ajaxEdit(url, '#form_documento_tipo', json => {
            id_documentoTipo = json.id;
            $('#modal_documento_tipo .modal-title').text('Editar tipo de documento');
            modalDocumentoTipo.show(null);
        });
    };

    window.saveDocumentoTipo = () => {
        ajaxSave(id_documentoTipo,
            '<?= url_to('tipos_de_documentos.update', 0) ?>',
            '<?= url_to('tipos_de_documentos.create') ?>',
            '#form_documento_tipo', () => {
                modalDocumentoTipo.hide();
                tableDocumentoTipo.draw();
            }
        );
    };

    window.deleteDocumentoTipo = (url, label) => {
        ajaxDelete(url, 'Deseja remover o item "' + label + '"?', () => tableDocumentoTipo.draw());
    };

</script>
<?= $this->endSection() ?>
