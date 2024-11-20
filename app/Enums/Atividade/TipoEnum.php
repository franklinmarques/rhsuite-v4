<?php

namespace App\Enums\Atividade;

enum TipoEnum: string
{
    case GESTAO = 'G';
    case OPERACIONAL = 'O';

    public function label(): string
    {
        return match ($this) {
            self::GESTAO => 'Gestão',
            self::OPERACIONAL => 'Operacional',
        };
    }
}
