<?php

namespace App\Enums\RequisicaoDePessoalCandidato;

use App\Enums\EnumLabelsTrait;

enum DesempenhoPerfilEnum: string
{
    use EnumLabelsTrait;

    case ALTO = 'A';
    case MEDIO = 'M';
    case BAIXO = 'B';

    public function label(): string
    {
        return match ($this) {
            self::ALTO => 'Alto',
            self::MEDIO => 'Médio',
            self::BAIXO => 'Baixo',
        };
    }
}