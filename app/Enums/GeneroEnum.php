<?php

namespace App\Enums;

enum GeneroEnum: string
{
    use EnumLabelsTrait;

    case MASCULINO = 'M';
    case FEMININO = 'F';

    public function label(): string
    {
        return match ($this) {
            self::MASCULINO => 'Masculino',
            self::FEMININO => 'Feminino',
        };
    }
}
