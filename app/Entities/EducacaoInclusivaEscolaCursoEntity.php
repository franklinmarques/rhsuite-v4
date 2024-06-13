<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaCursoTrait;
use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Models\EducacaoInclusivaDiretoriaCursoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_escola
 * @property int $id_curso
 * @property int|null $id_diretoria_curso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaDiretoriaCursoEntity|array|null $diretoria_curso
 */
class EducacaoInclusivaEscolaCursoEntity extends Entity
{
    use EducacaoInclusivaCursoTrait, EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_escola' => 'int',
        'id_curso' => 'int',
        'id_diretoria_curso' => '?int',
    ];

    public function getDiretoriaCurso(): EducacaoInclusivaDiretoriaCursoEntity|array|null
    {
        return $this->id_diretoria_curso ? (new EducacaoInclusivaDiretoriaCursoModel)->find($this->id_diretoria_curso) : null;
    }
}
