<?php

namespace App\Entities;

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
 */
class FacilityOrcamentoEmpresaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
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
}
