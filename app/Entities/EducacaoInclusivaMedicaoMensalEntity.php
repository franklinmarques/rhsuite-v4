<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaDiretoriaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $ano
 * @property int $semestre
 * @property int $mes
 * @property null|string $depto
 * @property int|null $id_diretoria
 * @property int $total_escolas
 * @property int $total_alunos
 * @property int $total_cuidadores
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaMedicaoMensalEntity extends Entity
{
    use EducacaoInclusivaDiretoriaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'mes' => 'int',
        'depto' => '?string',
        'id_diretoria' => '?int',
        'total_escolas' => 'int',
        'total_alunos' => 'int',
        'total_cuidadores' => 'int',
        'observacoes' => '?string',
    ];
}
