<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaMatriculadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_matriculado
 * @property Time $data
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaFrequenciaEntity extends Entity
{
    use EducacaoInclusivaMatriculadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'data' => 'datetime',
        'status' => '?string',
    ];
}
