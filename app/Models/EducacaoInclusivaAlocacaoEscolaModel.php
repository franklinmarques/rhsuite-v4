<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaAlocacaoEscolaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaAlocacaoEscolaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaAlocacaoEscolaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaAlocacaoEscolaEntity|array|null|object first()
 */
class EducacaoInclusivaAlocacaoEscolaModel extends Model
{
    protected $table            = 'ei_alocacoes_escolas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaAlocacaoEscolaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'id_os_escola',
        'id_escola',
        'codigo',
        'escola',
        'municipio',
        'ordem_servico',
        'contrato',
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
        'id_alocacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_os_escola' => ['is_natural_no_zero', 'max_length[11]'],
        'id_escola' => ['is_natural_no_zero', 'max_length[11]'],
        'codigo' => ['integer', 'max_length[4]'],
        'escola' => ['required', 'max_length[255]'],
        'municipio' => ['required', 'max_length[255]'],
        'ordem_servico' => ['required', 'max_length[255]'],
        'contrato' => ['required', 'max_length[30]'],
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
