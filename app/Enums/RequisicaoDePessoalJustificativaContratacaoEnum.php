<?php

namespace App\Enums;

enum RequisicaoDePessoalJustificativaContratacaoEnum: string
{
    use EnumLabelsTrait;

    case SUBSTITUICAO = 'S';
    case TRANSFERENCIA = 'T';
    case AUMENTO_QUADRO = 'A';
    case TEMPORARIO = 'P';

    public function label(): string
    {
        return match ($this) {
            self::SUBSTITUICAO => 'Substituição',
            self::TRANSFERENCIA => 'Transferência',
            self::AUMENTO_QUADRO => 'Aumento de quadro',
            self::TEMPORARIO => 'Temporário',
        };
    }
}