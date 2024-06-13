<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $depto
 * @property string $area
 * @property string $contrato
 * @property Time|null $data_assinatura
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoContratoEntity extends Entity
{
    use UsuarioEmpresaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => '?int',
        'nome' => 'string',
        'depto' => 'string',
        'area' => 'string',
        'contrato' => 'string',
        'data_assinatura' => '?datetime',
    ];
}
