<?php

namespace App\Models;

use App\Entities\IcomAlocacaoEntity;
use CodeIgniter\Model;

/**
 * @method IcomAlocacaoEntity|array|null|object find($id = null)
 * @method IcomAlocacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomAlocacaoEntity|array|null|object first()
 */
class IcomAlocacaoModel extends Model
{
    protected $table            = 'icom_alocacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomAlocacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_depto',
        'id_area',
        'id_setor',
        'mes',
        'ano',
        'data_aprovacao_pagto',
        'id_usuario_aprovador_pagto',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_depto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'mes' => ['required', 'integer', 'max_length[2]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'data_aprovacao_pagto' => ['valid_date'],
        'id_usuario_aprovador_pagto' => ['max_length[255]'],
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
