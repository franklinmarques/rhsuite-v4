<?php

namespace App\Entities;

use App\Models\AnaliseAdlModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property string $nome
 * @property int $posicao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseAdlEntity|array|null $analise
 */
class AnaliseAdlProdutoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'posicao' => 'int',
    ];

    public function getAnalise(): AnaliseAdlEntity|array|null
    {
        return $this->id_analise ? (new AnaliseAdlModel)->find($this->id_analise) : null;
    }
}
