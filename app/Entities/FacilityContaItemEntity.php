<?php

namespace App\Entities;

use App\Models\FacilityContaUnidadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_unidade
 * @property int $id_conta_unidade
 * @property string $nome
 * @property string $medidor
 * @property string $endereco
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityContaUnidadeEntity|array|null $conta_unidade
 */
class FacilityContaItemEntity extends Entity
{
    protected $datamap = ['id_conta_unidade' => 'id_unidade'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_unidade' => 'int',
        'nome' => 'string',
        'medidor' => 'string',
        'endereco' => 'string',
    ];

    /**
     * @return FacilityContaUnidadeEntity|array|null
     * @todo Renomear campo para "id_conta_unidade"
     */
    public function getContaUnidade(): FacilityContaUnidadeEntity|array|null
    {
        return $this->id_unidade ? (new FacilityContaUnidadeModel)->find($this->id_unidade) : null;
    }
}
