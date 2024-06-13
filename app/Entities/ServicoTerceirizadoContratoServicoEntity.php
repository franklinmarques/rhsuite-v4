<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoContratoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_contrato
 * @property int $tipo
 * @property string $descricao
 * @property Time|null $data_reajuste
 * @property float $valor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoContratoServicoEntity extends Entity
{
    use ServicoTerceirizadoContratoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_contrato' => 'int',
        'tipo' => 'int',
        'descricao' => 'string',
        'data_reajuste' => '?datetime',
        'valor' => 'float',
    ];
}
