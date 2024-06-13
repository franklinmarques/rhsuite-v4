<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property string $requisitante
 * @property null|string $tipo_vaga
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'requisitante' => 'string',
        'tipo_vaga' => '?string',
        'status' => '?string',
    ];
}
