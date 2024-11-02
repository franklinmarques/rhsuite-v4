<?php

namespace App\Enums\RequisicaoDePessoalCandidato;

use App\Enums\EnumLabelsTrait;

enum ResultadoRequisitanteEnum: string
{
    use EnumLabelsTrait;

    case SELECIONADO = 'A';
    case APROVADO = 'C';
    case DESISTIU = 'D';
    case NAO_COMPARECEU = 'N';
    case REPROVADO = 'R';
    case STAND_BY = 'S';

    public function label(): string
    {
        return match ($this) {
            self::SELECIONADO => 'Selecionado',
            self::APROVADO => 'Aprovado',
            self::DESISTIU => 'Desistiu',
            self::NAO_COMPARECEU => 'Não compareceu',
            self::REPROVADO => 'Reprovado',
            self::STAND_BY => 'Stand by',
        };
    }
}