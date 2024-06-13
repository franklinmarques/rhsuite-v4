<?php

namespace App\Entities;

use App\Models\EducacaoInclusivaDisciplinaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_semestre
 * @property int $id_disciplina
 * @property int|null $id_cuidador
 * @property int|null $dia_semana
 * @property Time|null $hora_inicio
 * @property Time|null $hora_termino
 * @property null|string $periodo
 * @property float|null $nota
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaDisciplinaEntity|array|null $disciplina
 */
class EducacaoInclusivaAlunoTurmaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_semestre' => 'int',
        'id_disciplina' => 'int',
        'id_cuidador' => '?int',
        'dia_semana' => '?int',
        'hora_inicio' => '?datetime',
        'hora_termino' => '?datetime',
        'periodo' => '?string',
        'nota' => '?float',
    ];

    public function getDisciplina(): EducacaoInclusivaDisciplinaEntity|array|null
    {
        return $this->id_disciplina ? (new EducacaoInclusivaDisciplinaModel)->find($this->id_disciplina) : null;
    }
}
