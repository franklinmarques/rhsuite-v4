<?php

namespace App\Enums\DocumentoTipo;

use App\Enums\EnumLabelsTrait;

enum CategoriaEnum: int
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
