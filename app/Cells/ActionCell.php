<?php

namespace App\Cells;

class ActionCell
{
    public static function goTo($href, $title, $text = '', $icon = '', $disabled = false): string
    {
        $link = self::open($href, $title, $text, $icon, $disabled);
        return str_replace(' target="_blank"', '', $link);
    }

    public static function open($href, $title, $text = '', $icon = '', $disabled = false): string
    {
        $href = $disabled ? '' : 'href="' . $href . '" target="_blank"';
        $disabled = $disabled ? 'disabled ' : '';
        $icon = $icon ? '<i class="fa fa-' . $icon . '"></i> ' : '';
        return '<a class="btn btn-default ' . $disabled . 'px-1 py-0" ' . $href . ' title="' . $title . '">' . $icon . $text . '</a> ';
    }

    public static function call(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('call', $onclick, $title, $text, $disabled);
    }

    public static function run(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('run', $onclick, $title, $text, $disabled);
    }

    public static function new(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('new', $onclick, $title, $text, $disabled);
    }

    public static function show(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('show', $onclick, $title, $text, $disabled);
    }

    public static function edit(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('edit', $onclick, $title, $text, $disabled);
    }

    public static function update(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('update', $onclick, $title, $text, $disabled);
    }

    public static function delete(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('delete', $onclick, $title, $text, $disabled);
    }

    private static function setEvent(string $event, string $onclick, string $title, string $text, bool $disabled): string
    {
        $btn = match ($event) {
            'call', 'run', 'new', 'show', 'edit' => 'btn-primary',
            'update' => 'btn-success',
            'warning' => 'btn-warning',
            'delete' => 'btn-danger',
            default => 'btn-default',
        };
        $icon = match ($event) {
            'new' => '<i class="fa fa-plus"></i> ',
            'show' => '<i class="fa fa-eye"></i> ',
            'edit' => '<i class="fa fa-pencil"></i> ',
            'delete' => '<i class="fa fa-trash"></i> ',
            default => '',
        };
        $onclick = $disabled ? 'disabled' : 'onclick="' . $onclick . '"';
        return '<button class="btn ' . $btn . ' px-1 py-0" ' . $onclick . ' title="' . $title . '">' . $icon . $text . '</button> ';
    }
}
