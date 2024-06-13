<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaControleDeMaterialEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaControleDeMaterialEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaControleDeMaterialEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaControleDeMaterialEntity|array|null|object first()
 */
class EducacaoInclusivaControleMaterialModel extends Model
{
    protected $table            = 'ei_controle_materiais';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaControleDeMaterialEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_frequencia',
        'id_insumo',
        'qtde',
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
        'id_frequencia' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_insumo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'qtde' => ['required', 'integer', 'max_length[11]'],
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
