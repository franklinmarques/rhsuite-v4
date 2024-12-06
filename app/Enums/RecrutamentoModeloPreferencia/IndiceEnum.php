<?php

namespace App\Enums\RecrutamentoModeloPreferencia;

use App\Enums\EnumLabelsTrait;

enum IndiceEnum: string
{
    use EnumLabelsTrait;

    case IDEALIZACAO = 'I';
    case COMUNICACAO = 'C';
    case ACAO = 'A';
    case ORGANIZACAO = 'O';

    public function label(): string
    {
        return match ($this) {
            self::IDEALIZACAO => 'I - idealização',
            self::COMUNICACAO => 'C - comunicação',
            self::ACAO => 'A - ação',
            self::ORGANIZACAO => 'O - organização',
        };
    }
}
