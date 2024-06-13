<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Models\EadPilulaConhecimentoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_pilula_conhecimento
 * @property int $id_usuario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EadPilulaConhecimentoEntity|array|null $pilula_conhecimento
 */
class EadPilulaConhecimentoColaboradorEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_pilula_conhecimento' => 'int',
        'id_usuario' => 'int',
    ];

    public function getPilulaConhecimento(): EadPilulaConhecimentoEntity|array|null
    {
        return $this->id_pilula_conhecimento ? (new EadPilulaConhecimentoModel)->find($this->id_pilula_conhecimento) : null;
    }
}
