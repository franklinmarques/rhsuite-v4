<?php

namespace App\Enums\Atividade;

enum StatusEnum: int
{
    case NAO_FINALIZADO = 0;
    case FINALIZADO = 1;
    case PROXIMO_A_DATA_LIMITE = 2;
    case LIMITE_EXPIRADO = 3;

    public function label(): string
    {
        return match ($this) {
            self::NAO_FINALIZADO => 'Não finalizado',
            self::FINALIZADO => 'Finalizado',
            self::PROXIMO_A_DATA_LIMITE => 'Próximo à data limite',
            self::LIMITE_EXPIRADO => 'Limite expirado',
        };
    }
}
