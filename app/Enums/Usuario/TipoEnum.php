<?php

namespace App\Enums\Usuario;

enum TipoEnum: string
{
    case ADMINISTRADOR = 'administrador';
    case EMPRESA = 'empresa';
    case FUNCIONARIO = 'funcionario';
    case SELECIONADOR = 'selecionador';
    case SELECIONADOR_REQUISITANTE = 'selecionador requisitante';

    public function label(): string
    {
        return match ($this) {
            self::ADMINISTRADOR => 'Administrador(a)',
            self::EMPRESA => 'Empresa',
            self::FUNCIONARIO => 'Funcionário(a)',
            self::SELECIONADOR => 'Selecionador(a)',
            self::SELECIONADOR_REQUISITANTE => 'Selecionador(a) requisitante',
        };
    }
}
