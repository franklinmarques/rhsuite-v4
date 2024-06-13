<?php

namespace App\Entities;

use App\Entities\Relations\CargoTrait;
use App\Entities\Relations\CompetenciaModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_cargo
 * @property string $tipo_competencia
 * @property int $peso
 * @property int|null $id_modelo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CargoCompetenciaEntity extends Entity
{
    use CargoTrait, CompetenciaModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_cargo' => 'int',
        'tipo_competencia' => 'string',
        'peso' => 'int',
        'id_modelo' => '?int',
    ];
}
