<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Models\CompetenciaAvaliadoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_avaliado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CompetenciaAvaliadoEntity|array|null $avaliado
 */
class CompetenciaAvaliadorEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_avaliado' => 'int',
    ];

    public function getAvaliado(): CompetenciaAvaliadoEntity|array|null
    {
        return $this->id_avaliado ? (new CompetenciaAvaliadoModel)->find($this->id_avaliado) : null;
    }
}
