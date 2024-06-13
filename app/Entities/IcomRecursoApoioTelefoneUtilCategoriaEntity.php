<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int|null $id_estado
 * @property int|null $id_cidade
 * @property int|null $ddd
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioTelefoneUtilCategoriaEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_estado' => '?int',
        'id_cidade' => '?int',
        'ddd' => '?int',
    ];
}
