<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $objetivos
 * @property string $areas_interesse
 * @property float|null $pretensao_salarial
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoObjetivoProfissionalEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'objetivos' => 'string',
        'areas_interesse' => 'string',
        'pretensao_salarial' => '?float',
    ];
}
