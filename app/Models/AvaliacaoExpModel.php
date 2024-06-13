<?php

namespace App\Models;

use App\Entities\AvaliacaoExpEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpEntity|array|null|object find($id = null)
 * @method AvaliacaoExpEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpEntity|array|null|object first()
 */
class AvaliacaoExpModel extends Model
{
    protected $table            = 'avaliacao_exp';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AvaliacaoExpEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_modelo',
        'data_inicio',
        'data_termino',
        'ativo',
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
        'nome' => ['required', 'string', 'max_length[50]'],
        'id_modelo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'ativo' => ['required', 'integer', 'max_length[1]'],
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
