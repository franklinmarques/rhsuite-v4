<?php

namespace App\Models;

use App\Entities\CompetenciaSugestaoEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaSugestaoEntity|array|null|object find($id = null)
 * @method CompetenciaSugestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaSugestaoEntity|array|null|object first()
 */
class CompetenciaSugestaoModel extends Model
{
    protected $table            = 'competencias_sugestoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaSugestaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'tipo',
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
        'nome' => ['required', 'string', 'max_length[200]'],
        'tipo' => ['required', 'integer', 'max_length[11]'],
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
