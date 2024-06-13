<?php

namespace App\Entities;

use App\Models\CargoCompetenciaModel;
use App\Models\CompetenciaDimensaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $cargo_competencia
 * @property int $nivel
 * @property int $peso
 * @property int $atitude
 * @property int|null $id_dimensao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CargoCompetenciaEntity|array|null $competencia
 * @property-read CompetenciaDimensaoEntity|array|null $dimensao
 */
class CargoDimensaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'cargo_competencia' => 'int',
        'nivel' => 'int',
        'peso' => 'int',
        'atitude' => 'int',
        'id_dimensao' => '?int',
    ];

    public function getCompetencia(): CargoCompetenciaEntity|array|null
    {
        return $this->cargo_competencia ? (new CargoCompetenciaModel)->find($this->cargo_competencia) : null;
    }

    public function getDimensao(): CompetenciaDimensaoEntity|array|null
    {
        return $this->id_dimensao ? (new CompetenciaDimensaoModel)->find($this->id_dimensao) : null;
    }
}
