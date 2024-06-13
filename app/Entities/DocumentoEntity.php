<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int|null $id_tipo
 * @property int|null $id_colaborador
 * @property Time $data_cadastro
 * @property string $descricao
 * @property null|string $arquivo
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DocumentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_tipo' => '?int',
        'id_colaborador' => '?int',
        'data_cadastro' => 'datetime',
        'descricao' => 'string',
        'arquivo' => '?string',
        'observacoes' => '?string',
    ];
}
