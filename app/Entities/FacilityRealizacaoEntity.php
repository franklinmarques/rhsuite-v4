<?php

namespace App\Entities;

use App\Entities\Relations\FacilityModeloTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_modelo
 * @property int $mes
 * @property int $ano
 * @property int $pendencias
 * @property int|null $id_usuario_vistoriador
 * @property null|string $tipo_executor
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $usuario_vistoriador
 */
class FacilityRealizacaoEntity extends Entity
{
    use FacilityModeloTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_modelo' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'pendencias' => 'int-bool',
        'id_usuario_vistoriador' => '?int',
        'tipo_executor' => '?string',
        'status' => 'string',
    ];

    public function getUsuarioVistoriador(): UsuarioEntity|array|null
    {
        return $this->id_usuario_vistoriador ? (new UsuarioModel)->find($this->id_usuario_vistoriador) : null;
    }
}
