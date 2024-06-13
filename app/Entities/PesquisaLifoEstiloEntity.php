<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int $indice_resposta
 * @property null|string $estilo_personalidade_majoritario
 * @property null|string $estilo_personalidade_secundario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaLifoEstiloEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'indice_resposta' => 'int',
        'estilo_personalidade_majoritario' => '?string',
        'estilo_personalidade_secundario' => '?string',
    ];
}
