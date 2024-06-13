<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaMatriculadoTrait;
use App\Models\EducacaoInclusivaAlocadoHorarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_matriculado
 * @property int $id_alocado_horario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaAlocadoHorarioEntity|array|null $alocado_horario
 */
class EducacaoInclusivaMatriculadoTurmaEntity extends Entity
{
    use EducacaoInclusivaMatriculadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'id_alocado_horario' => 'int',
    ];

    public function getAlocadoHorario(): EducacaoInclusivaAlocadoHorarioEntity|array|null
    {
        return $this->id_alocado_horario ? (new EducacaoInclusivaAlocadoHorarioModel)->find($this->id_alocado_horario) : null;
    }
}
