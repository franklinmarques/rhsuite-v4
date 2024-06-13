<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property string $titulo
 * @property null|string $pergunta
 * @property null|string $resposta
 * @property null|string $palavras_chave
 * @property int|null $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioDuvidaTilEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'titulo' => 'string',
        'pergunta' => '?string',
        'resposta' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int-bool',
    ];
}
