<?php

namespace App\Enums\RecrutamentoPergunta;

use App\Enums\EnumLabelsTrait;

enum TipoEneagramaEnum: int
{
    use EnumLabelsTrait;

    case PERFECCIONISTA = 1;
    case PRESTATIVO = 2;
    case MOTIVADOR = 3;
    case ROMANTICO_IDEALISTA = 4;
    case ANALITICO_OBSERVADOR = 5;
    case PRECAVIDO = 6;
    case ENTUSIASTA = 7;
    case CONFRONTADOR = 8;
    case PACIFICADOR = 9;

    public function label(): string
    {
        return match ($this) {
            self::PERFECCIONISTA => '1 - Perfeccionista',
            self::PRESTATIVO => '2 - Prestativo',
            self::MOTIVADOR => '3 - Motivador',
            self::ROMANTICO_IDEALISTA => '4 - Romântico/idealista',
            self::ANALITICO_OBSERVADOR => '5 - Analítico/observador',
            self::PRECAVIDO => '6 - Precavido',
            self::ENTUSIASTA => '7 - Entusiasta',
            self::CONFRONTADOR => '8 - Confrontador',
            self::PACIFICADOR => '9 - Pacificador',
        };
    }
}
