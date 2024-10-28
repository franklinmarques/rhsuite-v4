<?php

namespace App\Enums\Biblioteca;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: int
{
    use EnumLabelsTrait;

    case AULAS_DIGITAIS = 1;
    case JOGOS = 2;
    case LIVROS_DIGITAIS = 3;
    case EXPERIMENTOS = 4;
    case SOFTWARES = 5;
    case AUDIOS = 6;
    case LINKS_EXTERNOS = 7;
    case MULTIMIDIA = 8;

    public function label(): string
    {
        return match ($this) {
            self::AULAS_DIGITAIS => 'Aulas digitais',
            self::JOGOS => 'Jogos',
            self::LIVROS_DIGITAIS => 'Livros digitais',
            self::EXPERIMENTOS => 'Experimentos',
            self::SOFTWARES => 'Softwares',
            self::AUDIOS => 'Áudios',
            self::LINKS_EXTERNOS => 'Links externos',
            self::MULTIMIDIA => 'Multimídia',
        };
    }
}
