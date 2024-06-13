<?php

namespace App\Models;

use App\Entities\PdiEntity;
use CodeIgniter\Model;

/**
 * @method PdiEntity|array|null|object find($id = null)
 * @method PdiEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PdiEntity|array|null|object first()
 */
class PdiModel extends Model
{
    protected $table            = 'pdi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PdiEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'nome',
        'descricao',
        'data_inicio',
        'data_termino',
        'observacao',
        'status',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'descricao' => ['permit_empty', 'max_length[4294967295]'],
        'data_inicio' => ['permit_empty', 'valid_date'],
        'data_termino' => ['permit_empty', 'valid_date'],
        'observacao' => ['permit_empty', 'max_length[4294967295]'],
        'status' => ['permit_empty', 'exact_length[1]'],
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
