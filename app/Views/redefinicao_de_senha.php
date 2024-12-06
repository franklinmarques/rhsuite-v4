<?php

/**
 * @var null|string $token
 * @var null|string $email
 * @var null|string $erro
 */
?>

<?= $this->extend('layout/guest') ?>

<?= $this->section('styles') ?>
<style>
    .btn {
        border: var(--bs-border-width) solid #4d4e72;
    }

    #email {
        cursor: not-allowed;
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

<div class="login-wrapper" x-data="{error: null, logged: null, onSubmit: false}">
    <div id="alert" style="margin: 10px auto;">
        <div class="alert alert-success" role="alert" x-show="logged !== null" x-transition>
            <i class="fa fa-exclamation-circle"></i>
            <span x-html="logged"></span>
        </div>
        <div class="alert alert-danger" role="alert" x-show="error !== null" x-transition>
            <i class='fa fa-exclamation-triangle'></i>
            <span x-html="error"><?= $erro ?></span>
        </div>
    </div>

    <div class="card border-secondary">
        <div class="card-header text-bg-default">
            <h5> Redefina a sua senha</h5>
        </div>
        <div class="card-body">
            <form id="form" method="post" data-aviso="alert" class="ajax-simple"
                  @submit.prevent="ajaxForm($el, $data)"
                  action="<?= url_to('redefinicao_de_senha') ?>" autocomplete="off">
                <input type="hidden" name="token" value="<?= $token ?>">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="email-addon"><i class="fa fa-user"></i></span>
                    <div class="form-floating">
                        <input type="email" name="email" id="email" class="form-control" placeholder="E-mail"
                               aria-label="E-mail" aria-describedby="email-addon" autocomplete="off"
                               value="<?= $email ?>" readonly="">
                        <label for="email">E-mail</label>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="password-addon"><i class="fa fa-lock"></i></span>
                    <div class="form-floating">
                        <input type="password" name="nova_senha" id="nova_senha" class="form-control password"
                               placeholder="Nova senha" aria-label="Nova senha" aria-describedby="password-addon"
                               autocomplete="new-password">
                        <label for="nova_senha">Nova senha</label>
                    </div>
                    <button type="button" class="input-group-text px-1"><i class="fa fa-eye"></i></button>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="password-addon"><i class="fa fa-lock"></i></span>
                    <div class="form-floating">
                        <input type="password" name="confirmacao_nova_senha" id="confirmacao_nova_senha"
                               class="form-control password" placeholder="Confirmação de nova senha"
                               aria-label="Confirmação de nova senha" aria-describedby="password-addon"
                               autocomplete="new-password">
                        <label for="confirmacao_nova_senha">Confirmação de nova senha</label>
                    </div>
                    <button type="button" class="input-group-text px-1"><i class="fa fa-eye"></i></button>
                </div>

                <div class="form-group">
                    <div class="controls">
                        <button id="btnLogin" class="btn btn-default form-control" :disabled="onSubmit">
                            <span class="spinner-border spinner-border-sm" role="status" x-show="onSubmit">
                                <span class="visually-hidden">Carregando...</span>
                            </span> Confirmar
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer">
            <a class="link-underline link-underline-opacity-0 link-underline-opacity-100-hover"
               href="<?= url_to('login') ?>"><i class="fa fa-arrow-left"></i> Entrar como uma conta diferente</a>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    let aviso = $('#alert');

    window.ajaxForm = (form, props) => {
        $.ajax({
            url: form.action,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            global: false,
            beforeSend: () => {
                $('html, body').animate({scrollTop: 0}, 1500);
                aviso.slideDown();
                props.onSubmit = true;
                props.error = props.logged = null;
            },
            success: data => {
                props.logged = data.message;
                aviso.fadeIn('slow', () => {
                    setTimeout(() => {
                        window.location = data.redirect
                    }, 2000)
                });
            },
            error: jqXHR => {
                aviso.fadeIn('slow', () => {
                    if (jqXHR.status === 422) {
                        props.error = Object.values(jqXHR.responseJSON.error).join('<br>');
                    } else {
                        props.error = jqXHR.responseJSON.error;
                    }
                });
                props.onSubmit = false;
            }
        })
    }
</script>
<?= $this->endSection() ?>
