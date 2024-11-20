<?php

use App\Entities\PesquisaModeloEntity;

/**
 * @var PesquisaModeloEntity $modelo
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Instruções para pesquisa de <?= $modelo->nome ?></span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button id="gravar_audio" class="btn btn-primary disabled" onclick="addModelo()"><i
                            class="fa fa-microphone" data-bs-toggle="modal" data-bs-target="#modalModelo"></i> Gravar
                    áudio
                </button>
            </div>
            <div class="col text-end">
                <button id="btnBack" class="btn btn-outline-secondary" onclick="history.back()"><i
                            class="fa fa-arrow-left"></i> Voltar
                </button>
                <button class="btn btn-success" onclick="save()"><i class="fa fa-save"></i> Salvar</button>
            </div>
        </div>
        <div class="row-col">
            <div id="alert"></div>
            <?= form_open('pesquisas/modelos/salvar-instrucoes', 'data-aviso="alert" class="form-horizontal ajax-upload" id="form"', ['id' => "$modelo->id"]); ?>
            <?= csrf_field() ?>
            <div id="box-ckeditor">
                <label for="instrucoes">Digite ou copie no espaço de edição abaixo o texto que servirá de referência
                    para este teste</label>
                <textarea name="instrucoes" id="instrucoes" class="form-control"
                          rows="1"><?= $modelo->instrucoes; ?></textarea>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    $('#btnBack').prop('disabled', history.length <= 1);

    ClassicEditor
        .create(document.getElementById('instrucoes'), {
            // language: 'pt-br'
        }).then(editor => {
        editor.ui.view.editable.element.style.height = '400px';
    })
        .catch(error => {
            console.error(error);
        });

    $('.ajax-upload').on('submit', e => {
        e.preventDefault();
        $.ajax({
            url: '<?= url_to('pesquisas.modelos.update', $modelo->id) ?>',
            type: 'PUT',
            data: new FormData($('#form')[0]),
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form');
                $('#btnSave').html('<i class="fa fa-save"></i> Salvando...');
            },
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                }
            },
            error: event => {
                showErrors('#form', event);
            },
            complete: () => {
                $('#btnSave').html('<i class="fa fa-save"></i> Salvar');
            }
        });
    });

</script>
<?= $this->endSection() ?>
