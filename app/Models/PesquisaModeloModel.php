<?php

namespace App\Models;

use App\Entities\PesquisaModeloEntity;
use CodeIgniter\Model;

/**
 * @method PesquisaModeloEntity|array|null|object find($id = null)
 * @method PesquisaModeloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PesquisaModeloEntity|array|null|object first()
 */
class PesquisaModeloModel extends Model
{
    protected $table            = 'pesquisa_modelos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PesquisaModeloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
        'observacoes',
        'instrucoes',
        'exclusao_bloqueada',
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
        'observacoes' => ['permit_empty', 'max_length[4294967295]'],
        'instrucoes' => ['permit_empty', 'max_length[4294967295]'],
        'exclusao_bloqueada' => ['required', 'integer', 'max_length[1]'],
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
