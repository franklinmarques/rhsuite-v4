<?php

namespace App\Models;

use App\Entities\AnaliseLucratividadeProdutoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseLucratividadeProdutoEntity|array|null|object find($id = null)
 * @method AnaliseLucratividadeProdutoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseLucratividadeProdutoEntity|array|null|object first()
 */
class AnaliseLucratividadeProdutoModel extends Model
{
    protected $table            = 'analise_lucratividade_produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseLucratividadeProdutoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'nome',
        'categoria',
        'nivel',
        'potencial_valor',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'categoria' => ['required', 'exact_length[1]'],
        'nivel' => ['required', 'integer', 'max_length[1]'],
        'potencial_valor' => ['decimal', 'max_length[10]'],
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
