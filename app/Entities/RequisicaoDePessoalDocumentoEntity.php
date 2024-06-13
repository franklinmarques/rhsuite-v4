<?php

namespace App\Entities;

use App\Entities\Relations\RequisicaoDePessoalCandidatoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_candidato
 * @property string $nome_arquivo
 * @property string $tipo_arquivo
 * @property Time $data_upload
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalDocumentoEntity extends Entity
{
    use RequisicaoDePessoalCandidatoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_candidato' => 'int',
        'nome_arquivo' => 'string',
        'tipo_arquivo' => 'string',
        'data_upload' => 'datetime',
    ];
}
