<?php

namespace App\Entities;

use App\Entities\Relations\CargoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int $id_cargo
 * @property int|null $id_funcao
 * @property string $descricao
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CompetenciaEntity extends Entity
{
    use CargoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_cargo' => 'int',
        'id_funcao' => '?int',
        'descricao' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'status' => 'int',
    ];
}
