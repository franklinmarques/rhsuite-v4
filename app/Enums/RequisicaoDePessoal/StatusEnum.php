<?php

namespace App\Enums\RequisicaoDePessoal;

use App\Enums\EnumLabelsTrait;

enum StatusEnum: string
{
    use EnumLabelsTrait;

    case ATIVA = 'A';
    case SUSPENSA = 'S';
    case CANCELADA = 'C';
    case AGUARDANDO_APROVACAO = 'G';
    case FECHADA = 'F';
    case FECHADA_PARCIALMENTE = 'P';
    case PENDENCIAS_NA_RP = 'R';
    case DELETADA = 'D';

    public function label(): string
    {
        return match ($this) {
            self::ATIVA => 'Ativa',
            self::SUSPENSA => 'Suspensa',
            self::CANCELADA => 'Cancelada',
            self::AGUARDANDO_APROVACAO => 'Aguardando aprovação',
            self::FECHADA => 'Fechada',
            self::FECHADA_PARCIALMENTE => 'Fechada parcialmente',
            self::PENDENCIAS_NA_RP => 'Pendências na RP',
            self::DELETADA => 'Deletada',
        };
    }
}