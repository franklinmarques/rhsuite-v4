<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\IcomPropostaModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $codigo
 * @property int $id_empresa
 * @property int $codigo_proposta
 * @property string $tipo_contrato
 * @property null|string $centro_custo
 * @property null|string $condicoes_pagamento
 * @property Time $data_vencimento
 * @property int $status_ativo
 * @property UploadedFile|null $arquivo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomPropostaEntity|array|null $proposta
 */
class IcomContratoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'codigo' => 'int',
        'id_empresa' => 'int',
        'codigo_proposta' => 'int',
        'tipo_contrato' => 'string',
        'centro_custo' => '?string',
        'condicoes_pagamento' => '?string',
        'data_vencimento' => 'datetime',
        'status_ativo' => 'int-bool',
        'arquivo' => '?file-old[arquivos.icom.contratos]',
    ];

    public function getProposta(): IcomPropostaEntity|array|null
    {
        return $this->codigo_proposta ? (new IcomPropostaModel)->find($this->codigo_proposta) : null;
    }
}
