<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaDiretoriaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_diretoria
 * @property string $nome
 * @property int|null $qtde_semestres
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaCursoEntity extends Entity
{
    use EducacaoInclusivaDiretoriaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_diretoria' => 'int',
        'nome' => 'string',
        'qtde_semestres' => '?int-bool',
    ];
}
