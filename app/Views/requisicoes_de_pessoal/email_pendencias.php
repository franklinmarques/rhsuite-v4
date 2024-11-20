<?php
/**
 * @var string $mensagem
 */
?>

<?= $this->extend('layout/email') ?>

<?= $this->section('header') ?>
<?= session('nome_empresa') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<p><?= $mensagem ?></p>
<?= $this->endSection() ?>
