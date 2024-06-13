<?php

namespace App\Entities;

use App\Entities\Relations\CandidatoTrait;
use App\Models\EscolaridadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_candidato
 * @property int $id_escolaridade
 * @property null|string $curso
 * @property null|string $tipo
 * @property string $instituicao
 * @property int|null $ano_conclusao
 * @property int $concluido
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EscolaridadeEntity|array|null $escolaridade
 */
class CandidatoFormacaoEntity extends Entity
{
    use CandidatoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_candidato' => 'int',
        'id_escolaridade' => 'int',
        'curso' => '?string',
        'tipo' => '?string',
        'instituicao' => 'string',
        'ano_conclusao' => '?int',
        'concluido' => 'int-bool',
    ];

    public function getEscolaridade(): EscolaridadeEntity|array|null
    {
        return $this->id_escolaridade ? (new EscolaridadeModel)->find($this->id_escolaridade) : null;
    }
}
