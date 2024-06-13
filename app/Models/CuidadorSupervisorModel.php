<?php

namespace App\Models;

use App\Entities\CuidadorSupervisorEntity;
use CodeIgniter\Model;

/**
 * @method CuidadorSupervisorEntity|array|null|object find($id = null)
 * @method CuidadorSupervisorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CuidadorSupervisorEntity|array|null|object first()
 */
class CuidadorSupervisorModel extends Model
{
    protected $table            = 'cd_supervisores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CuidadorSupervisorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_supervisor',
        'id_escola',
        'turno',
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
        'id_supervisor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'turno' => ['required', 'exact_length[1]'],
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
