<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property null|string $titulo
 * @property int $posicao
 * @property string $tipo
 * @property null|string $formato
 * @property int $grau
 * @property string $status
 * @property null|string $range_0
 * @property float|null $fator_0
 * @property null|string $range_1
 * @property float|null $fator_1
 * @property null|string $range_2
 * @property float|null $fator_2
 * @property null|string $range_3
 * @property float|null $fator_3
 * @property null|string $range_4
 * @property float|null $fator_4
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomParametroQuantitativoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => '?string',
        'posicao' => 'int',
        'tipo' => 'string',
        'formato' => '?string',
        'grau' => 'int-bool',
        'status' => 'string',
        'range_0' => '?string',
        'fator_0' => '?float',
        'range_1' => '?string',
        'fator_1' => '?float',
        'range_2' => '?string',
        'fator_2' => '?float',
        'range_3' => '?string',
        'fator_3' => '?float',
        'range_4' => '?string',
        'fator_4' => '?float',
    ];
}
