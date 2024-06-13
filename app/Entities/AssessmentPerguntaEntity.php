<?php

namespace App\Entities;

use App\Entities\Relations\AssessmentModeloTrait;
use App\Entities\Relations\CompetenciaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property string $pergunta
 * @property string $tipo_resposta
 * @property int|null $tipo_eneagrama
 * @property int|null $id_competencia
 * @property null|string $competencia
 * @property int|null $justificativa
 * @property int|null $valor_min
 * @property int|null $valor_max
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AssessmentPerguntaEntity extends Entity
{
    use AssessmentModeloTrait, CompetenciaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'pergunta' => 'string',
        'tipo_resposta' => 'string',
        'tipo_eneagrama' => '?int',
        'id_competencia' => '?int',
        'competencia' => '?string',
        'justificativa' => '?int',
        'valor_min' => '?int',
        'valor_max' => '?int',
    ];
}
