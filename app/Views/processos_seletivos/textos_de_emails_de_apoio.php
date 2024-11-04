<?php
/**
 * @var array $tiposEmail
 * @var array $tiposColaborador
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Textos de e-mails de apoio']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gerenciar textos de e-mails de apoio</span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row-cols-auto mb-3">
            <button id="new_office" class="btn btn-sm btn-primary" onclick="addTextoEmailDeApoio()"><i
                        class="fa fa-plus" data-bs-toggle="modal" data-bs-target="#modalTextoEmailDeApoio"></i> Texto de
                e-mail de
                apoio
            </button>
        </div>
        <div class="table-responsive">
            <table id="table_textos_emails_de_apoio"
                   class="table align-middle table-striped table-sm mt-3 w-100">
                <thead>
                <tr>
                    <th scope="col">Estágio do processo</th>
                    <th scope="col">Destino e-mail</th>
                    <th scope="col">E-mail responsável</th>
                    <th scope="col">Texto padrão</th>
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
<div class="modal fade" id="modal_texto_email_de_apoio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Adicionar e-mail de apoio</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_texto_email_de_apoio" class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Estágio <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="destino_email" class="form-label">Destino e-mail <i
                                    class="text-danger">*</i></label>
                        <input type="email" class="form-control" name="destino_email" id="destino_email" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="email_responsavel" class="form-label">E-mail responsável <i
                                    class="text-danger">*</i></label>
                        <input type="email" class="form-control" name="email_responsavel" id="email_responsavel"
                               required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="mensagem" class="form-label">Texto padrão</label>
                        <textarea class="form-control" name="mensagem" id="mensagem" rows="7"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveTextoEmailDeApoio"
                        onclick="saveTextoEmailDeApoio()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let save_method, id_texto_email_de_apoio = '';

    const modalTextoEmailDeApoio = new bootstrap.Modal('#modal_texto_email_de_apoio');

    const tableTextosEmailsDeApoio = new DataTable('#table_textos_emails_de_apoio', {
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('processos_seletivos.textos_emails_de_apoio.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                type: 'string',
                width: '25%',
                targets: [0, 1, 2, 3]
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

    window.addTextoEmailDeApoio = () => {
        save_method = 'add';
        $('#form_texto_email_de_apoio')[0].reset();
        clearErrors('#form_texto_email_de_apoio');
        modalTextoEmailDeApoio.show();
        $('#modal_texto_email_de_apoio .modal-title').text('Novo email de apoio');
    };

    window.editTextoEmailDeApoio = (url) => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_texto_email_de_apoio')[0].reset();
                clearErrors('#form_texto_email_de_apoio');
            },
            success: json => {
                fillForm('#form_texto_email_de_apoio', json);
                id_texto_email_de_apoio = json.id;
                $('#modal_texto_email_de_apoio .modal-title').text('Editar email de apoio');
                modalTextoEmailDeApoio.show();
            }
        });
    };

    window.saveTextoEmailDeApoio = () => {
        if (!formValidate('#form_texto_email_de_apoio')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('processos_seletivos.textos_emails_de_apoio.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('processos_seletivos.textos_emails_de_apoio.update', 0) ?>').replace('0', id_texto_email_de_apoio);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_texto_email_de_apoio').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#btnSaveTextoEmailDeApoio').text('Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalTextoEmailDeApoio.hide();
                    tableTextosEmailsDeApoio.draw();
                }
            },
            error: event => {
                showErrors('#form_texto_email_de_apoio', event);
            },
            complete: () => {
                $('#btnSaveTextoEmailDeApoio').text('Salvar');
            }
        });
    };

    window.deleteTextoEmailDeApoio = (url, label) => {
        confirmDeletion('Deseja remover o e-mail de apoio "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableTextosEmailsDeApoio.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
