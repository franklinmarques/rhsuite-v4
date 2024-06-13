<?php

namespace App\Entities;

use App\Entities\Relations\FacilityEmpresaTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\FacilityModeloModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_facility_empresa
 * @property string $nome
 * @property null|string $tipo
 * @property string $versao
 * @property int $status
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityModeloEntity|array|null $copia
 */
class FacilityModeloEntity extends Entity
{
    use FacilityEmpresaTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_facility_empresa' => 'int',
        'nome' => 'string',
        'tipo' => '?string',
        'versao' => 'string',
        'status' => 'int-bool',
        'id_copia' => '?int',
    ];

    public function getCopia(): FacilityModeloEntity|array|null
    {
        return $this->id_copia ? (new FacilityModeloModel)->find($this->id_copia) : null;
    }
}
