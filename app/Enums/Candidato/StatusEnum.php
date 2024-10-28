<?php

namespace App\Enums\Candidato;

use App\Enums\EnumLabelsTrait;

enum StatusEnum: string
{
    use EnumLabelsTrait;

    case ATIVO = 'A';
    case EXCLUIDO = 'E';

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::EXCLUIDO => 'Excluído',
        };
    }
}
