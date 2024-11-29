<?php

namespace App\Enums\Atividade;

use App\Enums\EnumLabelsTrait;

enum PrioridadeEnum: int
{
    use EnumLabelsTrait;

    case BAIXA = 0;
    case MEDIA = 1;
    case ALTA = 2;

    public function label(): string
    {
        return match ($this) {
            self::BAIXA => 'Baixa',
            self::MEDIA => 'Média',
            self::ALTA => 'Alta',
        };
    }

    public function initial(): string
    {
        return match ($this) {
            self::BAIXA => 'BX',
            self::MEDIA => 'MD',
            self::ALTA => 'AL',
        };
    }
}
