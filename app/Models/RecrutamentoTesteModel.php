<?php

namespace App\Models;

use App\Entities\RecrutamentoTesteEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoTesteEntity|array|null|object find($id = null)
 * @method RecrutamentoTesteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoTesteEntity|array|null|object first()
 */
class RecrutamentoTesteModel extends Model
{
    protected $table            = 'recrutamento_testes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoTesteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_candidato',
        'id_modelo',
        'data_inicio',
        'data_termino',
        'minutos_duracao',
        'aleatorizacao',
        'data_acesso',
        'data_envio',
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
        'id_modelo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'minutos_duracao' => ['integer', 'max_length[11]'],
        'aleatorizacao' => ['exact_length[1]'],
        'data_acesso' => ['valid_date'],
        'data_envio' => ['valid_date'],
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
