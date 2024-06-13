<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoUsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_escolaridade
 * @property null|string $curso
 * @property null|string $tipo
 * @property string $instituicao
 * @property int|null $ano_conclusao
 * @property int $status
 * @property int $concluido
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoFormacaoAcademicaEntity extends Entity
{
    use RecrutamentoUsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_escolaridade' => 'int',
        'curso' => '?string',
        'tipo' => '?string',
        'instituicao' => 'string',
        'ano_conclusao' => '?int',
        'status' => 'int-bool',
        'concluido' => 'int',
    ];
}
