<?php

$link = $_SERVER['DOCUMENT_ROOT'] . '/uploads';
$target = str_replace('public', 'writable', $link);
symlink($target, $link);
echo 'Set Symlink default<br>';

//Link para arquivos legados
$legacyDocumentRoot = dirname($_SERVER['DOCUMENT_ROOT'], 2) . '/ame';

$link = $_SERVER['DOCUMENT_ROOT'] . '/arquivos';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
symlink($target, $link);
echo 'Set Symlink legacy arquivos<br>';

$link = $_SERVER['DOCUMENT_ROOT'] . '/assets';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
symlink($target, $link);
echo 'Set Symlink legacy assets<br>';

$link = $_SERVER['DOCUMENT_ROOT'] . '/browser';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
symlink($target, $link);
echo 'Set Symlink legacy browser<br>';

$link = $_SERVER['DOCUMENT_ROOT'] . '/imagens';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
symlink($target, $link);
echo 'Set Symlink legacy imagens<br>';

$link = $_SERVER['DOCUMENT_ROOT'] . '/videos';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
symlink($target, $link);
echo 'Set Symlink legacy videos<br>';

echo 'Symlink process successfully completed';
