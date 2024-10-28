<?php

namespace App\Enums\Candidato;

enum NivelAcessoEnum: string
{
    case CANDIDATO = 'C';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATO => 'Candidate(a)',
        };
    }
}
