<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\IcomClienteTrait;
use App\Entities\Relations\IcomProdutoTrait;
use App\Models\IcomModeloPropostaModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $codigo
 * @property int $id_cliente
 * @property int|null $id_setor
 * @property null|string $codigo_alfa
 * @property string $descricao
 * @property null|string $tipo
 * @property int|null $id_produto
 * @property int|null $id_modelo_proposta
 * @property null|string $descricao_abertura
 * @property null|string $descricao_objeto
 * @property null|string $descricao_complemento
 * @property null|string $descricao_condicoes_pagamento
 * @property float|null $quantidade_horas
 * @property Time|null $data_evento
 * @property null|string $local_evento
 * @property Time $data_entrega
 * @property int|null $probabilidade_fechamento
 * @property float $valor
 * @property string $status
 * @property float|null $custo_produto_servico
 * @property float|null $custo_administrativo
 * @property float|null $impostos
 * @property float|null $margem_liquida
 * @property int|null $margem_liquida_percentual
 * @property null|string $detalhes
 * @property UploadedFile|null $arquivo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomModeloPropostaEntity|array|null $modelo_proposta
 */
class IcomPropostaEntity extends Entity
{
    use EmpresaSetorTrait, IcomClienteTrait, IcomProdutoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'codigo' => 'int',
        'id_cliente' => 'int',
        'id_setor' => '?int',
        'codigo_alfa' => '?string',
        'descricao' => 'string',
        'tipo' => '?string',
        'id_produto' => '?int',
        'id_modelo_proposta' => '?int',
        'descricao_abertura' => '?string',
        'descricao_objeto' => '?string',
        'descricao_complemento' => '?string',
        'descricao_condicoes_pagamento' => '?string',
        'quantidade_horas' => '?float',
        'data_evento' => '?datetime',
        'local_evento' => '?string',
        'data_entrega' => 'datetime',
        'probabilidade_fechamento' => '?int',
        'valor' => 'float',
        'status' => 'string',
        'custo_produto_servico' => '?float',
        'custo_administrativo' => '?float',
        'impostos' => '?float',
        'margem_liquida' => '?float',
        'margem_liquida_percentual' => '?int',
        'detalhes' => '?string',
        'arquivo' => '?file-old[arquivos.icom.propostas]',
    ];

    public function getModeloProposta(): IcomModeloPropostaEntity|array|null
    {
        return $this->id_modelo_proposta ? (new IcomModeloPropostaModel)->find($this->id_modelo_proposta) : null;
    }
}
