<?php

namespace App\Entities;

use App\Entities\Relations\PapdPacienteTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_paciente
 * @property string $avaliador
 * @property Time $data_avaliacao
 * @property int|null $mif
 * @property null|string $observacoes
 * @property int|null $alimentacao
 * @property int|null $arrumacao
 * @property int|null $banho
 * @property int|null $vestimenta_superior
 * @property int|null $vestimenta_inferior
 * @property int|null $higiene_pessoal
 * @property int|null $controle_vesical
 * @property int|null $controle_intestinal
 * @property int|null $leito_cadeira
 * @property int|null $sanitario
 * @property int|null $banheiro_chuveiro
 * @property int|null $marcha
 * @property int|null $cadeira_rodas
 * @property int|null $escadas
 * @property int|null $compreensao_ambas
 * @property int|null $compreensao_visual
 * @property int|null $expressao_verbal
 * @property int|null $expressao_nao_verbal
 * @property int|null $interacao_social
 * @property int|null $resolucao_problemas
 * @property int|null $memoria
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PapdMifEntity extends Entity
{
    use PapdPacienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_paciente' => 'int',
        'avaliador' => 'string',
        'data_avaliacao' => 'datetime',
        'mif' => '?int',
        'observacoes' => '?string',
        'alimentacao' => '?int-bool',
        'arrumacao' => '?int-bool',
        'banho' => '?int-bool',
        'vestimenta_superior' => '?int-bool',
        'vestimenta_inferior' => '?int-bool',
        'higiene_pessoal' => '?int-bool',
        'controle_vesical' => '?int-bool',
        'controle_intestinal' => '?int-bool',
        'leito_cadeira' => '?int-bool',
        'sanitario' => '?int-bool',
        'banheiro_chuveiro' => '?int-bool',
        'marcha' => '?int-bool',
        'cadeira_rodas' => '?int-bool',
        'escadas' => '?int-bool',
        'compreensao_ambas' => '?int-bool',
        'compreensao_visual' => '?int-bool',
        'expressao_verbal' => '?int-bool',
        'expressao_nao_verbal' => '?int-bool',
        'interacao_social' => '?int-bool',
        'resolucao_problemas' => '?int-bool',
        'memoria' => '?int-bool',
    ];
}
