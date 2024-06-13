<?php

namespace App\Models;

use App\Entities\DimensionamentoEquipeMembroEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoEquipeMembroEntity|array|null|object find($id = null)
 * @method DimensionamentoEquipeMembroEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoEquipeMembroEntity|array|null|object first()
 */
class DimensionamentoEquipeMembroModel extends Model
{
    protected $table            = 'dimensionamento_equipes_membros';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoEquipeMembroEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_equipe',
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
        'id_equipe' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
