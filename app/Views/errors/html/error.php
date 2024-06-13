<?php

/**
 * @var int $statusCode
 * @var string $statusText
 * @var string $message
 */

service('menu')->setTitle($statusCode);
?>

<?php if (session('logado')): ?>

    <?php $this->extend('layout/default') ?>

    <?php $this->section('content') ?>
    <div style="text-align: center; margin-top: 4rem;">
        <h1><?= "$statusCode - $statusText" ?></h1>

        <p style="font-size: 1.4rem;">
            <?= nl2br(esc($message)) ?>
        </p>
    </div>
    <?php $this->endSection() ?>

<?php else: ?>

    <?php $this->extend('layout/guest') ?>

    <?php $this->section('content') ?>
    <div style="text-align: center; margin-top: 4rem;">
        <h1><?= "$statusCode - $statusText" ?></h1>

        <p style="font-size: 1.4rem; margin-bottom: 4rem;">
            <?= nl2br(esc($message)) ?>
        </p>
        <a class="btn btn-default" href="<?= site_url('login') ?>">Acessar o portal</a>
    </div>
    <?php $this->endSection() ?>

<?php endif; ?>
