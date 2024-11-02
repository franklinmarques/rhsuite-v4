<?php
/**
 * @var string $totalFilters
 * @var string $mesAnoInicio
 * @var string $mesAnoTermino
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Relatórios de Gestão']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gestão de Processos Seletivos - Relatórios de Gestão</span>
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
                        <i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Exibir filtros</span>
                        <?php if ($totalFilters): ?>
                            <span class="badge rounded-pill text-bg-warning"><?= $totalFilters ?></span>
                        <?php endif; ?>
                    </button>
                </div>
                <div class="col-auto">
                    <a id="xlsx" class="btn btn-sm btn-default" href="#" target="_blank">
                        <i class="fa fa-print"></i> Exportar planilha .xlsx
                    </a>
                </div>
            </div>
            <div class="collapse mt-3" id="collapseFiltro">
                <form action="#" id="form_filtro">
                    <div class="card card-body">
                        <div class="row row-cols-lg-auto g-3 align-items-center justify-content-between">
                            <div class="col-12">
                                <label for="mes_ano_inicio" class="form-label">Mês/ano de início</label>
                                <input id="mes_ano_inicio" name="mes_ano_inicio" type="text"
                                       value="<?= $mesAnoInicio ?>" class="form-control text-center flatpickr">
                            </div>
                            <div class="col-12">
                                <label for="mes_ano_termino" class="form-label">Mês/ano de término</label>
                                <input id="mes_ano_termino" name="mes_ano_termino" type="text"
                                       value="<?= $mesAnoTermino ?>" class="form-control text-center flatpickr">
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-sm btn-secondary" id="btnLimparFiltros"
                                        onclick="limparFiltros()">
                                    <i class="fa fa-eraser"></i> Limpar filtros
                                </button>
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-sm btn-default float-end"
                                        id="btnFiltrarResultados" onclick="filtrarResultados()">
                                    <i class="fa fa-filter"></i> Filtrar resultados
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_relatorios_de_gestao"
                   class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary active">
                    <th rowspan="2" class="align-middle">Req.</th>
                    <th rowspan="2" class="align-middle">Abertura</th>
                    <th rowspan="2" class="align-middle">Selecionador(a)</th>
                    <th rowspan="2" class="align-middle">Cargo da vaga</th>
                    <th rowspan="2" class="align-middle">Total vagas</th>
                    <th rowspan="2" class="align-middle">Departamento</th>
                    <th rowspan="2" class="align-middle">Área</th>
                    <th rowspan="2" class="align-middle">Setor</th>
                    <th rowspan="2" class="align-middle">Empresa/requisitante</th>
                    <th rowspan="2" class="align-middle">Previsão início</th>
                    <th colspan="3" class="text-center">Candidato</th>
                    <th colspan="2" class="text-center">Seleção</th>
                    <th colspan="2" class="text-center">Requisitante</th>
                    <th class="text-center">Antecedentes criminais</th>
                    <th class="text-center">Restrições financeiras</th>
                    <th colspan="2" class="text-center">Exame médico admissional</th>
                    <th rowspan="2" class="align-middle">Data admissão</th>
                </tr>
                <tr class="active">
                    <th scope="col" class="text-center">Deficiência</th>
                    <th scope="col" class="text-center">Fonte</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col" class="text-center">Data</th>
                    <th scope="col" class="text-center">Resultado</th>
                    <th scope="col" class="text-center">Data</th>
                    <th scope="col" class="text-center">Resultado</th>
                    <th scope="col" class="text-center">Resultado</th>
                    <th scope="col" class="text-center">Resultado</th>
                    <th scope="col" class="text-center">Data</th>
                    <th scope="col" class="text-center">Resultado</th>
                </tr>
                </thead>
                <tbody class="table-group-divider align-top"></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    const fp = flatpickr('.flatpickr', {
        altInput: true,
        static: true,
        plugins: [
            new monthSelectPlugin({
                shorthand: true,
                dateFormat: "Y-m",
                altFormat: "F/Y",
                theme: "dark"
            })
        ]
    });

    const tableRelatoriosDeGestao = new DataTable('#table_relatorios_de_gestao', {
        processing: true,
        serverSide: true,
        iDisplayLength: 250,
        lengthMenu: [[5, 10, 25, 50, 100, 250, 500, -1], [5, 10, 25, 50, 100, 250, 500, 'Todos']],
        order: [[0, 'desc']],
        ajax: {
            url: '<?= url_to('processos_seletivos.relatorios_de_gestao.list') ?>',
            type: 'POST',
            data: d => {
                d.mes_ano_inicio = $('#mes_ano_inicio').val();
                d.mes_ano_termino = $('#mes_ano_termino').val();
                return d;
            },
            dataSrc: json => {
                $.each(json.total, (index, value) => {
                    $(table.columns(index + 1).footer()).html(value);
                });
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '16%',
                targets: [2, 3, 5, 6, 7, 8]
            },
            {
                className: 'text-center',
                targets: [0, 1, 4, 9, 13, 15, 19, 21]
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                },
                targets: [13, 14, 15, 16, 17, 18, 19, 20, 21]
            }
        ],
        preDrawCallback: () => {
            let search = '';
            let q = [];
            let mes_ano_inicio = $('#mes_ano_inicio').val();
            let mes_ano_termino = $('#mes_ano_termino').val();

            if (mes_ano_inicio.length > 0) {
                q.push("mes_ano_inicio=" + mes_ano_inicio);
            }
            if (mes_ano_termino.length > 0) {
                q.push("mes_ano_termino=" + mes_ano_termino);
            }
            if (q.length > 0) {
                search = '?' + q.join('&');
            }

            $('#xlsx').prop('href', '<?= url_to('processos_seletivos.relatorios_de_gestao.export_xlsx'); ?>' + search);
        },
        rowsGroup: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
    });

    let totalFiltros = parseInt('<?= $totalFilters ?>');
    const filtro = document.getElementById('collapseFiltro');

    ['show.bs.collapse', 'hide.bs.collapse'].forEach(event => filtro.addEventListener(event, mudarBtnFiltro))

    function mudarBtnFiltro(e) {
        const badge = totalFiltros ? ' <span class="badge rounded-pill text-bg-warning">' + totalFiltros + '</span>' : '';
        if (e.type === 'show.bs.collapse') {
            $('#btnFiltro').prop('title', 'Ocultar filtros')
                .html('<i class="fa fa-eye-slash"></i><span class="d-none d-sm-inline"> Ocultar filtros</span>' + badge);
        } else if (e.type === 'hide.bs.collapse') {
            $('#btnFiltro').prop('title', 'Exibir filtros')
                .html('<i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Exibir filtros</span>' + badge);
        }
    }

    window.filtrarResultados = () => {
        const q = $('#form_filtro').serializeArray().filter(i => i.value);
        totalFiltros = q.length;
        filtro.dispatchEvent(new Event('show.bs.collapse'));
        const new_url = encodeURI('<?= url_to('processos_seletivos.relatorios_de_gestao') ?>' + (totalFiltros ? '?' + $.param(q) : ''));
        history.replaceState({}, null, new_url);
        tableRelatoriosDeGestao.draw();
    };

    window.limparFiltros = () => {
        $('#form_filtro').find('select, input').val('');
        filtrarResultados();
    };

</script>
<?= $this->endSection() ?>
