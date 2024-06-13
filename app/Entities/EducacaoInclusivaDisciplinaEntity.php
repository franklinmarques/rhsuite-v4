<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaCursoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_curso
 * @property string $nome
 * @property int|null $qtde_semestres
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaDisciplinaEntity extends Entity
{
    use EducacaoInclusivaCursoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_curso' => 'int',
        'nome' => 'string',
        'qtde_semestres' => '?int-bool',
    ];
}
