<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Entities\Relations\EmtuAlocacaoTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property string $nome_usuario
 * @property int|null $id_funcao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmtuAlocadoEntity extends Entity
{
    use EmpresaFuncaoTrait, EmtuAlocacaoTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_usuario' => '?int',
        'nome_usuario' => 'string',
        'id_funcao' => '?int',
    ];
}
