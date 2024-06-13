<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $nome_usuario
 * @property string $tipo_usuario
 * @property string $url_pagina
 * @property Time $data_hora_acesso
 * @property Time|null $data_hora_atualizacao
 */
class Abcbr304PaginaVisitadaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['data_hora_acesso', 'data_hora_atualizacao'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => '?int',
        'id_usuario' => 'int',
        'nome_usuario' => 'string',
        'tipo_usuario' => 'string',
        'url_pagina' => 'string',
    ];
}
