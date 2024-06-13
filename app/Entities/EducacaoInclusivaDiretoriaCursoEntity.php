<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_diretoria
 * @property int $id_curso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaDiretoriaCursoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_diretoria' => 'int',
        'id_curso' => 'int',
    ];
}
