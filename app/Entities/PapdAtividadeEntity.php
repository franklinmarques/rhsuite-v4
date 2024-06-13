<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioInstituicaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property float $valor
 * @property int $id_instituicao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PapdAtividadeEntity extends Entity
{
    use UsuarioInstituicaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'valor' => 'float',
        'id_instituicao' => 'int',
    ];
}
