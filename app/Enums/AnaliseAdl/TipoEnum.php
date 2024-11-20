<?php

namespace App\Enums\AnaliseAdl;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: string
{
    use EnumLabelsTrait;

    case PRODUTO = 'P';
    case PORTFOLIO = 'U';

    public function label(): string
    {
        return match ($this) {
            self::PRODUTO => 'Produto',
            self::PORTFOLIO => 'Portfólio',
        };
    }
}
