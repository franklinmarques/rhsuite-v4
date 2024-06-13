<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMapaUnidadeEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMapaUnidadeEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMapaUnidadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMapaUnidadeEntity|array|null|object first()
 */
class EducacaoInclusivaMapaUnidadeModel extends Model
{
    protected $table            = 'ei_mapa_unidades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMapaUnidadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'id_escola',
        'escola',
        'municipio',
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
        'id_escola' => ['is_natural_no_zero', 'max_length[11]'],
        'escola' => ['required', 'max_length[255]'],
        'municipio' => ['required', 'max_length[255]'],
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
