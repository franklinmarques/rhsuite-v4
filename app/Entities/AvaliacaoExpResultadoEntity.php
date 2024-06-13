<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpAvaliadorTrait;
use App\Entities\Relations\AvaliacaoExpPerguntaTrait;
use App\Models\AvaliacaoExpAlternativaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_avaliador
 * @property int $id_pergunta
 * @property int|null $id_alternativa
 * @property null|string $resposta
 * @property Time $data_avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AvaliacaoExpAlternativaEntity|array|null $alternativa
 */
class AvaliacaoExpResultadoEntity extends Entity
{
    use AvaliacaoExpAvaliadorTrait, AvaliacaoExpPerguntaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_avaliador' => 'int',
        'id_pergunta' => 'int',
        'id_alternativa' => '?int',
        'resposta' => '?string',
        'data_avaliacao' => 'datetime',
    ];

    public function getAlternativa(): AvaliacaoExpAlternativaEntity|array|null
    {
        return $this->id_alternativa ? (new AvaliacaoExpAlternativaModel)->find($this->id_alternativa) : null;
    }
}
