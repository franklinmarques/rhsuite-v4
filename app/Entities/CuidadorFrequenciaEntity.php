<?php

namespace App\Entities;

use App\Models\CuidadorMatriculadoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_matriculado
 * @property Time $data
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CuidadorMatriculadoEntity|array|null $matriculado
 */
class CuidadorFrequenciaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'data' => 'datetime',
        'status' => '?string',
    ];

    public function getMatriculado(): CuidadorMatriculadoEntity|array|null
    {
        return $this->id_matriculado ? (new CuidadorMatriculadoModel)->find($this->id_matriculado) : null;
    }
}
