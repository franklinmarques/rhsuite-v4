<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $titulo
 * @property null|string $descricao
 * @property string $tipo_arquivo
 * @property null|string $arquivo_pdf
 * @property null|string $arquivo_video
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioEadEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => 'string',
        'descricao' => '?string',
        'tipo_arquivo' => 'string',
        'arquivo_pdf' => '?string',
        'arquivo_video' => '?string',
    ];
}
