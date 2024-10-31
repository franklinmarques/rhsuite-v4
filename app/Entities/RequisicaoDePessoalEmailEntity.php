<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $colaborador
 * @property string $email
 * @property int $tipo_usuario
 * @property int|null $tipo_email
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalEmailEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => '?int',
        'colaborador' => 'string',
        'email' => 'string',
        'tipo_usuario' => 'int',
//        'tipo_email' => '?int',
    ];
}
