<?php

namespace App\Entities\Relations;

use App\Entities\AnaliseGeProdutoEntity;
use App\Models\AnaliseGeProdutoModel;

/**
 * @property int $id_produto
 * @property-read AnaliseGeProdutoEntity|array|null $analise_ge_produto
 */
trait AnaliseGeProdutoTrait
{
    public function getAnaliseGeProduto(): AnaliseGeProdutoEntity|array|null
    {
        return $this->id_produto ? (new AnaliseGeProdutoModel)->find($this->id_produto) : null;
    }
}
