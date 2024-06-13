<?php

namespace App\Models;

use App\Entities\CandidatoVagaEntity;
use CodeIgniter\Model;

/**
 * @method CandidatoVagaEntity|array|null|object find($id = null)
 * @method CandidatoVagaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CandidatoVagaEntity|array|null|object first()
 */
class CandidatoVagaModel extends Model
{
    protected $table            = 'candidatos_vagas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CandidatoVagaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_candidato',
        'codigo_vaga',
        'data_cadastro',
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
        'id_candidato' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'codigo_vaga' => ['required', 'integer', 'max_length[11]'],
        'data_cadastro' => ['required', 'valid_date'],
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
