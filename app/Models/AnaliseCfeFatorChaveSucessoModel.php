<?php

namespace App\Models;

use App\Entities\AnaliseCfeFatorChaveSucessoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseCfeFatorChaveSucessoEntity|array|null|object find($id = null)
 * @method AnaliseCfeFatorChaveSucessoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseCfeFatorChaveSucessoEntity|array|null|object first()
 */
class AnaliseCfeFatorChaveSucessoModel extends Model
{
    protected $table            = 'analise_cfe_fatores_chave_sucesso';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseCfeFatorChaveSucessoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'fator_chave',
        'peso',
        'impacto',
        'resultado',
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
        'id_analise' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'fator_chave' => ['required', 'string'],
        'peso' => ['permit_empty', 'integer', 'max_length[3]'],
        'impacto' => ['permit_empty', 'integer', 'max_length[1]'],
        'resultado' => ['permit_empty', 'integer', 'max_length[3]'],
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
