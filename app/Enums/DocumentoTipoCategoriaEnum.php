<?php

namespace App\Enums;

enum DocumentoTipoCategoriaEnum: int
{
    use EnumLabelsTrait;

    case COLABORADOR = 1;
    case ORGANIZACAO = 2;

    public function label(): string
    {
        return match ($this) {
            self::COLABORADOR => 'Colaborador',
            self::ORGANIZACAO => 'Organização',
        };
    }
}
