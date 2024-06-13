<?php

namespace App\Models;

use App\Entities\RecrutamentoCargoEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoCargoEntity|array|null|object find($id = null)
 * @method RecrutamentoCargoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoCargoEntity|array|null|object first()
 */
class RecrutamentoCargoModel extends Model
{
    protected $table            = 'recrutamento_cargos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoCargoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_recrutamento',
        'cargo',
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
        'id_recrutamento' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'cargo' => ['required', 'max_length[50]'],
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
