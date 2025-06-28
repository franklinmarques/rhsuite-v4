<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

function read_file(?string $filename = null): false|string|null
{
    $filepath = WRITEPATH . 'uploads/' . $filename;
    if (!is_file($filepath)) {
        return null;
    }
    $mime = mime_content_type($filepath);
    header("Content-Type: $mime");
    header('Content-disposition', 'inline; filename="' . $filename . '"');
    if (($file = file_get_contents($filepath)) === false) {
        return false;
    }
    return "data:$mime;base64, " . base64_encode($file);
}