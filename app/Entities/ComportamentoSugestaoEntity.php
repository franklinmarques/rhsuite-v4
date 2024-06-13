<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_competencia_sugestao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ComportamentoSugestaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_competencia_sugestao' => 'int',
    ];
}
