<?php

namespace App\Entities;

use App\Models\AnaliseMulticriterioDimensaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_dimensao
 * @property string $nome
 * @property null|string $descricao
 * @property int|null $peso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseMulticriterioDimensaoEntity|array|null $analise_multicriterio_dimensao
 */
class AnaliseMulticriterioCriterioEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_dimensao' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'peso' => '?int',
    ];

    public function getAnaliseMulticriterioDimensao(): AnaliseMulticriterioDimensaoEntity|array|null
    {
        return $this->id_dimensao ? (new AnaliseMulticriterioDimensaoModel)->find($this->id_dimensao) : null;
    }
}
