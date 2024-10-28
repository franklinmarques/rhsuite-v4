<?php

namespace App\Enums\RequisicaoDePessoalEmail;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: int
{
    use EnumLabelsTrait;

    case NOVA_REQUISICAO_DE_PESSOAL = 1;
    case SOLICITACAO_DE_AGENDAMENTO_PARA_EXAME_MEDICO = 2;
    case NOVA_REQUISICAO_E_SOLICITACAO_DE_AGENDAMENTO = 3;
    case ADMINISTRADOR = 4;

    public function label(): string
    {
        return match ($this) {
            self::NOVA_REQUISICAO_DE_PESSOAL => 'Nova Requisição de Pessoal',
            self::SOLICITACAO_DE_AGENDAMENTO_PARA_EXAME_MEDICO => 'Solicitação de agendamento Exame Médico',
            self::NOVA_REQUISICAO_E_SOLICITACAO_DE_AGENDAMENTO => 'Nova requisição + Solicitação de agendamento',
            self::ADMINISTRADOR => 'Administrador',
        };
    }
}