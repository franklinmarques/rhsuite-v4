<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_empresa
 * @property Time $data_afastamento
 * @property int|null $motivo_afastamento
 * @property null|string $motivo_afastamento_bck
 * @property Time|null $data_pericia_medica
 * @property Time|null $data_limite_beneficio
 * @property Time|null $data_retorno
 * @property null|string $historico_afastamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioAfastamentoEntity extends Entity
{
    use UsuarioEmpresaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_empresa' => 'int',
        'data_afastamento' => 'datetime',
        'motivo_afastamento' => '?int',
        'motivo_afastamento_bck' => '?string',
        'data_pericia_medica' => '?datetime',
        'data_limite_beneficio' => '?datetime',
        'data_retorno' => '?datetime',
        'historico_afastamento' => '?string',
    ];
}
