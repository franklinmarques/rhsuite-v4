<?= $this->extend('layout/guest') ?>

<?= $this->section('styles') ?>
<style>
    section.card .card-body {
        background-color: var(--bs-card-bg) 10%;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="width: 100%; max-width: 400px; margin: 0 auto;">
    <div style="text-align: center">
        <img src="<?= base_url('images/NOVOLOGOAME.png') ?>"
             style="width: auto; max-height: 100px; margin-bottom: 3%;" alt="">
        <h5><strong>Sistema de Gestão Operacional</strong></h5>
    </div>
</div>

<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Consulta de vagas</span>
    </header>
    <div class="card-body bg-opacity-10">
        <h5 class="card-title text-center">Bem-vindo ao painel de vagas!</h5>
        <p class="">Caro candidato.</p>
        <p class="card-text">Ao cadastrar seus dados pessoais em nosso banco de currículos, saiba que o
            seus dados serão utilizados exclusivamente em processos de recrutamento e seleção, segundo Política de
            Privacidade disponibilizada em nosso site. Ao acionar o botão "Cadastrar Currículo" você estará dando seu
            consentimento para utilizarmos seus dados para este fim. </p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_recuperacao_senha">Recuperar
            senha
        </button>
        <a class="btn btn-default" href="<?= url_to('vagas.novo_candidato') ?>">Cadastrar currículo</a>
        <a class="btn btn-default" href="<?= url_to('login') ?>">Entrar no portal do candidato</a>

        <table id="table_vagas" class="table table-striped table-bordered table-sm mt-4 w-100">
            <thead>
            <tr>
                <th scope="col" class="text-end">Código</th>
                <th scope="col" class="text-center">Data de abertura</th>
                <th scope="col">Cargo/função</th>
                <th scope="col" class="text-center">Vagas</th>
                <th scope="col">Cidade</th>
                <th scope="col" class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_recuperacao_senha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Recuperar senha</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_recuperacao_senha" class="row" x-data="{}">
                    <p>Digite abaixo o seu endereço de e-mail para receber o token de redefinição da sua senha.</p>
                    <div class="row mb-3">
                        <label for="email" class="col-auto col-form-label text-end">E-mail <i class="text-danger">*</i></label>
                        <div class="col">
                            <input type="text" name="email" class="form-control" id="email">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <p>Caso não se lembre do seu e-mail, digite seu CPF que recuperaremos o mesmo. Se não se lembrar de
                        seu e-mail digite seu CPF e acione o botão "necessito de ajuda", nós te enviaremos instruções
                        complementares.</p>
                    <div class="row mb-3">
                        <label for="cpf" class="col-auto col-form-label text-end">Buscar por CPF</label>
                        <div class="col-sm-5">
                            <input type="text" x-mask="999.999.999-99" name="cpf" class="form-control cpf" id="cpf">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" id="btnSolicitarAjuda" onclick="solicitarAjuda()"><i
                            class="fa fa-question-circle"></i> Necessito de ajuda
                </button>
                <button type="button" class="btn btn-warning" id="btnRecuperarSenha" onclick="recuperarSenha()">
                    Enviar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_visualizacao_vaga" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Detalhes da vaga</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="table_visualizacao_vaga" class="table table-sm w-100">
                    <thead>
                    <tr>
                        <th scope="col">Código da vaga</th>
                        <th scope="col"></th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_candidatura_vaga" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Candidatar-se a uma vaga</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Para candidatar-se a uma vaga, é necessário cadastrar seu currículo e <strong>entrar no
                        portal.</strong></p>
                <div class="row">
                    <div class="col text-center">
                        <h5>Já possuo cadastro</h5>
                        <div class="d-grid gap-2">
                            <a type="button" class="btn btn-default" href="<?= url_to('login') ?>">Entrar no portal</a>
                        </div>
                    </div>
                    <div class="col text-center">
                        <h5>Quero me cadastrar</h5>
                        <div class="d-grid gap-2">
                            <a type="button" class="btn btn-default" href="<?= url_to('vagas.novo_candidato', 1) ?>"
                               id="url_cadastro">Cadastrar currículo</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    const modalRecuperacaoSenha = new bootstrap.Modal('#modal_recuperacao_senha');
    const modalVisualizacaoVaga = new bootstrap.Modal('#modal_visualizacao_vaga');
    const modalCandidaturaVaga = new bootstrap.Modal('#modal_candidatura_vaga');

    const tableVagas = new DataTable('#table_vagas', {
        processing: true,
        serverSide: true,
        lengthChange: false,
        searching: false,
        info: false,
        order: [[1, 'desc']],
        ajax: {
            url: '<?= url_to('vagas.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                name: 'codigo',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                className: 'text-end pe-4',
                targets: 0
            },
            {
                name: 'data_abertura',
                className: 'text-center',
                targets: 1
            },
            {
                name: 'cargo_funcao',
                width: '50%',
                targets: 2
            },
            {
                name: 'vagas',
                className: 'text-center',
                targets: 3
            },
            {
                name: 'cidade',
                width: '50%',
                targets: 4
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

    const tableVisualizacaoVaga = new DataTable('#table_visualizacao_vaga', {
        processing: true,
        serverSide: true,
        iDisplayLenght: -1,
        lengthChange: false,
        searching: false,
        ordering: false,
        paging: false,
        info: false,
        ajax: {
            url: '<?= url_to('vagas.show', 0)  ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                className: 'text-nowrap w-auto pe-5',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                targets: 0
            },
            {
                width: '100%',
                className: 'w-100',
                targets: 1
            }
        ]
    });

    window.visualizarVaga = (url) => {
        tableVisualizacaoVaga.ajax.url(url);
        tableVisualizacaoVaga.ajax.reload(json => {
            if (json.recordsTotal === 0) {
                $('#table_visualizacao_vaga thead').hide();
            } else {
                $('#table_visualizacao_vaga thead').show();
                $('#table_visualizacao_vaga thead th:eq(1)').html(json.codigo);
            }
            modalVisualizacaoVaga.show();
        });
    };

    modalRecuperacaoSenha._element.addEventListener('hidden.bs.modal', () => {
        clearErrors('#form_recuperacao_senha');
        $('#form_recuperacao_senha')[0].reset();
    })

    $('#cpf').on('change', function () {
        const cpf = this.value;
        $.ajax({
            url: '<?= url_to('vagas.verificar_cpf') ?>',
            type: 'POST',
            dataType: 'json',
            data: {'cpf': cpf},
            beforeSend: function () {
                if (cpf.length === 0) {
                    $('#alert_cpf').removeClass('text-danger').html('');
                    return false;
                }
                $('#cpf').prop('disabled', true);
            },
            success: function (json) {
                $('#email').val(json.email);
                $('#alert_cpf').removeClass('text-danger').html('');
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $('#email').val('');
                $('#alert_cpf').addClass('text-danger').html(jqXHR.responseJSON.error);
            },
            complete: function () {
                $('#cpf').prop('disabled', false);
            }
        });
    });

    window.entrarNoPortal = () => {
        if (window.location !== window.parent.location) {
            window.open('<?= site_url('ame/login'); ?>', '_blank');
        } else {
            window.open('<?= site_url('login'); ?>', '_self');
        }
        return false;
    }

    window.candidatar = (url) => {
        $('#url_cadastro').prop('href', url);
        modalCandidaturaVaga.show();
    };

    window.solicitarAjuda = () => {
        $.ajax({
            url: '<?= url_to('vagas.solicitar_ajuda') ?>',
            type: 'POST',
            dataType: 'json',
            data: $('#form_recuperacao_senha').serialize(),
            beforeSend: () => {
                clearErrors('#form_recuperacao_senha');
                $('#btnSolicitarAjuda').prop('disabled', true);
            },
            success: (json) => {
                bootbox.alert('Um e-mail foi enviado a cada selecionador.');
                modalCandidaturaVaga.hide();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                showErrors('#form_recuperacao_senha', jqXHR)
            },
            complete: () => {
                $('#btnSolicitarAjuda').prop('disabled', false);
            }
        });
    }

    window.recuperarSenha = () => {
        $.ajax({
            url: '<?= url_to('vagas.recuperar_senha_candidato') ?>',
            type: 'POST',
            dataType: 'json',
            data: $('#form_recuperacao_senha').serialize(),
            beforeSend: () => {
                clearErrors('#form_recuperacao_senha');
                $('#btnRecuperarSenha').text('Enviando...').prop('disabled', true);
            },
            success: (json) => {
                modalCandidaturaVaga.hide();
                toastSuccess('E-mail enviado com sucesso.');
            },
            error: (jqXHR, textStatus, errorThrown) => {
                showErrors('#form_recuperacao_senha', jqXHR)
            },
            complete: () => {
                $('#btnRecuperarSenha').text('Enviar').prop('disabled', false);
            }
        });
    }
</script>
<?= $this->endSection() ?>
