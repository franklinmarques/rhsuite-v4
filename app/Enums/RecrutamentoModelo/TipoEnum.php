<?php

namespace App\Enums\RecrutamentoModelo;

use App\Enums\EnumLabelsTrait;

enum TipoEnum: string
{
    use EnumLabelsTrait;

    case MATEMATICA = 'M';
    case RACIOCINIO_LOGICO = 'R';
    case PORTUGUES = 'P';
    case PERSONALIDADE_ENEAGRAMA = 'C';
    case PERSONALIDADE_JUNG = 'J';
    case PERSONALIDADE_ESTILOS_LIFO = 'O';
    case LIDERANCA = 'L';
    case DIGITACAO = 'D';
    case INTERPRETACAO = 'I';
    case CONHECIMENTO_TECNICO = 'T';
    case CONHECIMENTO_COMPORTAMENTAL = 'A';
    case QUESTOES_DISSERTATIVAS = 'E';
    case PREFERENCIA_CEREBRAL_E_PERFIL_COMPORTAMENTAL = 'F';

    public function label(): string
    {
        return match ($this) {
            self::MATEMATICA => 'Matemática',
            self::RACIOCINIO_LOGICO => 'Raciocínio Lógico',
            self::PORTUGUES => 'Português',
            self::PERSONALIDADE_ENEAGRAMA => 'Personalidade - Eneagrama',
            self::PERSONALIDADE_JUNG => 'Personalidade - Jung',
            self::PERSONALIDADE_ESTILOS_LIFO => 'Personalidade - Estilos LIFO',
            self::LIDERANCA => 'Liderança',
            self::DIGITACAO => 'Digitação',
            self::INTERPRETACAO => 'Interpretação',
            self::CONHECIMENTO_TECNICO => 'Conhecimento técnico',
            self::CONHECIMENTO_COMPORTAMENTAL => 'Conhecimento comportamental',
            self::QUESTOES_DISSERTATIVAS => 'Questões dissertativas',
            self::PREFERENCIA_CEREBRAL_E_PERFIL_COMPORTAMENTAL => 'Preferência Cerebral & Perfil Comportamental',
        };
    }
}
