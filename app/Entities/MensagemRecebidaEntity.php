<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_remetente
 * @property int $id_destinatario
 * @property null|string $titulo
 * @property string $mensagem
 * @property null|string $anexo
 * @property Time $data_cadastro
 * @property int $status
 */
class MensagemRecebidaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_remetente' => 'int',
        'id_destinatario' => 'int',
        'titulo' => '?string',
        'mensagem' => 'string',
        'anexo' => '?string',
        'data_cadastro' => 'datetime',
        'status' => 'int',
    ];
}
