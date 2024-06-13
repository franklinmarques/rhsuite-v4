<?php

namespace App\Models;

use App\Entities\RecrutamentoCandidatoEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoCandidatoEntity|array|null|object find($id = null)
 * @method RecrutamentoCandidatoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoCandidatoEntity|array|null|object first()
 */
class RecrutamentoCandidatoModel extends Model
{
    protected $table            = 'recrutamento_candidatos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoCandidatoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cargo',
        'id_usuario',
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
        'id_cargo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
