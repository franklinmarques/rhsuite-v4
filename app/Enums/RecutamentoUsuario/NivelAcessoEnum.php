<?php

namespace App\Enums\RecutamentoUsuario;

use App\Enums\EnumLabelsTrait;

enum NivelAcessoEnum: string
{
    use EnumLabelsTrait;

    case CANDIDATO_INTERNO = 'C';
    case CANDIDATO_EXTERNO = 'E';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATO_INTERNO => 'Candidate interno',
            self::CANDIDATO_EXTERNO => 'Candidate externo',
        };
    }
}
