<?php
/**
 * @var array $tiposEmail
 * @var array $tiposColaborador
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'E-mails de apoio']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar e-mails de apoio</span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addEmailDeApoio()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalEmailDeApoio"></i> E-mail de
                apoio
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_emails_de_apoio"
                   class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr class="table-secondary">
                    <th class="text-center" colspan="2">E-mail</th>
                    <th class="text-center" colspan="2">Colaborador(a)</th>
                    <th class="text-center" rowspan="2" scope="col">Ações</th>
                </tr>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Tipo</th>
                </tr>
                </thead>
                <tbody class="table-group-divider align-top"></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_email_de_apoio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar e-mail de apoio</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_email_de_apoio" class="row">
                    <div class="col-12 mb-3">
                        <label for="email" class="form-label">E-mail <i class="text-danger">*</i></label>
                        <input type="email" class="form-control" name="email" id="email" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tipo_email" class="form-label">Tipo de e-mail</label>
                        <?= form_dropdown('tipo_email', $tiposEmail, '', 'id="tipo_email" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="colaborador" class="form-label">Colaborador(a) <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="colaborador" id="colaborador" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tipo_colaborador" class="form-label">Tipo de colaborador(a) <i
                                    class="text-danger">*</i></label>
                        <?= form_dropdown('tipo_usuario', $tiposColaborador, '', 'id="tipo_colaborador" class="form-select" required') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveEmailDeApoio" onclick="saveEmailDeApoio()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_email_de_apoio = '';

    const modalEmailDeApoio = new bootstrap.Modal('#modal_email_de_apoio');

    const tableEmailsDeApoio = new DataTable('#table_emails_de_apoio', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('processos_seletivos.emails_de_apoio.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '25%',
                targets: [0, 1, 2, 3]
            },
            {
                className: 'text-center',
                targets: [1, 3]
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

    window.addEmailDeApoio = () => {
        save_method = 'add';
        $('#form_email_de_apoio')[0].reset();
        clearErrors('#form_email_de_apoio');
        modalEmailDeApoio.show();
        $('#modal_email_de_apoio .modal-title').text('Novo email de apoio');
    };

    window.editEmailDeApoio = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_email_de_apoio')[0].reset();
                clearErrors('#form_email_de_apoio');
            },
            success: json => {
                fillForm('#form_email_de_apoio', json);
                id_email_de_apoio = json.id;
                $('#modal_email_de_apoio .modal-title').text('Editar email de apoio');
                modalEmailDeApoio.show();
            }
        });
    };

    window.saveEmailDeApoio = () => {
        if (!formValidate('#form_email_de_apoio')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('processos_seletivos.emails_de_apoio.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('processos_seletivos.emails_de_apoio.update', 0) ?>').replace('0', id_email_de_apoio);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_email_de_apoio').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveEmailDeApoio').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalEmailDeApoio.hide();
                    tableEmailsDeApoio.draw();
                }
            },
            error: event => {
                showErrors('#form_email_de_apoio', event);
            },
            complete: () => {
                $('#btnSaveEmailDeApoio').text('Salvar');
            }
        });
    };

    window.deleteEmailDeApoio = (url, label) => {
        confirmDeletion('Deseja remover o e-mail de apoio "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableEmailsDeApoio.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
