<?php

namespace App\Entities;

use App\Models\CompraFornecedorPrestadorModel;
use App\Models\CompraOrcamentoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_orcamento
 * @property int $id_fornecedor
 * @property int $empresa_contratada
 * @property float|null $preco
 * @property float|null $frete
 * @property float|null $desconto
 * @property Time|null $prazo_entrega
 * @property Time|null $validade_proposta
 * @property null|string $contato
 * @property null|string $telefone
 * @property null|string $email
 * @property null|string $status
 * @property int|null $iq
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CompraOrcamentoEntity|array|null $orcamento
 * @property-read CompraFornecedorPrestadorEntity|array|null $fornecedor_prestador
 */
class CompraOrcamentoEmpresaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_orcamento' => 'int',
        'id_fornecedor' => 'int',
        'empresa_contratada' => 'int-bool',
        'preco' => '?float',
        'frete' => '?float',
        'desconto' => '?float',
        'prazo_entrega' => '?datetime',
        'validade_proposta' => '?datetime',
        'contato' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'status' => '?string',
        'iq' => '?int-bool',
        'observacoes' => '?string',
    ];

    public function getOrcamento(): CompraOrcamentoEntity|array|null
    {
        return $this->id_orcamento ? (new CompraOrcamentoModel)->find($this->id_orcamento) : null;
    }

    public function getFornecedorPrestador(): CompraFornecedorPrestadorEntity|array|null
    {
        return $this->id_fornecedor ? (new CompraFornecedorPrestadorModel)->find($this->id_fornecedor) : null;
    }
}
