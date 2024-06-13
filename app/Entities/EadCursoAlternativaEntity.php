<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoQuestaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_questao
 * @property string $alternativa
 * @property int $peso
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EadCursoAlternativaEntity extends Entity
{
    use EadCursoQuestaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_questao' => 'int',
        'alternativa' => 'string',
        'peso' => 'int',
        'id_copia' => '?int',
    ];
}
