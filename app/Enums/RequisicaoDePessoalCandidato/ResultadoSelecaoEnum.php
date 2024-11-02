<?php

namespace App\Enums\RequisicaoDePessoalCandidato;

use App\Enums\EnumLabelsTrait;

enum ResultadoSelecaoEnum: string
{
    use EnumLabelsTrait;

    case SELECIONADO = 'A';
    case DESISTIU = 'D';
    case NAO_COMPARECEU = 'N';
    case APROVADO = 'X';
    case REPROVADO = 'R';
    case STAND_BY = 'S';

    public function label(): string
    {
        return match ($this) {
            self::SELECIONADO => 'Selecionado',
            self::DESISTIU => 'Desistiu',
            self::NAO_COMPARECEU => 'Não compareceu',
            self::APROVADO => 'Aprovado',
            self::REPROVADO => 'Reprovado',
            self::STAND_BY => 'Stand by',
        };
    }
}