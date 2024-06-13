<?php

namespace App\Entities\Relations;

use App\Entities\IcomProdutoEntity;
use App\Models\IcomProdutoModel;

/**
 * @property int|null $id_produto
 * @property-read IcomProdutoEntity|array|null $produto
 */
trait IcomProdutoTrait
{
    public function getProduto(): IcomProdutoEntity|array|null
    {
        return $this->id_produto ? (new IcomProdutoModel)->find($this->id_produto) : null;
    }
}
