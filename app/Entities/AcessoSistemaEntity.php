<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property null|string $tipo
 * @property Time $data_acesso
 * @property Time|null $data_atualizacao
 * @property Time|null $data_saida
 * @property null|string $endereco_ip
 * @property null|string $agente_usuario
 * @property null|string $id_sessao
 */
class AcessoSistemaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['data_acesso', 'data_atualizacao', 'data_saida'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => '?string',
        'endereco_ip' => '?string',
        'agente_usuario' => '?string',
        'id_sessao' => '?string',
    ];
}
