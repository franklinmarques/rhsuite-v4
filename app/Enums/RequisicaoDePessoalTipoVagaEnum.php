<?php

namespace App\Enums;

enum RequisicaoDePessoalTipoVagaEnum: string
{
    use EnumLabelsTrait;

    case INTERNA = 'I';
    case EXTERNA = 'E';

    public function label(): string
    {
        return match ($this) {
            self::INTERNA => 'Interna',
            self::EXTERNA => 'Externa',
        };
    }
}