<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $codigo
 * @property string $nome
 * @property int $id_empresa
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CuidadorEventoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'codigo' => 'string',
        'nome' => 'string',
        'id_empresa' => 'int',
    ];
}
