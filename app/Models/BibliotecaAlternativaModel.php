<?php

namespace App\Models;

use App\Entities\BibliotecaAlternativaEntity;
use CodeIgniter\Model;

/**
 * @method BibliotecaAlternativaEntity|array|null|object find($id = null)
 * @method BibliotecaAlternativaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method BibliotecaAlternativaEntity|array|null|object first()
 */
class BibliotecaAlternativaModel extends Model
{
    protected $table            = 'biblioteca_alternativas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = BibliotecaAlternativaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_questao',
        'alternativa',
        'peso',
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
        'id_questao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'alternativa' => ['required'],
        'peso' => ['required', 'integer', 'max_length[3]'],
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
