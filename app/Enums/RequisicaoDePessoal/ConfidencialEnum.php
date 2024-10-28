<?php

namespace App\Enums\RequisicaoDePessoal;

use App\Enums\EnumLabelsTrait;

enum ConfidencialEnum: int
{
    use EnumLabelsTrait;

    case CONFIDENCIAL = 1;
    case NAO_CONFIDENCIAL = 0;

    public function label(): string
    {
        return match ($this) {
            self::CONFIDENCIAL => 'Confidencial',
            self::NAO_CONFIDENCIAL => 'Não confidencial',
        };
    }
}