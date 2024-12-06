<?php

use App\Enums\RecrutamentoModelo\TipoEnum;

/**
 * @var int $id
 * @var int $id_modelo
 * @var string $nome
 * @var string $tipo
 * @var string $pergunta
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['modelos_de_testes_online' => 'Modelos de Testes de Seleção'],
    'active' => ' Interpretação de Texto'
]) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i>  Interpretação de texto - <?= $nome ?></span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col">
                <button class="btn btn-sm btn-secondary" onclick="limpar()">
                    <i class="fa fa-times"></i> Limpar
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
            <?= form_open(url_to('modelos_de_testes_online_instrucoes.save', $id_modelo), 'class="form-horizontal" id="form_texto"', ['id' => $id]); ?>
            <?= csrf_field() ?>
            <div class="row">
                <div class="col">
                    <label for="pergunta" class="form-label">Instruções: digite ou cole o texto a ser interpretado na
                        janela abaixo.</label>
                    <?php if ($tipo === TipoEnum::DIGITACAO->value): ?>
                        <textarea name="pergunta" id="pergunta" class="form-control" rows="16"
                                  placeholder="Insira o texto para o teste de digitação aqui."><?= $pergunta; ?></textarea>
                    <?php elseif ($tipo === TipoEnum::INTERPRETACAO->value): ?>
                        <textarea name="pergunta" id="pergunta" class="form-control" rows="16"
                                  placeholder="Insira o texto para o teste de interpretação aqui."><?= $pergunta; ?></textarea>
                    <?php endif; ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    window.save = () => {
        $('#form_texto')[0].submit();
    }

    window.limpar = () => {
        $('#pergunta').val('');
    }
</script>
<?= $this->endSection() ?>
