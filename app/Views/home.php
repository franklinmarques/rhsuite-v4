<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    .elegant-calendar {
        /*max-width: 700px;*/
        text-align: center;
        position: relative;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 5px;
        -webkit-box-shadow: 0 19px 27px -20px rgba(0, 0, 0, 0.16);
        -moz-box-shadow: 0 19px 27px -20px rgba(0, 0, 0, 0.16);
        box-shadow: 0 19px 27px -20px rgba(0, 0, 0, 0.16);
    }

    .wrap-header {
        position: relative;
        width: 25%;
        z-index: 0;
    }

    .events-wrap {
        position: relative;
        width: 40%;
        z-index: 0;
    }

    .wrap-header:after {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        content: '';
        background: #000;
        opacity: .5;
        z-index: -1;
    }

    @media (max-width: 768px) {
        .wrap-header, .events-wrap {
            width: 100%;
            padding: 20px 0;
        }
    }

    #header, #events {
        width: 100%;
        position: relative;
    }

    #events {
        max-height: 380px;
    }

    #header .pre-button, #header .next-button {
        cursor: pointer;
        width: 1em;
        height: 1em;
        line-height: 1em;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        -webkit-transform: translateY(-50%);
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
        font-size: 18px;
    }

    #header .pre-button i, #header .next-button i {
        color: #fff;
    }

    .pre-button {
        left: 5px;
    }

    .next-button {
        right: 5px;
    }

    .button-wrap {
        position: relative;
        padding: 15px 0;
    }

    .button-wrap .pre-button, .button-wrap .next-button {
        cursor: pointer;
        width: 1em;
        height: 1em;
        line-height: 1em;
        border-radius: 50%;
        position: absolute;
        top: 0;
        font-size: 18px;
    }

    .button-wrap .pre-button i, .button-wrap .next-button i {
        color: #cccccc;
    }

    .button-wrap .pre-button {
        left: 20px;
    }

    .button-wrap .next-button {
        right: 20px;
    }

    .head-day {
        font-size: 9em;
        line-height: 1;
        color: #fff;
    }

    .head-month {
        /*font-size: 2em;*/
        line-height: 1;
        color: #fff;
        font-size: 16px;
        text-transform: uppercase;
        font-weight: 300;
    }

    .calendar-wrap {
        width: 55%;
        /*background: #fff;*/
        padding: 40px 20px 20px 20px;
        box-shadow: 0.5rem 0 1rem rgba(0, 0, 0, 0.2), inset 1px 0 0 rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .calendar-wrap {
            width: 100%;
        }
    }

    #calendar {
        width: 100%;
    }

    #calendar tr {
        height: 3em;
    }

    thead tr {
        /*color: #000;*/
        font-weight: 700;
    }

    /*tbody tr {*/
    /*    color: #000;*/
    /*}*/

    tbody td {
        width: 14%;
        border-radius: 50%;
        cursor: pointer;
        -webkit-transition: all 0.2s ease-in;
        -o-transition: all 0.2s ease-in;
        transition: all 0.2s ease-in;
        position: relative;
        z-index: 0;
    }

    tbody td:after {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        bottom: 0;
        content: '';
        width: 42px;
        height: 42px;
        margin: 0 auto;
        -webkit-transform: translateY(-50%);
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
        border-radius: 50%;
        -webkit-transition: 0.3s;
        -o-transition: 0.3s;
        transition: 0.3s;
        z-index: -1;
    }

    @media (prefers-reduced-motion: reduce) {
        tbody td:after {
            -webkit-transition: none;
            -o-transition: none;
            transition: none;
        }
    }

    tbody td:hover, .selected {
        border: none;
    }

    .selected {
        color: #fff;
    }

    tbody td:not(#disabled):hover:after {
        border: 1px solid var(--bs-default);
    }

    .selected:not(#disabled):after {
        background: var(--bs-default);
    }

    tbody td:active {
        -webkit-transform: scale(0.7);
        -ms-transform: scale(0.7);
        transform: scale(0.7);
    }

    #today {
        color: #fff;
    }

    #today:after {
        background: var(--bs-success);
        /*#e13a9d;*/
    }

    .holiday {
        color: var(--bs-danger);
    }

    .used:after {
        background-color: var(--bs-secondary-bg-subtle);
    }

    #disabled {
        cursor: default;
        /*background: #fff;*/
    }

    /*#disabled:hover {*/
    /*    background: #fff;*/
    /*    color: #c9c9c9;*/
    /*}*/

    #disabled:hover:after {
        background: transparent;
    }

    #reset, #new, #count {
        display: block;
        position: absolute;
        top: 0.5em;
        z-index: 999;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        padding: 0 0.5em;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 4px;
        -webkit-transition: all 0.3s ease;
        -o-transition: all 0.3s ease;
        transition: all 0.3s ease;
        text-transform: uppercase;
        font-size: 11px;
    }

    #count {
        display: block;
        position: absolute;
        top: 0.5em;
        z-index: 999;
        color: rgba(255, 255, 255, 0.7);
        cursor: default;
        padding: 0 0.5em;
        border-width: 0;
        -webkit-transition: all 0.3s ease;
        -o-transition: all 0.3s ease;
        transition: all 0.3s ease;
        text-transform: capitalize;
        font-size: 12px;
    }

    #reset, #count {
        right: 0.5em;
    }

    #new {
        left: 0.5em;
    }

    #reset:hover, #new:hover {
        color: #fff;
        border-color: #fff;
    }

    #reset:active, #new:active {
        -webkit-transform: scale(0.8);
        -ms-transform: scale(0.8);
        transform: scale(0.8);
    }

    .flatpickr-wrapper {
        display: flex;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell',) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Início</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info"><i class="fa fa-info-circle"></i> Veja as atividades programadas a
                    serem executadas.
                </div>
                <div class="elegant-calendar d-md-flex">
                    <div class="wrap-header d-flex align-items-center img"
                         style="background-image: url(images/bg.jpg.webp);">
                        <p id="reset">Hoje</p>
                        <div id="header" class="p-0">
                            <div class="head-info">
                                <div class="head-month"></div>
                                <div class="head-day"></div>
                            </div>
                        </div>
                    </div>
                    <div class="calendar-wrap">
                        <div class="w-100 button-wrap">
                            <div class="pre-button d-flex align-items-center justify-content-center"
                                 title="Mês anterior"><i class="fa fa-chevron-left"></i></div>
                            <div class="next-button d-flex align-items-center justify-content-center"
                                 title="Mês seguinte"><i class="fa fa-chevron-right"></i></div>
                        </div>
                        <table id="calendar">
                            <thead>
                            <tr>
                                <th class="text-danger">Dom</th>
                                <th>Seg</th>
                                <th>Ter</th>
                                <th>Qua</th>
                                <th>Qui</th>
                                <th>Sex</th>
                                <th class="text-danger">Sáb</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php for ($i = 0; $i < 6; $i++) : ?>
                                <tr>
                                    <?php for ($a = 0; $a < 7; $a++) : ?>
                                        <td></td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="events-wrap d-flex bg-secondary">
                        <div class="w-100 h-100">
                            <div class="button-wrap">
                                <p id="new" data-toggle="modal" onclick="novoEvento()">Novo evento</p>
                                <p id="count">0 Eventos</p>
                            </div>
                            <div id="events" class="overflow-y-scroll">
                                <ul class="list-group"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_evento_calendario" tabindex="-1" role="dialog" data-bs-focus="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Adicionar evento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_evento_calendario" class="row">
                    <div class="col-12 mb-3">
                        <label for="data_para" class="form-label">Data/hora <i class="text-danger">*</i></label>
                        <!--<div class="input-group flatpickr">
                            <button type="button" class="btn btn-outline-secondary" title="clear" data-toggle>
                                <i class="fa fa-calendar"></i>
                            </button>
                            <input type="text" class="form-contro" name="data_para" id="data_para" data-input>
                            <button type="button" class="btn btn-outline-secondary" title="clear" data-clear>
                                <i class="fa fa-times"></i>
                            </button>
                        </div>-->

                        <input type="text" class="form-control text-center flatpickr" name="date_to"
                               id="data_para" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="titulo" class="form-label">Título <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="title" id="titulo">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="descricao" class="form-label">Descrição <i class="text-danger">*</i></label>
                        <textarea type="text" class="form-control" name="description" id="descricao"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   id="id_usuario_plataforma" name="id_usuario_plataforma" value="1">
                            <label class="form-check-label" for="id_usuario_plataforma">Agendar compromisso para
                                mim</label>
                        </div>
                    </div>
                    <div class="usuario_referenciado">
                        <div class="col-12 mb-3">
                            <label for="departamento" class="form-label">Departamento <i
                                        class="text-danger">*</i></label>
                            <select class="form-select filtro" name="departamento" id="departamento"
                                    onchange="filtrarUsuario()">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="area" class="form-label">Área <i class="text-danger">*</i></label>
                            <select class="form-select filtro" name="area" id="area" onchange="filtrarUsuario()">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="id_usuario_referenciado" class="form-label">Compromisso agendado para <i
                                        class="text-danger">*</i></label>
                            <select class="form-select" name="id_usuario_referenciado" id="id_usuario_referenciado">
                                <option value="">selecione...</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveEventoCalendario"
                        onclick="saveEventoCalendario()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    const modalEventoCalendario = new bootstrap.Modal('#modal_evento_calendario');

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y H:i',
        dateFormat: 'Y-m-d H:i',
        enableTime: true,
        altInput: true,
        static: true,
        // wrap: true,
    });

    window.novoEvento = () => {
        $.ajax({
            url: ('<?= url_to('agenda.novo') ?>'),
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_evento_calendario');
                $('#form_evento_calendario')[0].reset();
                $('select.filtro, #id_usuario_referenciado')
                    .prop('disabled', false)
                    .parent('div').find('label i').show();
            },
            success: json => {
                const calendar = getCalendar();
                if (calendar) {
                    fp.setDate(calendar);
                }
                $('#departamento').html($(json.departamentos).html());
                modalEventoCalendario.show();
            }
        });
    };

    $('#id_usuario_plataforma').on('change', e => {
        clearErrors('.usuario_referenciado');
        $('select.filtro, #id_usuario_referenciado')
            .prop('disabled', e.currentTarget.checked)
            .parent('div').find('label i').toggle();
    })

    window.filtrarUsuario = () => {
        let depto = $('#departamento').val();
        let area = $('#area').val();
        let id_usuario_referenciado = $('#id_usuario_referenciado').val();

        $.ajax({
            url: '<?= url_to('agenda.filtrar_usuario') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', true);
            },
            data: {
                depto: depto,
                area: area,
                id_usuario_referenciado: id_usuario_referenciado
            },
            success: json => {
                $('#area').html($(json.areas).html());
                $('#id_usuario_referenciado').html($(json.usuarios).html());
            },
            complete: () => {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', false);
            }
        });
    };

    window.saveEventoCalendario = () => {
        $.ajax({
            url: '<?= url_to('agenda.criar') ?>',
            type: 'POST',
            dataType: 'json',
            data: $('#form_evento_calendario').serialize(),
            beforeSend: () => {
                clearErrors('#form_evento_calendario');
                $('#btnSaveEventoCalendario').text('Salvando...').attr('disabled', true);
            },
            success: json => {
                toastSuccess(json.message);
                modalEventoCalendario.hide();
                reloadCalendar();
            },
            error: event => {
                showErrors('#form_evento_calendario', event);
            },
            complete: () => {
                $('#btnSaveEventoCalendario').text('Salvar').attr('disabled', false);
            }
        });
    };


    window.finalizarEvento = id => {
        $.ajax({
            url: ('<?= url_to('agenda.finalizar', 0) ?>').replace('0', id),
            type: 'POST',
            dataType: 'json',
            success: json => {
                toastSuccess(json.message);
                reloadCalendar();
            }
        });
    };

    window.excluirEvento = (id, title) => {
        confirmDeletion('Deseja remover o evento "' + title + '"?', () => {
            $.ajax({
                url: ('<?= url_to('agenda.excluir', 0) ?>').replace('0', id),
                type: 'POST',
                dataType: 'json',
                success: json => {
                    toastSuccess(json.message);
                    reloadCalendar();
                }
            });
        });
    };
</script>
<?= $this->endSection() ?>
