<?php

namespace App\Entities;

use App\Models\PdiModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_pdi
 * @property string $competencia
 * @property string $descricao
 * @property string $expectativa
 * @property string $resultado
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PdiEntity|array|null $pdi
 */
class PdiDesenvolvimentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_pdi' => 'int',
        'competencia' => 'string',
        'descricao' => 'string',
        'expectativa' => 'string',
        'resultado' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'status' => '?string',
    ];

    public function getPdi(): PdiEntity|array|null
    {
        return $this->id_pdi ? (new PdiModel)->find($this->id_pdi) : null;
    }
}
