<?php

namespace App\Enums\RequisicaoDePessoalEmail;

use App\Enums\EnumLabelsTrait;

enum TipoUsuarioEnum: int
{
    use EnumLabelsTrait;

    case SELECIONADOR = 1;
    case DEPARTAMENTO_DE_PESSOAL = 2;
    case GESTAO_DE_PESSOAS = 3;
    case ADMINISTRADOR = 4;
    case GESTOR = 5;

    public function label(): ?string
    {
        return match ($this) {
            self::SELECIONADOR => 'Selecionador(a)',
            self::DEPARTAMENTO_DE_PESSOAL => 'Departamento de Pessoal',
            self::GESTAO_DE_PESSOAS => 'Gestão de Pessoas',
            self::ADMINISTRADOR => 'Administrador(a)',
            self::GESTOR => 'Gestor(a)',
            default => null,
        };
    }
}