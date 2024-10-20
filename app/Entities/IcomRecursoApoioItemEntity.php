<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property int|null $tipo_old
 * @property null|string $tipo
 * @property null|string $versao
 * @property int $mes
 * @property int $ano
 * @property null|string $descricao
 * @property UploadedFile $arquivo
 * @property int $privado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioItemEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'tipo_old' => '?int',
        'tipo' => '?string',
        'versao' => '?string',
        'mes' => 'int',
        'ano' => 'int',
        'descricao' => '?string',
        'arquivo' => 'file-old[arquivos.icom.pdf]',
        'privado' => 'int-bool',
    ];
}
