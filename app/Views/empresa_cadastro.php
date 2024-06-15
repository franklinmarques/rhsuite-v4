<?php

use App\Entities\UsuarioEntity;
use Config\Services;

/**
 * @var UsuarioEntity $empresa
 * @var array $status
 * @var array $tipos_tela_inicial
 * @var array $max_colaboradores
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
    <style>
        #tree ul {
            margin-bottom: 0;
        }
    </style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['items' => ['empresas' => 'Empresas'], 'active' => $empresa->id ? 'Editar empresa' : 'Nova empresa']) ?>
    <div id="alert"></div>

    <section class="card border-secondary">
        <header class="card-header text-bg-default">
            <span><i class="fa fa-reorder"></i> <?= $empresa->id ? 'Editar empresa' : 'Nova empresa' ?></span>
        </header>
        <div class="card-body">
            <?= form_open('empresa.save', ['id' => 'form', 'data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload'], ['id' => "$empresa->id"]); ?>
            <?= csrf_field(); ?>
            <?php if ($empresa->id): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>
            <div class="mb-3 row">
                <label for="inputName" class="col-sm-2 col-form-label d-flex justify-content-end">Nome&nbsp;<i
                            class="text-danger">*</i></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputName" name="nome" value="<?= $empresa->nome ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <?php if ($empresa->id): ?>
                <div class="mb-3 row">
                    <label for="email" class="col-sm-2 col-form-label d-flex justify-content-end">Email&nbsp;<i
                                class="text-danger">*</i></label>
                    <div class="col">
                        <input type="email" class="form-control" id="email" name="email" value="<?= $empresa->email ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-warning" onclick="editSenha();"><i class="fa fa-lock"></i>
                            Editar senha
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <div class="mb-3 row">
                    <label for="inputName" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail <i
                                class="text-danger">*</i></label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" id="email" name="email" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="senha" class="col-sm-2 col-form-label d-flex justify-content-end">Senha <i
                                class="text-danger">*</i></label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <input type="password" class="form-control password" id="senha" name="senha"
                                   aria-describedby="senha-addon" autocomplete="off">
                            <button class="input-group-text px-1" type="button" id="senha-addon">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="confirmacao_senha" class="col-sm-2 col-form-label d-flex justify-content-end">Repita a
                        senha <i class="text-danger">*</i></label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <input type="password" class="form-control password" id="confirmacao_senha"
                                   name="confirmacao_senha" aria-describedby="confirmacao_senha-addon"
                                   autocomplete="off">
                            <button class="input-group-text px-1" type="button" id="confirmacao_senha-addon">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            <?php endif; ?>
            <div class="mb-3 row">
                <label for="status" class="col-sm-2 col-form-label d-flex justify-content-end">Situação</label>
                <div class="col-sm-auto">
                    <?= form_dropdown('status', $status, $empresa->status, 'id="status" class="form-select"') ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="max_colaboradores" class="col-sm-2 col-md-auto col-form-label d-flex justify-content-end">Quantidade
                    máxima de colaboradores</label>
                <div class="col-sm-3">
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" aria-describedby="max_colaboradores-addon"
                               name="max_colaboradores" id="max_colaboradores" step="1" min="0"
                               max="<?= $max_colaboradores ?>" value="<?= $empresa->max_colaboradores ?>">
                        <span class="input-group-text" id="max_colaboradores-addon"> de <?= $max_colaboradores ?></span>
                    </div>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Logo</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $empresa->foto?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="img-thumbnail fileinput-new" style="width: 200px; height: 150px;">
                        </div>
                        <div class="img-thumbnail fileinput-exists fileinput-preview"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $empresa->foto?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $empresa->foto ?>" name="foto">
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
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Foto descritiva</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $empresa->foto_descricao?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                        </div>
                        <div class="fileinput-preview fileinput-exists img-thumbnail"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $empresa->foto_descricao?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $empresa->foto_descricao ?>" name="foto_descricao">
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
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Imagem inicial</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $empresa->imagem_inicial?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                        </div>
                        <div class="fileinput-preview fileinput-exists img-thumbnail"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $empresa->imagem_inicial?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $empresa->imagem_inicial ?>" name="imagem_inicial">
                                <input type="file" name="imagem_inicial">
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
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Imagem de fundo</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $empresa->imagem_fundo?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
                        </div>
                        <div class="fileinput-preview fileinput-exists img-thumbnail"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $empresa->imagem_fundo?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $empresa->imagem_fundo ?>" name="imagem_fundo">
                                <input type="file" name="imagem_fundo">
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
            <div class="mb-3 row">
                <div class="col-sm-10 offset-sm-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" name="imagem_fundo_padrao"
                               id="imagem_fundo_padrao" <?= $empresa->imagem_fundo_padrao ? 'checked' : '' ?>>
                        <label class="form-check-label" for="imagem_fundo_padrao">
                            Usar imagem de fundo padrão
                        </label>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Assinatura digital</label>
                <div class="col-sm-10">
                    <div class="fileinput fileinput-<?= $empresa->assinatura_digital?->isFile() ? 'exists' : 'new' ?>"
                         data-provides="fileinput">
                        <div class="img-thumbnail fileinput-new" style="width: 200px; height: 150px;">
                        </div>
                        <div class="img-thumbnail fileinput-exists fileinput-preview"
                             style="max-width: 200px; max-height: 150px;">
                            <img data-src="" alt="Sem imagem" src="<?= $empresa->assinatura_digital?->getUrl() ?>">
                        </div>
                        <div>
                            <div class="btn btn-outline-secondary btn-file">
                                <span class="fileinput-new">Selecionar imagem</span>
                                <span class="fileinput-exists">Trocar imagem</span>
                                <input type="hidden" value="<?= $empresa->assinatura_digital ?>"
                                       name="assinatura_digital">
                                <input type="file" name="assinatura_digital">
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
            <div class="mb-3 row">
                <label for="url" class="col-sm-2 col-form-label d-flex justify-content-end">URL</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="url" name="url" value="<?= $empresa->url ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-10 offset-sm-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1"
                               name="visualizacao_pilula_conhecimento"
                               id="visualizacao_pilula_conhecimento" <?= $empresa->visualizacao_pilula_conhecimento ? 'checked' : '' ?>>
                        <label class="form-check-label" for="visualizacao_pilula_conhecimento">
                            Mostrar Pílulas de Conhecimento na tela inicial
                        </label>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-10 offset-sm-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" name="visualizacao_rodape"
                               id="visualizacao_rodape">
                        <label class="form-check-label"
                               for="visualizacao_rodape" <?= $empresa->visualizacao_rodape ? 'checked' : '' ?>>
                            Mostrar rodapé na página de login
                        </label>
                    </div>
                </div>
            </div>
            <hr>
            <fieldset>
                <legend><small>Sistema de gerenciamento de acesso às funcionalidades da Plataforma</small></legend>
                <div id="tree" class="tree mt-5">
                    <?php foreach (Services::menu()::getMenu($empresa->tipo) as $i => $menu): ?>
                        <?php if (!empty($menu['hide'])) continue; ?>
                        <ul>
                            <li>
                                <?php $value = array_key_exists('value', $menu) ? " value='{$menu['value']}'" : ''; ?>
                                <?= "<input type='checkbox' name='hash_acesso[{$menu['id']}]' class='form-check-input' id='$i'$value> <i class='fa fa-folder-open text-warning'></i> <label class='form-check-label' for='$i'>{$menu['title']}</label>"; ?>
                                <?php if (array_key_exists('children', $menu) and !empty($menu['showChildren'])): ?>
                                    <ul>
                                        <?php foreach ($menu['children'] as $c => $child): ?>
                                            <li>
                                                <?= "<input type='checkbox' name='hash_acesso[{$menu['id']}][]' class='form-check-input' id='$i-$c' value='{$child['value']}'> <i class='fa fa-file text-secondary'></i> <label class='form-check-label' for='$i-$c'>{$child['title']}</label>"; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        </ul>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <hr>
            <div class="row justify-content-between">
                <div class="col">
                    <button class="btn btn-secondary" onclick="history.back()">
                        <i class="fa fa-arrow-circle-left"></i> Voltar
                    </button>
                    <button id="btnSalvar" class="btn btn-success float-end">Salvar</button>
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
                            <label for="nova_senha" class="form-label">Nova senha <i class="text-danger">*</i></label>
                            <div class="input-group">
                                <input type="password" class="form-control password" id="nova_senha" name="senha"
                                       aria-describedby="nova_senha-addon" autocomplete="off">
                                <button class="input-group-text px-1" type="button" id="nova_senha-addon">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="nova_confirmacao_senha" class="form-label">Confirmação de nova senha <i
                                        class="text-danger">*</i></label>
                            <div class="input-group">
                                <input type="password" name="confirmacao_senha" class="form-control password"
                                       id="nova_confirmacao_senha" aria-describedby="nova_confirmacao_senha-addon"
                                       autocomplete="off">
                                <button class="input-group-text px-1" type="button" id="nova_confirmacao_senha-addon">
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
        const modalSenha = new bootstrap.Modal(modalSenhaElement);

        let hash_acesso = <?= json_encode($empresa->hash_acesso) ?>;
        if (hash_acesso !== null) {
            $.each(hash_acesso, (i, item) => {
                if (!Array.isArray(item)) {
                    $('input[name="hash_acesso[' + i + ']"][value="' + item + '"]').trigger('click');
                } else if (item.length > 0) {
                    $('input[name="hash_acesso[' + i + ']"]').trigger('click');
                    $.each(item, (a, value) => {
                        $('input[name="hash_acesso[' + i + '][]"][value="' + value + '"]').trigger('click');
                    });
                }
            });
        }

        $('#tree input[type="checkbox"]').on('change', e => {
            let checked = e.currentTarget.checked,
                container = $(e.currentTarget.parentElement);

            const checkSiblings = el => {
                let parent = el.parent().parent(),
                    total = 1,
                    totalChecked = checked ? 1 : 0;
                el.siblings().each((i, e) => {
                    total += $(e).children('input[type=checkbox]').length;
                    totalChecked += $(e).children('input[type=checkbox]:checked').length;
                });
                const indeterminate = total !== totalChecked && totalChecked > 0
                parent.children('input[type="checkbox"]').prop({
                    indeterminate: indeterminate,
                    checked: indeterminate ? false : checked
                });
            };
            checkSiblings(container);

            container.find('input[type="checkbox"]').prop({
                indeterminate: false,
                checked: checked
            });
        });

        modalSenhaElement.addEventListener('hidden.bs.modal', () => {
            $('.input-group:has(input.password) button').each((e, v) => {
                const input = $(v).parents('.input-group').find('input')[0];
                if (input.type !== 'password') {
                    input.type = 'password';
                    v.innerHTML = '<i class="fa fa-eye">';
                }
            });
        });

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
                                url: '<?= url_to('empresas.update_password', $empresa->id) ?>',
                                type: 'PUT',
                                data: $('#form_senha').serialize(),
                                dataType: 'json',
                                beforeSend: () => {
                                    clearErrors('#form_senha');
                                    $('#btnSaveSenha').text('Salvando...').attr('disabled', true);
                                },
                                success: json => {
                                    toastSuccess(json.message);
                                    modalSenha.hide();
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

        $('.ajax-upload').on('submit', e => {
            e.preventDefault();
            $.ajax({
                url: '<?= url_to('empresas.update', $empresa->id) ?>',
                type: 'POST',
                data: new FormData($('#form')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form');
                    $('#btnSave').text('Salvando...').attr('disabled', true);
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
                    $('#btnSave').text('Salvar').attr('disabled', false);
                }
            });
        });

    </script>
<?= $this->endSection() ?>