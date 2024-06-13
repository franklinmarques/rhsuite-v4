<?php

namespace App\Enums\Commons;

enum AtivoInativoEnum: int
{
    case ATIVO = 1;
    case INATIVO = 0;

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::INATIVO => 'Inativo',
        };
    }
}
