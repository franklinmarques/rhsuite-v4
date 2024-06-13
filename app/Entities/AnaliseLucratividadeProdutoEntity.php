<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property string $nome
 * @property string $categoria
 * @property int $nivel
 * @property float|null $potencial_valor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnaliseLucratividadeProdutoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'categoria' => 'string',
        'nivel' => 'int',
        'potencial_valor' => '?float',
    ];
}
