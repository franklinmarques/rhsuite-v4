<?php

/**
 * @var AuthEntityInterface $auth
 * @var array $empresasStatus
 * @var array $tiposTelaInicial
 * @var array $tiposContaBancaria
 * @var array $tiposPessoa
 */

use App\Cells\BreadcrumbCell;
use App\Entities\AuthEntityInterface;
use App\Enums\UsuarioTipoEnum;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
    <style>
        #form_senha input.new-password {
            text-security: disc;
            -webkit-text-security: disc;
            -moz-text-security: disc;
        }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view_cell(BreadcrumbCell::class, ['active' => 'Meu perfil']) ?>
    <div id="alert"></div>

    <section class="card border-secondary">
        <header class="card-header text-bg-default">
            <span><i class="fa fa-reorder"></i> Meu perfil</span>
        </header>
        <div class="card-body">
            <?= form_open('meu-perfil', ['id' => 'form', 'data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload'], ['id' => "$auth->id"]); ?>
            <?= csrf_field(); ?>
            <div class="mb-3 row">
                <label for="email" class="col-sm-2 col-form-label d-flex justify-content-end">Email <i
                            class="text-danger"> *</i></label>
                <div class="col">
                    <input type="email" class="form-control" id="email" name="email" value="<?= $auth->email ?>">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-warning" onclick="editSenha();"><i class="fa fa-lock"></i>
                        Editar senha
                    </button>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="nome" class="col-sm-2 col-form-label d-flex justify-content-end">Nome</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= $auth->nome ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="cabecalho" class="col-sm-2 col-form-label d-flex justify-content-end">Cabeçalho</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="cabecalho" name="cabecalho"
                           value="<?= $auth->cabecalho ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Logo</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $auth->foto?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                        </div>
                        <div class="fileinput-preview fileinput-exists img-thumbnail"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $auth->foto?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $auth->foto ?>" name="foto">
                                <input type="file" name="foto">
                            </div>
                            <a role="button" class="btn btn-outline-secondary fileinput-exists" data-reset="fileinput">Manter
                                original</a>
                            <a role="button" class="btn btn-outline-secondary fileinput-exists"
                               data-dismiss="fileinput">Apagar</a>
                        </div>
                    </div>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <!--            <div class="mb-3 row">-->
            <!--                <label for="photo" class="col-sm-2 col-form-label d-flex justify-content-end">Logo</label>-->
            <!--                <div class="col-sm-10">-->
            <!--                    <input id="photo" name="foto" type="file" class="form-control">-->
            <!--                    <div class="invalid-feedback"></div>-->
            <!--                </div>-->
            <!--            </div>-->
            <div class="mb-3 row">
                <label for="foto_descricao" class="col-sm-2 col-form-label d-flex justify-content-end">Cabeçalho
                    relatórios</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $auth->foto_descricao?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                        </div>
                        <div class="fileinput-preview fileinput-exists img-thumbnail"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $auth->foto_descricao?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $auth->foto_descricao ?>" name="foto_descricao">
                                <input type="file" name="foto_descricao">
                            </div>
                            <a role="button" class="btn btn-outline-secondary fileinput-exists" data-reset="fileinput">Manter
                                original</a>
                            <a role="button" class="btn btn-outline-secondary fileinput-exists"
                               data-dismiss="fileinput">Apagar</a>
                        </div>
                    </div>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <!--            <div class="mb-3 row">-->
            <!--                <label for="photo_description" class="col-sm-2 col-form-label d-flex justify-content-end">Cabeçalho-->
            <!--                    relatórios</label>-->
            <!--                <div class="col-sm-10">-->
            <!--                    <input id="photo_description" name="foto_descricao" type="file" class="form-control">-->
            <!--                    <div class="invalid-feedback"></div>-->
            <!--                </div>-->
            <!--            </div>-->


            <?php if ($auth->tipo == UsuarioTipoEnum::FUNCIONARIO->value): ?>
                <div class="mb-3 row">
                    <label for="nome_banco" class="col-sm-2 col-form-label d-flex justify-content-end">Nome
                        banco</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="nome_banco" name="nome_banco"
                               value="<?= $auth->nome_banco ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="agencia_bancaria"
                           class="col-sm-2 col-form-label d-flex justify-content-end">Agência</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="agencia_bancaria" name="agencia_bancaria"
                               value="<?= $auth->agencia_bancaria ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                    <label for="conta_bancaria" class="col-sm-1 col-form-label d-flex justify-content-end">Conta</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" id="conta_bancaria" name="conta_bancaria"
                               value="<?= $auth->conta_bancaria ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="operacao_conta_bancaria" class="col-sm-2 col-form-label d-flex justify-content-end">Operação
                        conta</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="operacao_conta_bancaria"
                               name="operacao_conta_bancaria" value="<?= $auth->operacao_conta_bancaria ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tipo_conta_bancaria" class="col-sm-2 col-form-label d-flex justify-content-end">Tipo
                        conta</label>
                    <div class="col-auto">
                        <?= form_dropdown('tipo_conta_bancaria', $tiposContaBancaria, $auth->tipo_conta_bancaria, 'class="form-select" id="tipo_conta_bancaria" aria-label="Default select example"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <label for="pessoa_conta_bancaria" class="col-sm-2 col-form-label d-flex justify-content-end">Pessoa
                        conta</label>
                    <div class="col-auto">
                        <?= form_dropdown('pessoa_conta_bancaria', $tiposPessoa, $auth->pessoa_conta_bancaria, 'class="form-select" id="pessoa_conta_bancaria" aria-label="Default select example"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="mb-3 row">
                    <label for="status" class="col-sm-2 col-form-label d-flex justify-content-end">Situação</label>
                    <div class="col-sm-2">
                        <?= form_dropdown('status', $empresasStatus, $auth->status, 'class="form-select" id="status" aria-label="Default select example"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   id="visualizacao_pilula_conhecimento" <?= $auth->visualizacao_pilula_conhecimento ? 'checked' : '' ?>>
                            <label class="form-check-label" for="visualizacao_pilula_conhecimento">Visualizar Pílulas de
                                Conhecimento na tela inicial </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="cor_tema" class="col-sm-2 col-form-label d-flex justify-content-end">Cor de fundo do
                        tema</label>
                    <div class="col-auto">
                        <input id="cor_tema" name="cor_tema" type="color" class="form-control form-control-color"
                               value="<?= $auth->cor_tema ?>" title="Clique para selecionar a cor">
                    </div>
                    <label for="cor_texto" class="col-sm-auto col-form-label d-flex justify-content-end">Cor dos
                        elementos do tema</label>
                    <div class="col-auto">
                        <input id="cor_texto" name="cor_texto" type="color" class="form-control form-control-color"
                               value="<?= $auth->cor_texto ?>" title="Clique para selecionar a cor">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tipo_tela_inicial" class="col-sm-2 col-form-label d-flex justify-content-end">Fundo da
                        tela inicial</label>
                    <div class="col-sm-3">
                        <?= form_dropdown('tipo_tela_inicial', $tiposTelaInicial, $auth->tipo_tela_inicial, 'class="form-select" id="tipo_tela_inicial" aria-label="Default select example"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="imagem_fundo" class="col-sm-2 col-form-label d-flex justify-content-end">Imagem
                        fundo</label>
                    <div class="col-sm-10">
                        <div class="fileinput fileinput-<?= $auth->imagem_fundo?->isFile() ? 'exists' : 'new' ?>"
                             data-provides="fileinput">
                            <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                            </div>
                            <div class="fileinput-preview fileinput-exists img-thumbnail"
                                 style="max-width: 200px; max-height: 150px;">
                                <img data-src="" alt="Sem imagem" src="<?= $auth->imagem_fundo?->getUrl() ?>">
                            </div>
                            <div>
                                <div class="btn btn-outline-secondary btn-file">
                                    <span class="fileinput-new">Selecionar imagem</span>
                                    <span class="fileinput-exists">Trocar imagem</span>
                                    <input type="hidden" value="<?= $auth->imagem_fundo ?>" name="foto">
                                    <input type="file" name="imagem_fundo">
                                </div>
                                <a role="button" class="btn btn-outline-secondary fileinput-exists"
                                   data-reset="fileinput">Manter original</a>
                                <a role="button" class="btn btn-outline-secondary fileinput-exists"
                                   data-dismiss="fileinput">Apagar</a>
                            </div>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="video_fundo" class="col-sm-2 col-form-label d-flex justify-content-end">Vídeo de
                        fundo (.mp4)</label>
                    <div class="col-sm-10">
                        <div class="fileinput fileinput-<?= $auth->video_fundo?->isFile() ? 'exists' : 'new' ?> input-group"
                             data-provides="fileinput">
                            <div class="input-group-append">
                                <span class="input-group-text fileinput-exists" data-reset="fileinput">
                                  Manter original
                                </span>
                                <span class="input-group-text fileinput-exists" data-dismiss="fileinput">
                                  Apagar
                                </span>
                                <div class="input-group-text btn-file">
                                    <span class="fileinput-new">Selecionar vídeo</span>
                                    <span class="fileinput-exists">Trocar vídeo</span>
                                    <input type="hidden" value="<?= $auth->video_fundo ?>" name="video_fundo">
                                    <input type="file" name="video_fundo">
                                </div>
                            </div>
                            <span class="form-control" data-trigger="fileinput">
                                <span class="fileinput-filename"><?= $auth->video_fundo ?></span>
                            </span>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="assinatura_digital" class="col-sm-2 col-form-label d-flex justify-content-end">Assinatura
                        digital (certificado de treinamento)</label>
                    <div class="col-sm-10">
                        <div class="fileinput fileinput-<?= $auth->assinatura_digital?->isFile() ? 'exists' : 'new' ?>"
                             data-provides="fileinput">
                            <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                            </div>
                            <div class="fileinput-preview fileinput-exists img-thumbnail"
                                 style="max-width: 200px; max-height: 150px;">
                                <img data-src="" alt="Sem imagem" src="<?= $auth->assinatura_digital?->getUrl() ?>">
                            </div>
                            <div>
                                <div class="btn btn-outline-secondary btn-file">
                                    <span class="fileinput-new">Selecionar imagem</span>
                                    <span class="fileinput-exists">Trocar imagem</span>
                                    <input type="hidden" value="<?= $auth->assinatura_digital ?>"
                                           name="assinatura_digital">
                                    <input type="file" name="assinatura_digital">
                                </div>
                                <a role="button" class="btn btn-outline-secondary fileinput-exists"
                                   data-reset="fileinput">Manter original</a>
                                <a role="button" class="btn btn-outline-secondary fileinput-exists"
                                   data-dismiss="fileinput">Apagar</a>
                            </div>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            <?php endif; ?>
            <!--            <div class="mb-3 row">-->
            <!--                <label for="digital_signature" class="col-sm-2 col-form-label d-flex justify-content-end">Assinatura-->
            <!--                    Digital (certificado de treinamento)</label>-->
            <!--                <div class="col-sm-10">-->
            <!--                    <input id="digital_signature" name="assinatura_digital" type="file" accept="image/*"-->
            <!--                           class="form-control">-->
            <!--                    <div class="invalid-feedback"></div>-->
            <!--                </div>-->
            <!--            </div>-->
            <div class="mb-3 row">
                <div class="col-sm-3 offset-2">
                    <button name="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
    <div class="modal fade" id="modal_senha" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100">Editar senha</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" id="form_senha" class="row">
                        <div class="col-12 mb-3">
                            <label for="inputPassword" class="form-label">Senha atual <i
                                        class="text-danger">*</i></label>
                            <div class="input-group">
                                <input type="text" name="senha" class="form-control new-password" id="inputPassword"
                                       aria-describedby="inputPassword-addon">
                                <button class="input-group-text px-1" type="button" id="inputPassword-addon">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="inputNewPassword" class="form-label">Nova senha <i
                                        class="text-danger">*</i></label>
                            <div class="input-group">
                                <input type="text" name="nova_senha" class="form-control new-password"
                                       id="inputNewPassword" aria-describedby="inputNewPassword-addon">
                                <button class="input-group-text px-1" type="button" id="inputNewPassword-addon">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="inputPasswordConfirmation" class="form-label">Confirmação da nova senha <i
                                        class="text-danger">*</i></label>
                            <div class="input-group">
                                <input type="text" name="confirmacao_nova_senha" class="form-control new-password"
                                       id="inputPasswordConfirmation"
                                       aria-describedby="inputPasswordConfirmation-addon">
                                <button class="input-group-text px-1" type="button"
                                        id="inputPasswordConfirmation-addon">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="btnSaveSenha" onclick="saveSenha()">
                        Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script type="module">
        const modalSenhaElement = document.getElementById('modal_senha')
        const modalSenha = new bootstrap.Modal('#modal_senha');

        window.editSenha = () => {
            $('#form_senha')[0].reset();
            $('#form_senha [name="id"]').val('');
            clearErrors('#form_senha');
            modalSenha.show();
        };

        window.saveSenha = () => {
            bootbox.dialog({
                centerVertical: true,
                animate: false,
                backdrop: true,
                title: 'Alteração de senha',
                message: 'ATENÇÃO: Após a confirmação, não será possível restaurar a senha anterior! Deseja continuar?',
                buttons: {
                    cancel: {
                        label: 'Não',
                        className: 'btn-secondary'
                    }, confirm: {
                        label: 'Sim',
                        className: 'btn-warning',
                        callback: () => {
                            $.ajax({
                                url: '<?= url_to('meu_perfil.atualizar_senha') ?>',
                                type: 'PUT',
                                data: $('#form_senha').serialize(),
                                dataType: 'json',
                                beforeSend: () => {
                                    clearErrors('#form_senha');
                                    $('#btnSaveSenha').text('Salvando...').attr('disabled', true);
                                },
                                success: (json, textStatus) => {
                                    if (textStatus === 'nocontent') {
                                        toastInfo('Não há alterações a serem salvas.');
                                    } else {
                                        toastSuccess(json.message);
                                        modalSenha.hide();
                                    }
                                },
                                error: event => {
                                    showErrors('#form_senha', event);
                                },
                                complete: () => {
                                    $('#btnSaveSenha').text('Salvar').attr('disabled', false);
                                }
                            });
                        }
                    }
                }
            });
        };

        modalSenhaElement.addEventListener('hidden.bs.modal', () => {
            $('.input-group:has(input) button').each((e, v) => {
                const input = $(v).parents('.input-group').find('input')[0];
                if (!input.className.includes('new-password')) {
                    input.className = 'form-control new-password';
                    v.innerHTML = '<i class="fa fa-eye">';
                }
            });
        });

        $('.ajax-upload').on('submit', e => {
            e.preventDefault();
            $.ajax({
                url: '<?= url_to('meu_perfil') ?>',
                type: 'POST',
                data: new FormData($('#form')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form');
                    $('#btnSave').text('<i class="fa fa-save"></i> Salvando...').attr('disabled', true);
                },
                success: (json, textStatus) => {
                    if (textStatus === 'nocontent') {
                        toastInfo('Não há alterações a serem salvas.');
                    } else {
                        toastSuccess(json.message);
                    }
                },
                error: event => {
                    showErrors('#form', event);
                },
                complete: () => {
                    $('#btnSave').text('<i class="fa fa-save"></i> Salvar').attr('disabled', false);
                }
            });
        });

    </script>
<?= $this->endSection() ?>