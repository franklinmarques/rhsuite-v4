<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $atividade
 * @property int|null $dia
 * @property int|null $semana
 * @property int|null $mes
 * @property string $objetivos
 * @property Time $data_cadastro
 * @property null|string $data_limite
 * @property string $envolvidos
 * @property null|string $observacoes
 * @property null|string $processo_roteiro
 * @property null|string $documento_1
 * @property null|string $documento_2
 * @property null|string $documento_3
 * @property int $lembrar
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AtividadeSchedulerEntity extends Entity
{
    use UsuarioEmpresaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => '?int',
        'atividade' => 'string',
        'dia' => '?int-bool',
        'semana' => '?int-bool',
        'mes' => '?int-bool',
        'objetivos' => 'string',
        'data_cadastro' => 'datetime',
        'data_limite' => '?string',
        'envolvidos' => 'string',
        'observacoes' => '?string',
        'processo_roteiro' => '?string',
        'documento_1' => '?string',
        'documento_2' => '?string',
        'documento_3' => '?string',
        'lembrar' => 'int-bool',
    ];
}
