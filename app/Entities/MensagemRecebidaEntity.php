<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_remetente
 * @property int $id_destinatario
 * @property null|string $titulo
 * @property string $mensagem
 * @property UploadedFile|null $anexo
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
        'anexo' => '?file-old[arquivos.temp]',
        'data_cadastro' => 'datetime',
        'status' => 'int',
    ];
}
