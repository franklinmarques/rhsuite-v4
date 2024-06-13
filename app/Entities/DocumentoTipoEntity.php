<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_cadastro
 * @property string $descricao
 * @property int|null $categoria
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DocumentoTipoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_cadastro' => 'datetime',
        'descricao' => 'string',
        'categoria' => '?int',
    ];
}
