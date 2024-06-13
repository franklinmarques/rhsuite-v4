<?php

namespace App\Models;

use App\Entities\KanbanColunaEntity;
use CodeIgniter\Model;

/**
 * @method KanbanColunaEntity|array|null|object find($id = null)
 * @method KanbanColunaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method KanbanColunaEntity|array|null|object first()
 */
class KanbanColunaModel extends Model
{
    protected $table            = 'kanban_colunas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = KanbanColunaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_quadro',
        'nome',
        'cor',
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
        'id_quadro' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'cor' => ['max_length[7]'],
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
