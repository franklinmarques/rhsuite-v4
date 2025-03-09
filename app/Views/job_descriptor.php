<?php
/**
 * @var string $totalFilters
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar Descritivos de Cargo/Função</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <div class="row justify-content-between">
                <div class="col">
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
                <form id="form_filtro" action="<?= url_to('job_descriptor.filters') ?>">
                    <div class="card card-body">
                        <div class="row row-cols-3 mb-3">
                            <div class="col">
                                <label for="filtro_cargo" class="form-label">Cargo</label>
                                <select id="filtro_cargo" name="cargo" class="form-select" form="form_filtro">
                                    <option value="">Todos</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="filtro_funcao" class="form-label">Função</label>
                                <select id="filtro_funcao" name="funcao" class="form-select" form="form_filtro">
                                    <option value="">Todas</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="filtro_versao" class="form-label">Versão</label>
                                <select id="filtro_versao" name="versao" class="form-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col align-content-end mb-3">
                                <button type="reset" class="btn btn-sm btn-secondary" id="btnLimparFiltros">
                                    <i class="fa fa-eraser"></i> Limpar filtros
                                </button>
                                <button type="submit" class="btn btn-sm btn-default float-end"
                                        id="btnFiltrarResultados">
                                    <i class="fa fa-filter"></i> Filtrar resultados
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_job_descriptor"
                   class="table align-middle table-bordered table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary" data-dt-order="disable">
                    <th class="text-center" colspan="4">Cargo/Função</th>
                    <th class="text-center" colspan="2">Candidato</th>
                </tr>
                <tr>
                    <th scope="col">Cargo</th>
                    <th scope="col">Função</th>
                    <th scope="col">CBO</th>
                    <th scope="col" class="text-center">Ação</th>
                    <th scope="col">Versão</th>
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
<div class="modal fade" id="modal_versao" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Nova versão de cargo/função</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_versao">
                    <div class="row align-items-end">
                        <div class="col-6 mb-3">
                            <label for="versao" class="form-label">Versão</label>
                            <input type="text" class="form-control" name="versao" id="versao" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col mb-3">
                            <div class="form-check">
                                <input name="versao_homologada" class="form-check-input" type="checkbox" value="1"
                                       id="versao_homologada">
                                <label class="form-check-label" for="versao_homologada">
                                    Versão homologada
                                </label>
                            </div>
                        </div>
                        <div class="col-auto mb-3">
                            <button type="button" class="btn btn-success" id="btnSaveVersao" onclick="saveVersao()">
                                Salvar
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row align-items-end mb-3">
                        <div class="col-6">
                            <label for="cargo_referencia" class="form-label">Cargo de referência</label>
                            <select name="cargo_referencia" id="cargo_referencia" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="funcao_referencia" class="form-label">Função de referência</label>
                            <select name="funcao_referencia" id="funcao_referencia" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="versao_referencia" class="form-label">Versão de referência</label>
                            <select name="versao_referencia" id="versao_referencia" class="form-select">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-sm btn-secondary">Copiar estrutura</button>
                            <button type="button" class="btn btn-sm btn-secondary">Copiar estrutura e conteúdo</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12 col-md">
                            <div class="form-check">
                                <input name="sumario" id="sumario" class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="sumario">
                                    Descrição sumária
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="formacao_experiencia" id="formacao_experiencia" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="formacao_experiencia">
                                    Formação e experiência
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="condicoes_gerais_exercicio" id="condicoes_gerais_exercicio"
                                       class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="condicoes_gerais_exercicio">
                                    Condições gerais de exercício
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="codigo_internacional_ciuo88" id="codigo_internacional_ciuo88"
                                       class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="codigo_internacional_ciuo88">
                                    Código Internacional CIUO88
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="notas" id="notas" class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="notas">
                                    Notas
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="recursos_trabalho" id="recursos_trabalho" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="recursos_trabalho">
                                    Recursos de trabalho
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="atividades" id="atividades" class="form-check-input" type="checkbox"
                                       value="1">
                                <label class="form-check-label" for="atividades">
                                    Atribuições e atividades
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="responsabilidades" id="responsabilidades" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="responsabilidades">
                                    Responsabilidades
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="conhecimentos_habilidades" id="conhecimentos_habilidades"
                                       class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="conhecimentos_habilidades">
                                    Conhecimentos e habilidades
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="habilidades_basicas" id="habilidades_basicas" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="habilidades_basicas">
                                    Conhecimentos e habilidades - Básicas
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="habilidades_intermediarias" id="habilidades_intermediarias"
                                       class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="habilidades_intermediarias">
                                    Conhecimentos e habilidades - Intermediárias
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="habilidades_avancadas" id="habilidades_avancadas" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="habilidades_avancadas">
                                    Conhecimentos e habilidades - Avançadas
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="ambiente_trabalho" id="ambiente_trabalho" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="ambiente_trabalho">
                                    Especificações gerais - Ambiente de trabalho
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md">
                            <div class="form-check">
                                <input name="condicoes_trabalho" id="condicoes_trabalho" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="condicoes_trabalho">
                                    Especificações gerais - Condições de trabalho
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="esforcos_fisicos" id="esforcos_fisicos" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="esforcos_fisicos">
                                    Especificações gerais - Esforços físicos
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="grau_autonomia" id="grau_autonomia" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="grau_autonomia">
                                    Especificações gerais - Grau de autonomia
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="grau_complexidade" id="grau_complexidade" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="grau_complexidade">
                                    Especificações gerais - Grau de complexidade
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="grau_iniciativa" id="grau_iniciativa" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="grau_iniciativa">
                                    Especificações gerais - Grau de iniciativa
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="competencias_tecnicas" id="competencias_tecnicas" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="competencias_tecnicas">
                                    Competências Técnicas
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="competencias_comportamentais" id="competencias_comportamentais"
                                       class="form-check-input" type="checkbox" value="1">
                                <label class="form-check-label" for="competencias_comportamentais">
                                    Competências Comportamentais
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="tempo_experiencia" id="tempo_experiencia" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="tempo_experiencia">
                                    Tempo de experiência no cargo/função
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="formacao_minima" id="formacao_minima" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="formacao_minima">
                                    Formação/escolaridade mínima
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="formacao_plena" id="formacao_plena" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="formacao_plena">
                                    Formação/escolaridade para exercício pleno
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="esforcos_mentais" id="esforcos_mentais" class="form-check-input"
                                       type="checkbox" value="1">
                                <label class="form-check-label" for="esforcos_mentais">
                                    Esforços mentais
                                </label>
                            </div>
                            <div class="form-check">
                                <input name="grau_pressao" id="grau_pressao" class="form-check-input" type="checkbox"
                                       value="1">
                                <label class="form-check-label" for="grau_pressao">
                                    Grau de pressão/estresse
                                </label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <fieldset>
                        <legend>Descritivos personalizados para esta versão de cargo/função</legend>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="mb-3">
                                <label for="campo_livre<?= $i ?>" class="form-label">Descritivo nº<?= $i ?></label>
                                <input name="campo_livre<?= $i ?>" id="campo_livre<?= $i ?>" class="form-control"
                                       type="text">
                            </div>
                        <?php endfor; ?>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_respondentes" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Gerenciar colaboradores respondentes</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row row-cols-2 align-items-end mb-3">
                    <div class="col">
                        <label for="departamento" class="form-label">Filtrar por departamento</label>
                        <select name="departamento" id="departamento" class="form-select">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col">
                        <label for="area" class="form-label">Filtrar por área</label>
                        <select name="area" id="area" class="form-select">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col">
                        <label for="setor" class="form-label">Filtrar por setor</label>
                        <select name="setor" id="setor" class="form-select">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col text-end">
                        <button type="button" class="btn btn-success" id="btnSaveRespondentes"
                                onclick="saveRespondentes()">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div>
                <form action="#" id="form_respondentes" class="form-horizontal">
                    <div class="form-body">
                        <input type="hidden" value="" name="id_descritor"/>
                        <div class="col">
                            <label for="respondentes"></label>
                            <select name="id_usuario[]" id="respondentes" size="10" class="form-select demo2"
                                    multiple></select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_descritor = '';

    const modalVersao = new bootstrap.Modal('#modal_versao');
    const modalRespondentes = new bootstrap.Modal('#modal_respondentes');

    const filtro = new SearchFilter('#btnFiltro', () => tableJobDescriptor.draw());

    let demo2 = $('.demo2').bootstrapDualListbox({
        filterPlaceHolder: 'Filtrar',
        moveOnSelect: false,
        preserveSelectionOnMove: 'moved',
        nonSelectedListLabel: 'Colaboradores disponíveis',
        selectedListLabel: 'Colaboradores selecionados',
        helperSelectNamePostfix: false,
        selectorMinimalHeight: 172,
        infoText: false
    });

    const tableJobDescriptor = new DataTable('#table_job_descriptor', {
        iDisplayLength: 500,
        lengthMenu: [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
        order: [[0, 'asc'], [1, 'asc'], [2, 'asc'], [4, 'asc']],
        ajax: {
            url: '<?= url_to('job_descriptor.list') ?>',
            data: d => {
                d.filtro = filtro.getUrlParams();
                return d;
            },
            dataSrc: ({multiselect, data}) => {
                filtro.fillForm(multiselect);
                return data;
            }
        },
        rowsGroup: [0, 1, 2, 3],
        columnDefs: [
            {
                width: '34%',
                targets: [0, 1]
            },
            {
                width: '32%',
                className: 'text-center',
                searchable: false,
                targets: 4
            },
            {
                className: 'text-center text-nowrap',
                targets: [3, 5],
                orderable: false,
                searchable: false
            }
        ]
    });

    window.addVersao = (url) => {
        ajaxAdd(url, '#form_versao', ({cargos, funcoes, versoes}) => {
            save_method = 'add';
            id_descritor = '';
            $('#cargo_referencia').html($(cargos).html());
            $('#funcao_referencia').html($(funcoes).html());
            $('#versao_referencia').html($(versoes).html());
            $('#modal_versao .modal-title').text('Nova versão de cargo/função');
            modalVersao.show();
        });
    };

    window.editVersao = (url) => {
        ajaxEdit(url, '#form_versao', json => {
            save_method = 'update';
            id_descritor = json.id;
            $('#modal_versao .modal-title').text('Editar ersão de cargo/função');
            modalVersao.show();
        });
    };

    window.editRespondentes = (url) => {
        ajaxEdit(url, '#form_respondentes', json => {
            $('#departamento').html($(json.departamentos).html());
            $('#respondentes').html($(json.respondentes).html());
            demo2.bootstrapDualListbox('refresh', true);
            modalRespondentes.show();
        });
    };

    window.saveVersao = () => {
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('job_descriptor.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('job_descriptor.update', 0) ?>').replace('0', id_descritor);
            type = 'PUT';
        }
        ajaxSave(url, '#form_versao', type, () => {
            modalVersao.hide();
            tableJobDescriptor.draw();
        });
    };

    window.saveRespondentes = () => {
        ajaxSave(('<?= url_to('job_descriptor.save_respondentes', 0) ?>').replace('0', id_descritor), '#form_respondentes', 'POST', () => {
            modalRespondentes.hide();
            tableJobDescriptor.draw();
        });
    };

    window.deleteCargo = (url, label) => {
        ajaxDelete(url, 'Deseja remover o cargo "' + label + '"?', () => tableJobDescriptor.draw());
    };

    window.deleteVersao = (url, label) => {
        ajaxDelete(url, 'Deseja remover a versão "' + label + '"?', () => tableJobDescriptor.draw());
    };

</script>
<?= $this->endSection() ?>
