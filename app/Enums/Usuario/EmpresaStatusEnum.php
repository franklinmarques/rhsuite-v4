<?php

namespace App\Enums\Usuario;

use App\Enums\EnumLabelsTrait;

enum EmpresaStatusEnum: int
{
    use EnumLabelsTrait;

    case ATIVO = 1;
    case BLOQUEADO = 0;

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::BLOQUEADO => 'Bloqueado',
        };
    }
}
