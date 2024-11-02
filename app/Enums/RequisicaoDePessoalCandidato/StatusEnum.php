<?php

namespace App\Enums\RequisicaoDePessoalCandidato;

use App\Enums\EnumLabelsTrait;

enum StatusEnum: string
{
    use EnumLabelsTrait;

    case AGENDADO = 'A';
    case EM_PROCESSO = 'P';
    case FORA_DO_PERFIL = 'F';
    case NAO_ATENDE_OU_RECADO = 'N';
    case NAO_RESPONDE_A_MENSAGEM = 'R';
    case SEM_INTERESSE = 'S';
    case TELEFONE_ERRADO = 'I';

    public function label(): string
    {
        return match ($this) {
            self::AGENDADO => 'Agendado',
            self::EM_PROCESSO => 'Em processo',
            self::FORA_DO_PERFIL => 'Fora do perfil',
            self::NAO_ATENDE_OU_RECADO => 'Não atende ou recado',
            self::NAO_RESPONDE_A_MENSAGEM => 'Não responde a mensagem',
            self::SEM_INTERESSE => 'Sem interesse',
            self::TELEFONE_ERRADO => 'Telefone errado',
        };
    }
}