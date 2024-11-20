<?php
/**
 * @var int $idRequisicaoDePessoal
 * @var array $totalFilters
 * @var array $estagios
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['requisicoes_de_pessoal' => 'Requisições de Pessoal'],
    'active' => 'Processo Seletivo #' . $idRequisicaoDePessoal
]) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gestão de cargos de processos seletivos</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row justify-content-between">
            <div class="col">

                <button id="btnEmail" class="btn btn-sm btn-secondary" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseEmail" aria-expanded="false"
                        aria-controls="collapseEmail" title="Exibir comunicação via com candidatos">
                    <i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Comunicação via com candidatos</span>
                </button>
                <a class="btn btn-sm btn-default"
                   href="<?= url_to('requisicoes_de_pessoal.relatorio_selecao', $idRequisicaoDePessoal) ?>"
                   title="Relatório do processo seletivo">
                    <i class="fa fa-print"></i><span class="d-none d-sm-inline"> Relatório do processo seletivo</span>
                </a>
            </div>
        </div>
        <div class="collapse mt-3" id="collapseEmail">
            <form action="#" id="form_email">
                <div class="card card-body">
                    <div class="row mb-3">
                        <label for="tipo" class="col-sm-3 col-form-label text-end">Estágio do processo seletivo</label>
                        <div class="col-sm-8">
                            <?= form_dropdown('tipo', $estagios, '', 'id="tipo" class="form-select" onchange="recuperarDadosRequisicao()"') ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="mensagem" class="col-sm-3 col-form-label text-end">Texto do e-mail</label>
                        <div class="col-sm-8">
                            <textarea name="mensagem" id="mensagem" class="form-control" rows="7"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <table class="table table-sm mt-3">
            <thead>
            <tr>
                <th scope="col" colspan="2"><h4 class="text-primary">Dados da Requisição de Pessoal
                        #<?= $idRequisicaoDePessoal ?></h4></th>
            </tr>
            </thead>
            <tbody class="table-group-divider">
            <tr>
                <td colspan="2"><strong>Requisitante:</strong> DE - São Caetano do Sul/DE - São Caetano do Sul - Denise
                    da Silva
                    Couto
                </td>
            </tr>
            <tr>
                <td><strong>Tempo para data limite (dias):</strong> 2</td>
                <td><strong>Número de vagas/contratados:</strong> 10/0</td>
            </tr>
            <tr>
                <td><strong>Data de abertura:</strong> 06/11/2024</td>
                <td><strong>Previsão de início:</strong> 11/11/2024</td>
            </tr>
            <tr>
                <td><strong>Data de aprovação:</strong></td>
                <td><strong>Tempo de aprovação (dias):</strong></td>
            </tr>
            <tr>
                <td><strong>Cargo/função:</strong> Auxiliar de Inclusão/Auxiliar de Inclusão</td>
                <td><strong>Aprovado(a) por:</strong></td>
            </tr>
            <tr>
                <td><strong>SPA:</strong></td>
                <td><strong>Local de trabalho:</strong> DE-São Caetano do Sul</td>
            </tr>
            </tbody>
        </table>
        <div class="row mt-3 justify-content-between">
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
            <form action="#" id="form_filtro">
                <div class="card card-body">
                    <div class="row row-cols-3">
                        <div class="col mb-3">
                            <label for="filtro_candidato" class="form-label">Candidato</label>
                            <select name="candidato" id="filtro_candidato" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_status" class="form-label">Status</label>
                            <select name="status" id="filtro_status" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_resultado_selecao" class="form-label">Resultado da entrevista de
                                seleção</label>
                            <select name="resultado_selecao" id="filtro_resultado_selecao" class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_resultado_requisitante" class="form-label">Resultado da entrevista por
                                requisitante</label>
                            <select id="filtro_resultado_requisitante" name="resultado_requisitante"
                                    class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_antecedentes_criminais" class="form-label">Antecedentes criminais</label>
                            <select name="antecedentes_criminais" id="filtro_antecedentes_criminais"
                                    class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_restricoes_financeiras" class="form-label">Restrições financeiras</label>
                            <select id="filtro_restricoes_financeiras" name="restricoes_financeiras"
                                    class="form-select">
                                <option value="">Todas</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_resultado_exame_admissional" class="form-label">Exame médico
                                admissional</label>
                            <select name="resultado_exame_admissional" id="filtro_resultado_exame_admissional"
                                    class="form-select">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label for="filtro_aprovado" class="form-label">Contratação</label>
                            <select id="filtro_aprovado" name="aprovado" class="form-select">
                                <option value="">Todas</option>
                            </select>
                        </div>
                        <div class="col mb-3 align-self-end">
                            <button type="reset" class="btn btn-sm btn-secondary" id="btnLimparFiltros">
                                <i class="fa fa-eraser"></i> Limpar filtros
                            </button>
                            <button type="submit" class="btn btn-sm btn-default float-end" id="btnFiltrarResultados">
                                <i class="fa fa-filter"></i> Filtrar resultados
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table id="table_processos_seletivos"
                   class="table align-middle table-striped table-bordered table-sm mt-3 w-100">
                <thead>
                <tr class="text-center table-dark">
                    <th colspan="7">Triagem</th>
                    <th colspan="6">Entrevista</th>
                    <th colspan="6">Pesquisa</th>
                    <th colspan="3">Contratação</th>
                    <th colspan="4">Seleção</th>
                </tr>
                <tr class="text-center">
                    <th scope="col" rowspan="2">Ação</th>
                    <th colspan="6" class="table-secondary">
                        <button class="btn btn-sm btn-info" title="Adicionar candidato" onclick="addCandidato(527)"><i
                                    class="fa fa-plus"></i></button>
                        Candidato
                    </th>
                    <th colspan="3" class="table-secondary">Seleção</th>
                    <th colspan="3" class="table-secondary">Requisitante</th>
                    <th class="table-secondary">Antecedentes criminais</th>
                    <th class="table-secondary">Restrições financeiras</th>
                    <th colspan="4" class="table-secondary">Exame Médico Admissional</th>
                    <th colspan="3" class="table-secondary">Admissão candidato</th>
                    <th colspan="2" class="table-secondary">Testes online</th>
                    <th colspan="2" class="table-secondary">Testes presenciais</th>
                </tr>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Deficiência</th>
                    <th scope="col">Fonte</th>
                    <th scope="col">Status</th>
                    <th scope="col">Data</th>
                    <th scope="col">
                        <button type="button" class="btn btn-info btn-sm email_selecao" onclick="enviarEmail();"
                                disabled="">
                            <i class="fa fa-envelope"></i>
                        </button>
                    </th>
                    <th scope="col">Resultado</th>
                    <th scope="col">Data</th>
                    <th scope="col">
                        <button type="button" class="btn btn-info btn-sm email_requisitante" onclick="enviarEmail();"
                                disabled="">
                            <i class="fa fa-envelope"></i>
                        </button>
                    </th>
                    <th scope="col">Resultado</th>
                    <th scope="col">Resultado</th>
                    <th scope="col">Resultado</th>
                    <th scope="col">
                        <button type="button" class="btn btn-info btn-sm email_exame_admissional"
                                onclick="enviarEmail();">
                            <i class="fa fa-envelope"></i>
                        </button>
                    </th>
                    <th scope="col">Data</th>
                    <th scope="col">
                        <button type="button" class="btn btn-info btn-sm email_resultado" onclick="enviarEmail();"
                                disabled="">
                            <i class="fa fa-envelope"></i>
                        </button>
                    </th>
                    <th scope="col">Resultado</th>
                    <th scope="col">Contratar</th>
                    <th scope="col">Data</th>
                    <th scope="col">
                        <button type="button" class="btn btn-info btn-sm email_contratacao" onclick="enviarEmail();"
                                disabled="">
                            <i class="fa fa-envelope"></i>
                        </button>
                    </th>
                    <th scope="col">Nota</th>
                    <th scope="col" class="text-center">Ação</th>
                    <th scope="col">Nota</th>
                    <th scope="col" class="text-center">Ação</th>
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
    const email = document.getElementById('collapseEmail');

    ['show.bs.collapse', 'hide.bs.collapse'].forEach(event => {
        email.addEventListener(event, mudarBtnEmail);
    })

    function mudarBtnEmail(e) {
        if (e.type === 'show.bs.collapse') {
            $('#btnEmail').prop('title', 'Ocultar comunicação via com candidatos')
                .html('<i class="fa fa-eye-slash"></i><span class="d-none d-sm-inline"> Comunicação via com candidatos</span>');
        } else if (e.type === 'hide.bs.collapse') {
            $('#btnEmail').prop('title', 'Exibir comunicação via com candidatos')
                .html('<i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Comunicação via com candidatos</span>');
        }
    }

    const filtro = new SearchFilter('#btnFiltro', () => tableProcessosSeletivos.draw());

    const tableProcessosSeletivos = new DataTable('#table_processos_seletivos', {
        processing: true,
        serverSide: true,
        lengthChange: false,
        searching: false,
        iDisplayLength: -1,
        lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
        ajax: {
            url: '<?= url_to('processo_seletivo.list', $idRequisicaoDePessoal) ?>',
            type: 'POST',
            data: d => {
                d.candidato = $('#filtro_candidato').val();
                d.status = $('#filtro_status').val();
                d.resultado_selecao = $('#filtro_resultado_selecao').val();
                d.resultado_requisitante = $('#filtro_resultado_requisitante').val();
                d.antecedentes_criminais = $('#filtro_antecedentes_criminais').val();
                d.restricoes_financeiras = $('#filtro_restricoes_financeiras').val();
                d.resultado_exame_admissional = $('#filtro_resultado_exame_admissional').val();
                d.aprovado = $('#filtro_aprovado').val();
                return d;
            },
            dataSrc: json => {
                $('#filtro_candidato').html($(json.candidatos).html());
                $('#filtro_status').html($(json.status).html());
                $('#filtro_resultado_selecao').html($(json.resultado_selecao).html());
                $('#filtro_resultado_requisitante').html($(json.resultado_requisitante).html());
                $('#filtro_antecedentes_criminais').html($(json.antecedentes_criminais).html());
                $('#filtro_restricoes_financeiras').html($(json.restricoes_financeiras).html());
                $('#filtro_resultado_exame_admissional').html($(json.resultado_exame_admissional).html());
                $('#filtro_aprovado').html($(json.aprovado).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                className: 'text-nowrap',
                targets: 0
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[27] !== null) {
                        $(td).css('cursor', 'pointer');
                        $(td).attr('title', 'Ver cadastro de ' + $(td).text());
                        $(td).on('click', function () {
                            location.href = $(cellData).prop('href');
                        });
                    }
                },
                width: '100%',
                targets: 1
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    $(td).css('cursor', 'pointer');
                    $(td).attr('title', 'mailto: ' + $(td).text());
                    $(td).on('click', () => {
                        location.href = $(cellData).prop('href');
                    });
                },
                targets: 3
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_status .nome_candidato').html(rowData[29]);
                        $('#form_status [name="id"]').val(rowData[26]);
                        $('#form_status [name="status"]').val(rowData[27]);
                        $('#modal_status').modal('show');
                    });
                },
                targets: 6
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_selecao .nome_candidato').html(rowData[29]);
                        $('#form_selecao [name="id"]').val(rowData[26]);
                        const data_selecao = rowData[7] !== null ? rowData[7].split(' ')[0] : '';
                        const hora_selecao = rowData[7] !== null ? rowData[7].split(' ')[1] : '';
                        $('#form_selecao [name="data_selecao"]').val(data_selecao !== undefined ? data_selecao : '');
                        $('#form_selecao [name="hora_selecao"]').val(hora_selecao !== undefined ? hora_selecao : '');
                        $('#form_selecao [name="resultado_selecao"]').val($('#form_selecao [name="resultado_selecao"] option:contains(' + rowData[9] + ')').val());
                        $('#modal_selecao').modal('show');
                    });
                },
                targets: [7, 9]
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_requisitante .nome_candidato').html(rowData[29]);
                        $('#form_requisitante [name="id"]').val(rowData[26]);
                        const data_requisitante = rowData[10] !== null ? rowData[10].split(' ')[0] : '';
                        const hora_requisitante = rowData[10] !== null ? rowData[10].split(' ')[1] : '';
                        $('#form_requisitante [name="data_requisitante"]').val(data_requisitante !== undefined ? data_requisitante : '');
                        $('#form_requisitante [name="hora_requisitante"]').val(hora_requisitante !== undefined ? hora_requisitante : '');
                        $('#form_requisitante [name="resultado_requisitante"]').val($('#form_requisitante [name="resultado_requisitante"] option:contains(' + rowData[12] + ')').val());
                        $('#modal_requisitante').modal('show');
                    });
                },
                targets: [10, 12]
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    let antecedentes = '';
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    } else if (rowData[13] === 'Nada consta') {
                        antecedentes = 0;
                    } else if (rowData[13] === 'Antecedentes') {
                        $(td).css({'background-color': '#f00', 'color': '#fff'});
                        antecedentes = 1;
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_antecedentes .nome_candidato').html(rowData[29]);
                        $('#form_antecedentes [name="id"]').val(rowData[26]);
                        $('#form_antecedentes [name="antecedentes_criminais"]').val(antecedentes);
                        $('#modal_antecedentes').modal('show');
                    });
                },
                targets: 13
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    let restricoes = '';
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    } else if (rowData[14] === 'Sem restrições') {
                        restricoes = 0;
                    } else if (rowData[14] === 'Com restrições') {
                        $(td).css({'background-color': '#f00', 'color': '#fff'});
                        restricoes = 1;
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_restricoes .nome_candidato').html(rowData[29]);
                        $('#form_restricoes [name="id"]').val(rowData[26]);
                        $('#form_restricoes [name="restricoes_financeiras"]').val(restricoes);
                        $('#modal_restricoes').modal('show');
                    });
                },
                targets: 14
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    let exameAdmissional = '';
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    } else if (rowData[18] === 'Não apto') {
                        $(td).css('background-color', '#f00');
                        exameAdmissional = 0;
                    } else if (rowData[18] === 'Apto') {
                        exameAdmissional = 1;
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_exame_admissional .nome_candidato').html(rowData[29]);
                        $('#form_exame_admissional [name="id"]').val(rowData[26]);
                        const dataExame = moment(rowData[16], 'DD/MM/YYYY HH:mm');
                        if (dataExame.isValid()) {
                            $('#form_exame_admissional [name="data_exame_admissional"]').val(dataExame.format('DD/MM/YYYY'));
                            $('#form_exame_admissional [name="hora_exame_admissional"]').val(dataExame.format('HH:mm'));
                        } else {
                            $('#form_exame_admissional [name="data_exame_admissional"]').val('');
                            $('#form_exame_admissional [name="hora_exame_admissional"]').val('');
                        }
                        $('#form_exame_admissional [name="endereco_exame_admissional"]').val(rowData[30]);
                        $('#form_exame_admissional [name="resultado_exame_admissional"]').val(exameAdmissional);
                        $('#modal_exame_admissional').modal('show');
                    });
                },
                className: 'text-center',
                targets: [16, 18]
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                    $(td).css('cursor', 'pointer');
                    $(td).on('click', () => {
                        $('#form_admissao .nome_candidato').html(rowData[29]);
                        $('#form_admissao [name="id"]').val(rowData[26]);
                        $('#form_admissao [name="data_admissao"]').val(rowData[20]);
                        $('#modal_admissao').modal('show');
                    });
                },
                targets: 20
            },
            {
                createdCell: (td, cellData, rowData, row, col) => {
                    if (rowData[col] === null) {
                        $(td).css('background-color', '#ff0');
                    }
                },
                targets: [4, 6, 7, 16]
            },
            {
                className: 'text-center',
                targets: [21, 23]
            },
            {
                orderable: false,
                className: 'text-center',
                targets: [0, 19, 22, 24]
            },
            {
                className: 'text-nowrap',
                targets: [22, 24],
                orderable: false,
                searchable: false
            }
        ],
        drawCallback: () => {
            $('.email_selecao, .email_requisitante, .email_exame_admissional, .email_resultado, .email_contratacao').prop('disabled', true);
            switch ($('#form_email [name="tipo"]').val()) {
                case '1':
                    $('.email_selecao').prop('disabled', false);
                    break;
                case '2':
                    $('.email_requisitante').prop('disabled', false);
                    break;
                case '3':
                    $('.email_exame_admissional').prop('disabled', false);
                    break;
                case '4':
                    $('.email_resultado').prop('disabled', false);
                    break;
                case '5':
                    $('.email_contratacao').prop('disabled', false);
                    break;
            }
        }
    });

    window.recuperarDadosRequisicao = () => {
        const tipo = $('#form_email [name="tipo"]').val();
        $.ajax({
            url: ('<?= url_to('requisicoes_de_pessoal.recuperar_dados_da_requisicao', 0) ?>').replace('0', tipo),
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                $('#form_email [name="tipo"]').prop('disabled', true);
                $('.email_selecao, .email_requisitante, .email_exame_admissional, .email_resultado, .email_contratacao').prop('disabled', true);
            },
            success: function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_email [name="mensagem"]').val(json.mensagem);
                    switch (tipo) {
                        case '1':
                            $('.email_selecao').prop('disabled', false);
                            break;
                        case '2':
                            $('.email_requisitante').prop('disabled', false);
                            break;
                        case '3':
                            $('.email_exame_admissional').prop('disabled', false);
                            break;
                        case '4':
                            $('.email_resultado').prop('disabled', false);
                            break;
                        case '5':
                            $('.email_contratacao').prop('disabled', false);
                            break;
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error sending e-mail');
            },
            complete: function () {
                $('#form_email [name="tipo"]').prop('disabled', false);
            }
        });
    }
</script>
<?= $this->endSection() ?>

