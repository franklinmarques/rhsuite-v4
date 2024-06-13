<?php

namespace App\Entities;

use App\Models\PesquisaLifoEstiloModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_estilo
 * @property int $id_lifo_estilo
 * @property string $situacao_comportamental
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PesquisaLifoEstiloEntity|array|null $lifo_estilo
 */
class PesquisaLifoComportamentoEntity extends Entity
{
    protected $datamap = ['id_lifo_estilo' => 'id_estilo'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_estilo' => 'int',
        'situacao_comportamental' => 'string',
        'nome' => 'string',
    ];

    /**
     * @return PesquisaLifoEstiloEntity|array|null
     * @todo Renomear campo para "id_lifo_estilo"
     */
    public function getLifoEstilo(): PesquisaLifoEstiloEntity|array|null
    {
        return $this->id_estilo ? (new PesquisaLifoEstiloModel)->find($this->id_estilo) : null;
    }
}
