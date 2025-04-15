<?php

namespace App\Cells;

class ButtonCell
{
    /**
     * Cria botão default de ir para outra página na mesma aba.
     *
     * @param string $href
     * @param string $title
     * @param string $text
     * @param string $icon
     * @param bool $disabled
     * @return string
     */
    public static function goTo(string $href, string $title, string $text = '', string $icon = '', bool $disabled = false): string
    {
        $link = self::open($href, $title, $text, $icon, $disabled);
        return str_replace(' target="_blank"', '', $link);
    }

    /**
     * Cria botão default de abrir página em uma nova aba.
     *
     * @param string $href
     * @param string $title
     * @param string $text
     * @param string $icon
     * @param bool $disabled
     * @return string
     */
    public static function open(string $href, string $title, string $text = '', string $icon = '', bool $disabled = false): string
    {
        $href = $disabled ? '' : 'href="' . $href . '" target="_blank"';
        $disabled = $disabled ? 'disabled ' : '';
        $icon = $icon ? '<i class="fa fa-' . $icon . '"></i> ' : '';
        return '<a class="btn btn-default ' . $disabled . 'px-1 py-0" ' . $href . ' title="' . $title . '">' . $icon . $text . '</a> ';
    }

    /**
     * Cria botão azul de imprimir arquivo a partir de uma nova aba.
     *
     * @param string $href
     * @param string $title
     * @param string $text
     * @param string $icon
     * @param bool $disabled
     * @return string
     */
    public static function print(string $href, string $title, string $text = '', string $icon = 'print', bool $disabled = false): string
    {
        $href = $disabled ? '' : 'href="' . $href . '" target="_blank"';
        $disabled = $disabled ? 'disabled ' : '';
        $icon = $icon ? '<i class="fa fa-' . $icon . '"></i> ' : '';
        return '<a class="btn btn-primary ' . $disabled . 'px-1 py-0" ' . $href . ' title="' . $title . '">' . $icon . $text . '</a> ';
    }

    /**
     * Cria botão azul sem ícone.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function call(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('call', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão padrão sem ícone.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function run(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('run', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão azul de adicionar.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function new(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('new', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão azul de exibir.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function show(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('show', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão azul com ícone de edição.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function edit(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('edit', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão verde para alteração de dados comuns.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function update(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('update', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão amarelo para alteração de dados sensíveis.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function warning(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('warning', $onclick, $title, $text, $disabled);
    }

    /**
     * Cria botão vermelho com ícone de exclusão.
     *
     * @param string $onclick
     * @param string $title
     * @param string $text
     * @param bool $disabled
     * @return string
     */
    public static function delete(string $onclick, string $title, string $text = '', bool $disabled = false): string
    {
        return self::setEvent('delete', $onclick, $title, $text, $disabled);
    }

    private static function setEvent(string $event, string $onclick, string $title, string $text, bool $disabled): string
    {
        $btn = match ($event) {
            'call', 'new', 'show', 'edit' => 'btn-primary',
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
            'print' => '<i class="fa fa-print"></i> ',
            default => '',
        };
        if (strlen($icon) && strlen($text)) {
            $btn .= ' text-nowrap';
        }
        $onclick = $disabled ? 'disabled' : 'onclick="' . $onclick . '"';
        return '<button class="btn ' . $btn . ' px-1 py-0" ' . $onclick . ' title="' . $title . '">' . $icon . $text . '</button> ';
    }
}
