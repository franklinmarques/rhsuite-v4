<?php

namespace App\Entities;

use App\Models\FacilityContaEmpresaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_conta_empresa
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityContaEmpresaEntity|array|null $conta_empresa
 */
class FacilityContaUnidadeEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_conta_empresa' => 'int',
        'nome' => 'string',
    ];

    public function getContaEmpresa(): FacilityContaEmpresaEntity|array|null
    {
        return $this->id_conta_empresa ? (new FacilityContaEmpresaModel)->find($this->id_conta_empresa) : null;
    }
}
