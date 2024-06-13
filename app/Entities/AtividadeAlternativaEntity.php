<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $quiz
 * @property string $alternativa
 * @property int|null $correta
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AtividadeAlternativaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'quiz' => 'int',
        'alternativa' => 'string',
        'correta' => '?int',
    ];
}
