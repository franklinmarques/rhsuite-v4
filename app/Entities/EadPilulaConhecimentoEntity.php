<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\EadPilulaConhecimentoAreaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_curso
 * @property int|null $id_pilula_conhecimento_area
 * @property int $publico
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EadPilulaConhecimentoAreaEntity|array|null $pilula_conhecimento_area
 */
class EadPilulaConhecimentoEntity extends Entity
{
    use EadCursoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_curso' => 'int',
        'id_pilula_conhecimento_area' => '?int',
        'publico' => 'int-bool',
    ];

    public function getPilulaConhecimentoArea(): EadPilulaConhecimentoAreaEntity|array|null
    {
        return $this->id_pilula_conhecimento_area ? (new EadPilulaConhecimentoAreaModel)->find($this->id_pilula_conhecimento_area) : null;
    }
}
