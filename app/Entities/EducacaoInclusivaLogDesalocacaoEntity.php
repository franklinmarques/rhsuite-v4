<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property Time $data
 * @property int $id_usuario
 * @property string $nome_usuario
 * @property string $operacao
 * @property string $nome_escola
 * @property string $opcao
 * @property int $id_alocado
 * @property string $nome_cuidador
 * @property string $periodo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaLogDesalocacaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'data' => 'datetime',
        'id_usuario' => 'int',
        'nome_usuario' => 'string',
        'operacao' => 'string',
        'nome_escola' => 'string',
        'opcao' => 'string',
        'id_alocado' => 'int',
        'nome_cuidador' => 'string',
        'periodo' => 'string',
    ];
}
