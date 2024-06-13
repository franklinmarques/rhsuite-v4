<?php

namespace App\Models;

use App\Entities\AvaliadorAvaliadoEntity;
use CodeIgniter\Model;

/**
 * @method AvaliadorAvaliadoEntity|array|null|object find($id = null)
 * @method AvaliadorAvaliadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliadorAvaliadoEntity|array|null|object first()
 */
class AvaliadorAvaliadoModel extends Model
{
    protected $table            = 'avaliador_avaliados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AvaliadorAvaliadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'avaliado',
        'avaliador_1',
        'avaliador_2',
        'avaliador_3',
        'avaliador_4',
        'avaliador_5',
        'id_avaliacao',
        'status',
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
        'avaliado' => ['required', 'integer', 'max_length[11]'],
        'avaliador_1' => ['required', 'integer', 'max_length[11]'],
        'avaliador_2' => ['required', 'integer', 'max_length[11]'],
        'avaliador_3' => ['required', 'integer', 'max_length[11]'],
        'avaliador_4' => ['required', 'integer', 'max_length[11]'],
        'avaliador_5' => ['required', 'integer', 'max_length[11]'],
        'id_avaliacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'status' => ['required', 'integer', 'max_length[11]'],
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
