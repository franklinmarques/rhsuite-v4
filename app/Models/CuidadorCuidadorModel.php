<?php

namespace App\Models;

use App\Entities\CuidadorCuidadorEntity;
use CodeIgniter\Model;

/**
 * @method CuidadorCuidadorEntity|array|null|object find($id = null)
 * @method CuidadorCuidadorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CuidadorCuidadorEntity|array|null|object first()
 */
class CuidadorCuidadorModel extends Model
{
    protected $table            = 'cd_cuidadores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CuidadorCuidadorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cuidador',
        'id_escola',
        'id_supervisor',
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
        'id_cuidador' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_supervisor' => ['is_natural_no_zero', 'max_length[11]'],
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
