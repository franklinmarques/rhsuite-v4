<?php

namespace App\Entities;

use App\Models\CuidadorAlocadoModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property Time $data
 * @property Time|null $data_afastamento
 * @property int|null $id_cuidador_sub
 * @property string $status
 * @property int|null $qtde_dias
 * @property Time|null $apontamento_asc
 * @property Time|null $apontamento_desc
 * @property int|null $saldo
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CuidadorAlocadoEntity|array|null $alocado
 * @property-read UsuarioEntity|array|null $cuidador_sub
 */
class CuidadorApontamentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'datetime',
        'data_afastamento' => '?datetime',
        'id_cuidador_sub' => '?int',
        'status' => 'string',
        'qtde_dias' => '?int',
        'apontamento_asc' => '?datetime',
        'apontamento_desc' => '?datetime',
        'saldo' => '?int',
        'observacoes' => '?string',
    ];

    public function getAlocado(): CuidadorAlocadoEntity|array|null
    {
        return $this->id_alocado ? (new CuidadorAlocadoModel)->find($this->id_alocado) : null;
    }

    public function getCuidadorSub(): UsuarioEntity|array|null
    {
        return $this->id_cuidador_sub ? (new UsuarioModel)->find($this->id_cuidador_sub) : null;
    }
}
