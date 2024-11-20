<?php

namespace App\Enums\DocumentoTermo;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: int
{
    use EnumLabelsTrait;

    case TERMOS_DE_USO = 1;
    case POLITICAS_DE_PRIVACIDADE = 2;
    case TERMOS_DE_CONSENTIMENTO = 3;

    public function label(): string
    {
        return match ($this) {
            self::TERMOS_DE_USO => 'Termos de uso',
            self::POLITICAS_DE_PRIVACIDADE => 'Políticas de privacidade',
            self::TERMOS_DE_CONSENTIMENTO => 'Termos de consentimento',
        };
    }
}
