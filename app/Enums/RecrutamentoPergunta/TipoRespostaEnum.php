<?php

namespace App\Enums\RecrutamentoPergunta;

use App\Enums\EnumLabelsTrait;

enum TipoRespostaEnum: string
{
    use EnumLabelsTrait;

    case ABERTA = 'A';
    case NUMERICA = 'N';
    case UNICA_ESCOLHA = 'U';
    case MULTIPLA_ESCOLHA = 'M';
    case VERDADEIRO_FALSO = 'V';

    public function label(): string
    {
        return match ($this) {
            self::ABERTA => 'Aberta (texto dissertativo)',
            self::NUMERICA => 'Aberta (somente números)',
            self::UNICA_ESCOLHA => 'Optativa (única escolha)',
            self::MULTIPLA_ESCOLHA => 'Optativa (múltipla escolha)',
            self::VERDADEIRO_FALSO => 'Verdadeiro/falso',
        };
    }
}
