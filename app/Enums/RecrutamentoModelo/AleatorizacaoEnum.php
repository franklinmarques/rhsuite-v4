<?php

namespace App\Enums\RecrutamentoModelo;

use App\Enums\EnumLabelsTrait;

enum AleatorizacaoEnum: string
{
    use EnumLabelsTrait;

    case PERGUNTAS = 'P';
    case ALTERNATIVAS = 'A';
    case TUDO = 'T';

    public function label(): string
    {
        return match ($this) {
            self::PERGUNTAS => 'Perguntas',
            self::ALTERNATIVAS => 'Alternativas',
            self::TUDO => 'Tudo',
        };
    }
}
