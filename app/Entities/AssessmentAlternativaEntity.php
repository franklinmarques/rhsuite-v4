<?php

namespace App\Entities;

use App\Entities\Relations\AssessmentModeloTrait;
use App\Models\AssessmentPerguntaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_pergunta
 * @property string $alternativa
 * @property int|null $peso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AssessmentPerguntaEntity|array|null $assessment_pergunta
 */
class AssessmentAlternativaEntity extends Entity
{
    use AssessmentModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_pergunta' => '?int',
        'alternativa' => 'string',
        'peso' => '?int',
    ];

    public function getAssessmentPergunta(): AssessmentPerguntaEntity|array|null
    {
        return $this->id_pergunta ? (new AssessmentPerguntaModel)->find($this->id_pergunta) : null;
    }
}
