<?php

use App\Entities\RecrutamentoModeloEntity;

/**
 * @var RecrutamentoModeloEntity $modelo
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['modelos_de_testes_online' => 'Modelos de Testes de Seleção'],
    'active' => 'Instruções'
]) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Instruções - <?= $modelo->nome ?></span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_audio">
                    <i class="fa fa-microphone"></i> Gravar áudio
                </button>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-success" onclick="save()">
                    <i class="fa fa-save"></i> Salvar
                </button>
            </div>
        </div>
        <div class="row-col">
            <div id="alert"></div>
            <?= form_open(url_to('modelos_de_testes_online_instrucoes.save', $modelo->id), 'class="form-horizontal" id="form"'); ?>
            <?= csrf_field() ?>
            <div id="box-ckeditor">
                <label for="instrucoes">Digite ou copie no espaço de edição abaixo o texto que servirá de referência
                    para este teste.</label>
                <textarea name="instrucoes" id="instrucoes" class="form-control"
                          rows="1"><?= $modelo->instrucoes; ?></textarea>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_audio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-normal w-100">Gravação de áudio</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_audio" class="row">
                    <audio id="audio" controls="" class="w-100" src=""></audio>
                    <div id="times" class="text-center my-3">
                        <span id="stopwatch" class="display-2">00:00:00</span>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-outline-primary"><i class="fa fa-record-vinyl"></i>
                            Gravar
                        </button>
                        <button type="button" class="btn btn-outline-danger"><i class="fa fa-times"></i> Limpar
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="saveTeste()"><i
                                    class="fa fa-save"></i> Salvar
                        </button>
                    </div>
                    <div id="container-audio" style="padding:1em 2em; font-weight: bolder;"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    ClassicEditor.create(document.getElementById('instrucoes'))
        .then(editor => {
            editor.ui.view.editable.element.style.height = '400px';
        })
        .catch(error => {
            console.error(error);
        });
</script>
<?= $this->endSection() ?>
