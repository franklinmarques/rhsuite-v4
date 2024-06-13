<?php

namespace App\Models;

use App\Entities\RecrutamentoModeloEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoModeloEntity|array|null|object find($id = null)
 * @method RecrutamentoModeloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoModeloEntity|array|null|object first()
 */
class RecrutamentoModeloModel extends Model
{
    protected $table            = 'recrutamento_modelos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoModeloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
        'tipo_old',
        'observacoes',
        'instrucoes',
        'aleatorizacao',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[50]'],
        'tipo' => ['required', 'exact_length[1]'],
        'tipo_old' => ['required', 'exact_length[1]'],
        'observacoes' => [],
        'instrucoes' => [],
        'aleatorizacao' => ['exact_length[1]'],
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
