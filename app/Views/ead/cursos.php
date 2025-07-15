<?php

use App\Enums\Usuario\TipoEnum;

/**
 * @var int $totalFilters
 */
?>
<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Treinamentos']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar treinamentos</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row justify-content-between">
                <div class="col">
                    <button class="btn btn-sm btn-primary" onclick="addCurso()">
                        <i class="fa fa-plus"></i><span class="d-none d-sm-inline"> Novo treinamento</span>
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
                            <?php if (session('tipo') === TipoEnum::ADMINISTRADOR->value): ?>
                                <div class="col col-md-auto mb-3">
                                    <label for="filtro_acesso" class="form-label">Acesso</label>
                                    <select id="filtro_acesso" name="acesso" class="form-select"
                                            form="form_filtro">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <?php if (session('tipo') === TipoEnum::EMPRESA->value): ?>
                                <div class="col col-md-auto mb-3">
                                    <label for="filtro_tipo" class="form-label">Tipo</label>
                                    <select id="filtro_tipo" name="tipo" class="form-select" form="form_filtro">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <div class="col mb-3">
                                <label for="filtro_categoria" class="form-label">Categoria</label>
                                <select id="filtro_categoria" name="categoria" class="form-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>
                            <div class="col mb-3">
                                <label for="filtro_area_conhecimento" class="form-label">Área de conhecimento</label>
                                <select id="filtro_area_conhecimento" name="area_conhecimento" class="form-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>
                        </div>
                        <div class="row justify-content-end">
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
            <div class="table-responsive">
                <table id="table_curso" class="table align-middle table-striped table-sm mt-3 w-100">
                    <thead>
                    <tr>
                        <th scope="col" class="text-end">#</th>
                        <th scope="col">Acesso</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Nome</th>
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
<div class="modal fade" id="modal_curso" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar curso</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_curso" class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" name="titulo" id="titulo" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="produzido_por" class="form-label">Produzido por</label>
                        <input type="text" class="form-control" name="produzido_por" id="produzido_por" required>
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
                        <label for="link" class="form-label">Link</label>
                        <input type="text" class="form-control" name="link" id="link" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="disciplina" class="form-label">Disciplina</label>
                        <input type="text" class="form-control" name="disciplina" id="disciplina" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="ano_serie" class="form-label">Ano/série</label>
                        <input type="text" class="form-control" name="ano_serie" id="ano_serie" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="tema_curricular" class="form-label">Tema curricular</label>
                        <input type="text" class="form-control" name="tema_curricular" id="tema_curricular" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="uso" class="form-label">Uso</label>
                        <input type="text" class="form-control" name="uso" id="uso" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="licenca" class="form-label">Licença</label>
                        <input type="text" class="form-control" name="licenca" id="licenca" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea type="text" class="form-control" name="descricao" id="descricao" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <?php if (request()->getUserAgent()->getPlatform() == 'Mac OS X'): ?>
                            <label for="tags" class="form-label">Tags <i>(separe os valores com vírgula ou
                                    RETURN)</i></label>
                        <?php else: ?>
                            <label for="tags" class="form-label">Tags <i>(separe os valores com vírgula ou
                                    ENTER)</i></label>
                        <?php endif; ?>
                        <textarea type="text" class="form-control" name="tags" id="tags" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveCurso" onclick="saveCurso()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let id_curso = '';

    const filtro = new SearchFilter('#btnFiltro', () => tableCurso.draw());

    const modalCurso = new bootstrap.Modal('#modal_curso');

    const tagify = new Tagify(document.getElementById('tags'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    const tableCurso = new DataTable('#table_curso', {
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('treinamentos.list') ?>',
            data: d => {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: ({dropdowns, data}) => {
                filtro.fillForm(dropdowns);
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
                name: 'acesso',
                className: 'text-center',
                visible: <?= session('tipo') === TipoEnum::ADMINISTRADOR->value ? 'true' : 'false' ?>,
                targets: 1
            },
            {
                name: 'tipo',
                className: 'text-center',
                visible: <?= session('tipo') === TipoEnum::EMPRESA->value ? 'true' : 'false' ?>,
                targets: 2
            },
            {
                type: 'string',
                name: 'nome',
                width: '100%',
                targets: 3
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

    window.addCurso = () => {
        id_curso = '';
        $('#form_curso')[0].reset();
        clearErrors('#form_curso');
        $('#modal_curso .modal-title').text('Novo treinamento');
        modalCurso.show(null);
    };

    window.editCurso = url => {
        ajaxEdit(url, '#form_curso', ({id, tipos, categorias}) => {
            $('#tipo').html($(tipos).html());
            $('#id_categoria').html($(categorias).html());
            id_curso = id;
            $('#modal_curso .modal-title').text('Editar treinamento');
            modalCurso.show(null);
        });
    };

    window.saveCurso = () => {
        ajaxSave(id_curso,
            '<?= url_to('treinamentos.update', 0) ?>',
            '<?= url_to('treinamentos.create') ?>',
            '#form_curso', () => {
                modalCurso.hide();
                tableCurso.draw();
            }
        );
    };

    window.deleteCurso = (url, label) => {
        ajaxDelete(url, 'Deseja remover o item "' + label + '"?', () => tableCurso.draw());
    };

</script>
<?= $this->endSection() ?>
