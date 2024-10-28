<?php

namespace App\Enums\PesquisaModelo;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: string
{
    use EnumLabelsTrait;

    case CLIMA = 'C';
    case PERFIL = 'P';
    case PERFIS = 'M';
//    case DESLIGAMENTO = 'D';
    case ENEAGRAMA = 'E';
    case JUNG = 'Q';
    case ORIENTACOES = 'O';
    case LIFO = 'L';
    case NINE_BOX = 'N';

    public function label(): string
    {
        return match ($this) {
            self::CLIMA => 'Pesquisa de Clima Organizacional',
            self::PERFIL => 'Pesquisa de Perfil Profissional (uma única resposta)',
            self::PERFIS => 'Pesquisa de Perfil Profissional (múltiplas respostas)',
//            self::DESLIGAMENTO => 'Desligamento',
            self::ENEAGRAMA => 'Avaliação de Personalidade (Eneagrama)',
            self::JUNG => 'Avaliação de Personalidade (Tipologia Junguiana)',
            self::ORIENTACOES => 'Avaliação de Personalidade (Orientações de Vida)',
            self::LIFO => 'Avaliação de Personalidade (Estilos LIFO)',
            self::NINE_BOX => 'Avaliação de Potencial (NineBox)',
        };
    }
}
