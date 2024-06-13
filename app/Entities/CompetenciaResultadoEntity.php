<?php

namespace App\Entities;

use App\Models\CargoDimensaoModel;
use App\Models\CompetenciaAvaliadorModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_avaliador
 * @property int $cargo_dimensao
 * @property int|null $nivel
 * @property int|null $atitude
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CompetenciaAvaliadorEntity|array|null $avaliador
 * @property-read CargoDimensaoEntity|array|null $dimensao_cargo
 */
class CompetenciaResultadoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_avaliador' => 'int',
        'cargo_dimensao' => 'int',
        'nivel' => '?int',
        'atitude' => '?int',
    ];

    public function getAvaliador(): CompetenciaAvaliadorEntity|array|null
    {
        return $this->id_avaliador ? (new CompetenciaAvaliadorModel)->find($this->id_avaliador) : null;
    }

    public function getDimensaoCargo(): CargoDimensaoEntity|array|null
    {
        return $this->cargo_dimensao ? (new CargoDimensaoModel)->find($this->cargo_dimensao) : null;
    }
}
