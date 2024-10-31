<?php

namespace App\Enums\GestaoDeVaga;

use App\Enums\EnumLabelsTrait;

enum StatusEnum: int
{
    use EnumLabelsTrait;

    case ABERTA = 1;
    case FECHADA = 0;

    public function label(): string
    {
        return match ($this) {
            self::ABERTA => 'Aberta',
            self::FECHADA => 'Fechada',
        };
    }
}
