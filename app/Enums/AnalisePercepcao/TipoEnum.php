<?php

namespace App\Enums\AnalisePercepcao;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: string
{
    use EnumLabelsTrait;

    case INDIVIDUAL = 'I';
    case GRUPO = 'G';

    public function label(): string
    {
        return match ($this) {
            self::INDIVIDUAL => 'Individual',
            self::GRUPO => 'Grupo',
        };
    }
}
