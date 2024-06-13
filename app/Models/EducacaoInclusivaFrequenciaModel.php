<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaFrequenciaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaFrequenciaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaFrequenciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaFrequenciaEntity|array|null|object first()
 */
class EducacaoInclusivaFrequenciaModel extends Model
{
    protected $table            = 'ei_frequencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaFrequenciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_matriculado',
        'data',
        'status',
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
        'id_matriculado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'status' => ['exact_length[2]'],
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
