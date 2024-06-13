<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoContratoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_contrato
 * @property Time $data_reajuste
 * @property float $valor_indice
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoContratoReajusteEntity extends Entity
{
    use ServicoTerceirizadoContratoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_contrato' => 'int',
        'data_reajuste' => 'datetime',
        'valor_indice' => 'float',
    ];
}
