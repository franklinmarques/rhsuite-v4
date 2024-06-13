<?php

namespace App\Enums;

enum CandidatoNivelAcessoEnum: string
{
    case CANDIDATO = 'C';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATO => 'Candidate(a)',
        };
    }
}
