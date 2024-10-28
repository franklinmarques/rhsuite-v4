<?php

namespace App\Enums\RequisicaoDePessoal;

use App\Enums\EnumLabelsTrait;

enum EstagioEnum: int
{
    use EnumLabelsTrait;

    case ALINHANDO_PERFIL = 1;
    case DIVULGANDO_VAGAS = 2;
    case TRIANDO_CURRICULOS = 3;
    case CONVOCANDO_CANDIDDATOS = 4;
    case ENTREVISTANDO_CANDIDATOS = 5;
    case ELABORANDO_PARECERES = 6;
    case AGUARDANDO_GESTOR = 7;
    case ENTREVISTA_SOLICITANTE = 8;
    case EXAME_ADMISSIONAL = 9;
    case ENTREGA_DOCUMENTOS = 10;
    case FATURAMENTO = 11;
    case PROCESSO_FINALIZADO = 12;

    public function label(): string
    {
        return match ($this) {
            self::ALINHANDO_PERFIL => '01/10 - Alinhando perfil',
            self::DIVULGANDO_VAGAS => '02/10 - Divulgando vagas',
            self::TRIANDO_CURRICULOS => '03/10 - Triando currículos',
            self::CONVOCANDO_CANDIDDATOS => '04/10 - Convocando candidatos',
            self::ENTREVISTANDO_CANDIDATOS => '05/10 - Entrevistando candidatos',
            self::ELABORANDO_PARECERES => '06/10 - Elaborando pareceres',
            self::AGUARDANDO_GESTOR => '07/10 - Aguardando gestor',
            self::ENTREVISTA_SOLICITANTE => '08/10 - Entrevista solicitante',
            self::EXAME_ADMISSIONAL => '09/10 - Exame admissional',
            self::ENTREGA_DOCUMENTOS => '10/10 - Entrega documentos',
            self::FATURAMENTO => 'Faturamento',
            self::PROCESSO_FINALIZADO => 'Processo finalizado',
        };
    }
}