<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_usuario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalAprovadorEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_usuario' => 'int',
    ];
}
