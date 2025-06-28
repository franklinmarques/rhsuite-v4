<?php

namespace App\Enums\EadCurso;

use App\Enums\EnumLabelsTrait;

enum PublicoEnum: int
{
    use EnumLabelsTrait;

    case PUBLICO = 1;
    case OCULTO = 0;

    public function label(): string
    {
        return match ($this) {
            self::PUBLICO => 'Público',
            self::OCULTO => 'Oculto',
        };
    }
}
