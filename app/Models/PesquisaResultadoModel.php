<?php

namespace App\Models;

use App\Entities\PesquisaResultadoEntity;
use CodeIgniter\Model;

/**
 * @method PesquisaResultadoEntity|array|null|object find($id = null)
 * @method PesquisaResultadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PesquisaResultadoEntity|array|null|object first()
 */
class PesquisaResultadoModel extends Model
{
    protected $table            = 'pesquisa_resultados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PesquisaResultadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliador',
        'id_pergunta',
        'id_alternativa',
        'valor',
        'resposta',
        'data_avaliacao',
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
        'id_avaliador' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_pergunta' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_alternativa' => ['is_natural_no_zero', 'max_length[11]'],
        'valor' => ['integer', 'max_length[11]'],
        'resposta' => [],
        'data_avaliacao' => ['required', 'valid_date'],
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
