<?php

namespace App\Enums\GestaoDeVaga;

use App\Enums\EnumLabelsTrait;

enum TipoVinculoEnum: int
{
    use EnumLabelsTrait;

    case CLT = 1;
    case MEI = 2;
    case PJ = 3;
    case AUTONOMO = 4;
    case ME = 5;
    case LTDA = 6;
    case MEI_ESPORADICO = 7;
    case TEMPORARIO = 8;
    case ESTAGIO = 9;
    case OUTROS = 10;

    public function label(): string
    {
        return match ($this) {
            self::CLT => 'CLT',
            self::MEI => 'MEI',
            self::MEI_ESPORADICO => 'MEI - Esporádico',
            self::PJ => 'PJ',
            self::AUTONOMO => 'Autônomo',
            self::ME => 'ME',
            self::LTDA => 'LTDA',
            self::TEMPORARIO => 'Temporário',
            self::ESTAGIO => 'Estágio',
            self::OUTROS => 'Outros',
        };
    }
}
