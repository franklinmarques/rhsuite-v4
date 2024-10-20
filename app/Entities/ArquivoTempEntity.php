<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_usuario
 * @property UploadedFile|null $arquivo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ArquivoTempEntity extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => '?int',
        'arquivo' => '?file-old[arquivos.temp]',
    ];
}
