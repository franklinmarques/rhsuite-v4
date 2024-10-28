<?php

namespace App\Enums\RecutamentoUsuario;

enum NivelAcessoEnum: string
{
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
