<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaTrait;
use App\Models\PesquisaCategoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int|null $id_categoria
 * @property string $pergunta
 * @property string $tipo_resposta
 * @property int|null $tipo_eneagrama
 * @property null|string $prefixo_resposta
 * @property int|null $justificativa
 * @property int|null $valor_min
 * @property int|null $valor_max
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PesquisaCategoriaEntity|array|null $categoria
 */
class PesquisaPerguntaEntity extends Entity
{
    use PesquisaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_categoria' => '?int',
        'pergunta' => 'string',
        'tipo_resposta' => 'string',
        'tipo_eneagrama' => '?int',
        'prefixo_resposta' => '?string',
        'justificativa' => '?int',
        'valor_min' => '?int',
        'valor_max' => '?int',
    ];

    public function getCategoria(): PesquisaCategoriaEntity|array|null
    {
        return $this->id_categoria ? (new PesquisaCategoriaModel)->find($this->id_categoria) : null;
    }
}
