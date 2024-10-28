<?php

namespace App\Enums\RequisicaoDePessoal;

use App\Enums\EnumLabelsTrait;

enum TipoVagaEnum: string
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