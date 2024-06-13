<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoAlternativaTrait;
use App\Entities\Relations\RecrutamentoPerguntaTrait;
use App\Models\RecrutamentoTesteModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_teste
 * @property int $id_pergunta
 * @property int|null $peso_max
 * @property int|null $id_alternativa
 * @property int|null $valor
 * @property null|string $resposta
 * @property int|null $nota
 * @property Time|null $data_avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read RecrutamentoTesteEntity|array|null $teste
 */
class RecrutamentoResultadoEntity extends Entity
{
    use RecrutamentoAlternativaTrait, RecrutamentoPerguntaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_teste' => 'int',
        'id_pergunta' => 'int',
        'peso_max' => '?int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'nota' => '?int',
        'data_avaliacao' => '?datetime',
    ];

    public function getTeste(): RecrutamentoTesteEntity|array|null
    {
        return $this->id_teste ? (new RecrutamentoTesteModel)->find($this->id_teste) : null;
    }
}
