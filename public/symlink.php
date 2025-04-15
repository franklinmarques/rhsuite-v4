<?php

/**
 * Executar em um prompt de comando do Windows
 *
 * mklink /d C:\laragon\www\rhsuite-v4\public\uploads C:\laragon\www\rhsuite-v4\writable\uploads
 * mklink /d C:\laragon\www\rhsuite-v4\public\arquivos C:\laragon\www\ame\arquivos
 * mklink /d C:\laragon\www\rhsuite-v4\public\assets C:\laragon\www\ame\assets
 * mklink /d C:\laragon\www\rhsuite-v4\public\browser C:\laragon\www\ame\browser
 * mklink /d C:\laragon\www\rhsuite-v4\public\imagens C:\laragon\www\ame\imagens
 * mklink /d C:\laragon\www\rhsuite-v4\public\videos C:\laragon\www\ame\videos
 */
function run_symlink($target, $link, $msg): void
{
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $link = str_replace('/', '\\', $link);
        $target = str_replace('/', '\\', $target);
        $output = system("mklink /d $link $target");
//        echo "mklink /d $link $target<br>";
        if ($output) {
            echo "$msg<br>";
        }
    } else {
        if (symlink($target, $link)) {
            echo "$msg<br>";
        }
    }
}

$link = $_SERVER['DOCUMENT_ROOT'] . '/uploads';
$target = str_replace('public', 'writable', $link);
run_symlink($target, $link, 'Set Symlink default<br>');

//Link para arquivos legados
$legacyDocumentRoot = dirname($_SERVER['DOCUMENT_ROOT'], 2) . '/ame';

$link = $_SERVER['DOCUMENT_ROOT'] . '/arquivos';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
run_symlink($target, $link, 'Set Symlink legacy arquivos<br>');

$link = $_SERVER['DOCUMENT_ROOT'] . '/assets';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
run_symlink($target, $link, 'Set Symlink legacy assets<br>');

$link = $_SERVER['DOCUMENT_ROOT'] . '/browser';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
run_symlink($target, $link, 'Set Symlink legacy browser<br>');

$link = $_SERVER['DOCUMENT_ROOT'] . '/imagens';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
run_symlink($target, $link, 'Set Symlink legacy imagens<br>');

$link = $_SERVER['DOCUMENT_ROOT'] . '/videos';
$target = str_replace($_SERVER['DOCUMENT_ROOT'], $legacyDocumentRoot, $link);
run_symlink($target, $link, 'Set Symlink legacy videos<br>');

echo 'Symlink process finished';
