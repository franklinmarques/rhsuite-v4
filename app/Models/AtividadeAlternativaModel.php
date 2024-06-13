<?php

namespace App\Models;

use App\Entities\AtividadeAlternativaEntity;
use CodeIgniter\Model;

/**
 * @method AtividadeAlternativaEntity|array|null|object find($id = null)
 * @method AtividadeAlternativaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadeAlternativaEntity|array|null|object first()
 */
class AtividadeAlternativaModel extends Model
{
    protected $table            = 'atividadesalternativas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadeAlternativaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'quiz',
        'alternativa',
        'correta',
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
        'quiz' => ['required', 'integer', 'max_length[11]'],
        'alternativa' => ['required'],
        'correta' => ['integer', 'max_length[1]'],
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
