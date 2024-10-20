<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoUsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $tipo
 * @property UploadedFile $arquivo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoDocumentacaoEntity extends Entity
{
    use RecrutamentoUsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => 'string',
        'arquivo' => 'file-old[arquivos.curriculos]',
    ];
}
