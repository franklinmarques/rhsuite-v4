<?php

namespace App\Entities;

use App\Models\MunicipioModel;
use App\Libraries\Entity;

/**
 * @property int $cod_uf
 * @property string $estado
 * @property string $uf
 * @property int|null $cod_capital
 * @property-read MunicipioEntity|array|null $municipio
 */
class EstadoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'cod_uf' => 'int',
        'estado' => 'string',
        'uf' => 'string',
        'cod_capital' => '?int',
    ];

    public function getMunicipio(): MunicipioEntity|array|null
    {
        return $this->cod_capital ? (new MunicipioModel)->find($this->cod_capital) : null;
    }
}
