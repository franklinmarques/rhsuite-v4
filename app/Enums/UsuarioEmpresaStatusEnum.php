<?php

namespace App\Enums;

enum UsuarioEmpresaStatusEnum: int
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
