<?php

namespace App\Enums\AnaliseIfeAmbiente;

use App\Enums\EnumLabelsTrait;

enum StatusEnum: int
{
    use EnumLabelsTrait;

    case FRAQUEZA = 0;
    case FORCA = 1;

    public function label(): string
    {
        return match ($this) {
            self::FRAQUEZA => 'Fraqueza',
            self::FORCA => 'Força',
        };
    }
}
