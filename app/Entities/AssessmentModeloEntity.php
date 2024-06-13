<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_empresa
 * @property string $tipo
 * @property string $tipo_old
 * @property null|string $observacoes
 * @property null|string $instrucoes
 * @property null|string $aleatorizacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AssessmentModeloEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_empresa' => 'int',
        'tipo' => 'string',
        'tipo_old' => 'string',
        'observacoes' => '?string',
        'instrucoes' => '?string',
        'aleatorizacao' => '?string',
    ];
}
