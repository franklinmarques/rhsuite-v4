<?php
/**
 * @var string $nomeEmpresa
 * @var string $saudacao
 * @var string $nome
 * @var string $urlRedefinicaoSenha
 */
?>

<?= $this->extend('layout/email') ?>

<?= $this->section('header') ?>
<?= $nomeEmpresa ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2>Redefinição de senha</h2>
<hr/>
<p><?= $saudacao ?> <?= $nome ?>,</p>
<p>Para alterar sua senha, acesso o endereço abaixo:</p>
<p><a href='<?= $urlRedefinicaoSenha ?>' target="_blank"><?= $urlRedefinicaoSenha ?></a></p>
<p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>
<?= $this->endSection() ?>
