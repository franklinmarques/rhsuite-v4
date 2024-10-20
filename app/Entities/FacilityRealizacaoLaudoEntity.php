<?php

namespace App\Entities;

use App\Entities\Relations\FacilityItemTrait;
use App\Entities\Relations\FacilityRealizacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_realizacao
 * @property int $id_item
 * @property UploadedFile $arquivo
 * @property string $tipo_mime
 * @property Time $data_cadastro
 * @property null|string $local_armazem
 * @property null|string $sala_box
 * @property UploadedFile|null $arquivo_fisico
 * @property null|string $pasta_caixa
 * @property null|string $codigo_localizador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class FacilityRealizacaoLaudoEntity extends Entity
{
    use FacilityItemTrait, FacilityRealizacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_realizacao' => 'int',
        'id_item' => 'int',
        'arquivo' => 'file-old[arquivos.laudos]',
        'tipo_mime' => 'string',
        'data_cadastro' => 'datetime',
        'local_armazem' => '?string',
        'sala_box' => '?string',
        'arquivo_fisico' => '?string',
        'pasta_caixa' => '?string',
        'codigo_localizador' => '?string',
    ];
}
