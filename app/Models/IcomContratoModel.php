<?php

namespace App\Models;

use App\Entities\IcomContratoEntity;
use CodeIgniter\Model;

/**
 * @method IcomContratoEntity|array|null|object find($id = null)
 * @method IcomContratoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomContratoEntity|array|null|object first()
 */
class IcomContratoModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_contratos';
    protected $primaryKey       = 'codigo';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomContratoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'codigo',
        'id_empresa',
        'codigo_proposta',
        'tipo_contrato',
        'centro_custo',
        'condicoes_pagamento',
        'data_vencimento',
        'status_ativo',
        'arquivo',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'codigo' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'codigo_proposta' => ['required', 'integer', 'max_length[11]'],
        'tipo_contrato' => ['required', 'exact_length[1]'],
        'centro_custo' => ['max_length[255]'],
        'condicoes_pagamento' => ['max_length[255]'],
        'data_vencimento' => ['required', 'valid_date'],
        'status_ativo' => ['required', 'integer', 'max_length[1]'],
        'arquivo' => ['max_length[255]', 'mime_in[arquivo,application/pdf]'],
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
