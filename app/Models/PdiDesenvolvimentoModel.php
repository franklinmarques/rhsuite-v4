<?php

namespace App\Models;

use App\Entities\PdiDesenvolvimentoEntity;
use CodeIgniter\Model;

/**
 * @method PdiDesenvolvimentoEntity|array|null|object find($id = null)
 * @method PdiDesenvolvimentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PdiDesenvolvimentoEntity|array|null|object first()
 */
class PdiDesenvolvimentoModel extends Model
{
    protected $table            = 'pdi_desenvolvimento';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PdiDesenvolvimentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_pdi',
        'competencia',
        'descricao',
        'expectativa',
        'resultado',
        'data_inicio',
        'data_termino',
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
        'id_pdi' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'competencia' => ['required', 'max_length[45]'],
        'descricao' => ['required'],
        'expectativa' => ['required'],
        'resultado' => ['required'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'status' => ['exact_length[1]'],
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
