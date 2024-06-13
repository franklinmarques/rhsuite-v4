<?php

namespace App\Entities;

use App\Models\FacilityContaItemModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_item
 * @property int $id_conta_item
 * @property string $nome
 * @property float $valor
 * @property Time $data_vencimento
 * @property int $mes
 * @property int $ano
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityContaItemEntity|array|null $conta_item
 */
class FacilityContaDespesaEntity extends Entity
{
    protected $datamap = ['id_conta_item' => 'id_item'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_item' => 'int',
        'nome' => 'string',
        'valor' => 'float',
        'data_vencimento' => 'datetime',
        'mes' => 'int',
        'ano' => 'int',
    ];

    /**
     * @return FacilityContaItemEntity|array|null
     * @todo Renomear campo para "id_conta_item"
     */
    public function getContaItem(): FacilityContaItemEntity|array|null
    {
        return $this->id_item ? (new FacilityContaItemModel)->find($this->id_item) : null;
    }
}
