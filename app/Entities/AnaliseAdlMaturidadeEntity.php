<?php

namespace App\Entities;

use App\Models\AnaliseAdlProdutoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_produto
 * @property int $grau_maturidade
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseAdlProdutoEntity|array|null $produto
 */
class AnaliseAdlMaturidadeEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_produto' => 'int',
        'grau_maturidade' => 'int',
    ];

    public function getProduto(): AnaliseAdlProdutoEntity|array|null
    {
        return $this->id_produto ? (new AnaliseAdlProdutoModel)->find($this->id_produto) : null;
    }
}
