<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaOrdemServicoEscolaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaOrdemServicoEscolaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaOrdemServicoEscolaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaOrdemServicoEscolaEntity|array|null|object first()
 */
class EducacaoInclusivaOrdemServicoEscolaModel extends Model
{
    protected $table            = 'ei_ordens_servico_escolas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaOrdemServicoEscolaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_ordem_servico',
        'id_escola',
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
        'id_ordem_servico' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
