<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaPerguntaTrait;
use App\Models\PesquisaAlternativaModel;
use App\Models\PesquisaAvaliadorModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_avaliador
 * @property int $id_pergunta
 * @property int|null $id_alternativa
 * @property int|null $valor
 * @property null|string $resposta
 * @property Time $data_avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PesquisaAvaliadorEntity|array|null $avaliador
 * @property-read PesquisaAlternativaEntity|array|null $alternativa
 */
class PesquisaResultadoEntity extends Entity
{
    use PesquisaPerguntaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_avaliador' => 'int',
        'id_pergunta' => 'int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'data_avaliacao' => 'datetime',
    ];

    public function getAvaliador(): PesquisaAvaliadorEntity|array|null
    {
        return $this->id_avaliador ? (new PesquisaAvaliadorModel)->find($this->id_avaliador) : null;
    }

    public function getAlternativa(): PesquisaAlternativaEntity|array|null
    {
        return $this->id_alternativa ? (new PesquisaAlternativaModel)->find($this->id_alternativa) : null;
    }
}
