<?php

namespace App\Entities\Relations;

use App\Entities\PapdPacienteEntity;
use App\Models\PapdPacienteModel;

/**
 * @property int|null $id_paciente
 * @property-read PapdPacienteEntity|array|null $paciente
 */
trait PapdPacienteTrait
{
    public function getPaciente(): PapdPacienteEntity|array|null
    {
        return $this->id_paciente ? (new PapdPacienteModel)->find($this->id_paciente) : null;
    }
}
