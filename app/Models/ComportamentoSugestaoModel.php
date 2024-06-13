<?php

namespace App\Models;

use App\Entities\ComportamentoSugestaoEntity;
use CodeIgniter\Model;

/**
 * @method ComportamentoSugestaoEntity|array|null|object find($id = null)
 * @method ComportamentoSugestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ComportamentoSugestaoEntity|array|null|object first()
 */
class ComportamentoSugestaoModel extends Model
{
    protected $table            = 'comportamentos_sugestoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ComportamentoSugestaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_competencia_sugestao',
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
        'nome' => ['required', 'string'],
        'id_competencia_sugestao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
