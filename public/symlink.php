<?php

$link = $_SERVER['DOCUMENT_ROOT'] . '/uploads';
$target = str_replace('public', 'writable', $link);
symlink($target, $link);
echo 'Symlink process successfully completed';
