<?php
/**
 * @var string $type
 * @var string $name
 * @var string $id
 * @var string $path
 * @var string $value
 * @var string $accept
 * @var bool $required
 */
?>
<div>
    <?php if ($type === 'imagem'): ?>
        <div id="<?= $id ?>" class="fileinput fileinput-<?= strlen($path) > 0 ? 'exists' : 'new' ?>"
             data-provides="fileinput">
            <div class="fileinput-new img-thumbnail" style="width: 200px; height: 150px;">
            </div>
            <div class="ffileinput-exists fileinput-preview img-thumbnail"
                 style="max-width: 200px; max-height: 150px;">
                <img data-src="" alt="Sem imagem" src="<?= $path ?>">
            </div>
            <div>
                <div class="btn btn-outline-secondary btn-file">
                    <span class="fileinput-new">Selecionar imagem</span>
                    <span class="fileinput-exists">Trocar imagem</span>
                    <input type="hidden" value="<?= $value ?>" name="<?= $name ?>">
                    <input type="file"
                           name="<?= $name ?>"<?= ($accept ? " accept=\"$accept\"" : 'image/*') . ($required ? ' required' : '') ?>>
                </div>
                <a role="button" class="btn btn-outline-secondary fileinput-exists" data-reset="fileinput">Manter
                    original</a>
                <a role="button" class="btn btn-outline-secondary fileinput-exists"
                   data-dismiss="fileinput">Apagar</a>
            </div>
        </div>
    <?php else: ?>
        <div id="<?= $id ?>" class="fileinput fileinput-<?= strlen($path) > 0 ? 'exists' : 'new' ?> input-group"
             data-provides="fileinput">
            <div class="input-group-append">
                <div class="input-group-text btn-file">
                    <span class="fileinput-new">Selecionar <?= $type ?></span>
                    <span class="fileinput-exists">Trocar <?= $type ?></span>
                    <input type="hidden" value="<?= $value ?>" name="<?= $name ?>">
                    <input type="file"
                           name="<?= $name ?>"<?= ($accept ? " accept=\"$accept\"" : '') . ($required ? ' required' : '') ?>>
                </div>
                <div class="input-group-text fileinput-exists" data-reset="fileinput">
                    Redefinir
                </div>
                <div class="input-group-text fileinput-exists" data-dismiss="fileinput" title="Apagar">
                    <i class="fa fa-times"></i>
                </div>
            </div>
            <div class="form-control" data-trigger="fileinput">
                <span class="fileinput-filename"><?= $value ?></span>
            </div>
        </div>
    <?php endif; ?>
</div>
