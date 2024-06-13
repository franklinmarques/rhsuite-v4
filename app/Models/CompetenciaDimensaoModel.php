<?php

namespace App\Models;

use App\Entities\CompetenciaDimensaoEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaDimensaoEntity|array|null|object find($id = null)
 * @method CompetenciaDimensaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaDimensaoEntity|array|null|object first()
 */
class CompetenciaDimensaoModel extends Model
{
    protected $table            = 'competencias_dimensoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaDimensaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_modelo',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'id_modelo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
