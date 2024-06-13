<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaContratoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_contrato
 * @property string $nome
 * @property null|string $numero_empenho
 * @property int $ano
 * @property int $semestre
 * @property null|string $escolas_nao_cadastradas
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaOrdemServicoEntity extends Entity
{
    use EducacaoInclusivaContratoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_contrato' => 'int',
        'nome' => 'string',
        'numero_empenho' => '?string',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'escolas_nao_cadastradas' => '?string',
    ];
}
