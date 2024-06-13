<?php

namespace App\Models;

use App\Entities\AtividadeEtapaEntity;
use CodeIgniter\Model;

/**
 * @method AtividadeEtapaEntity|array|null|object find($id = null)
 * @method AtividadeEtapaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadeEtapaEntity|array|null|object first()
 */
class AtividadeEtapaModel extends Model
{
    protected $table            = 'atividades_etapas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadeEtapaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_workflow',
        'nome',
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
        'id_workflow' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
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
