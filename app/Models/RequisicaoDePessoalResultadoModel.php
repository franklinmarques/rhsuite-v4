<?php

namespace App\Models;

use App\Entities\RequisicaoDePessoalResultadoEntity;
use CodeIgniter\Model;

/**
 * @method RequisicaoDePessoalResultadoEntity|array|null|object find($id = null)
 * @method RequisicaoDePessoalResultadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RequisicaoDePessoalResultadoEntity|array|null|object first()
 */
class RequisicaoDePessoalResultadoModel extends Model
{
    protected $table            = 'requisicoes_pessoal_resultados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RequisicaoDePessoalResultadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_teste',
        'id_pergunta',
        'peso_max',
        'id_alternativa',
        'valor',
        'resposta',
        'nota',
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
        'id_teste' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_pergunta' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'peso_max' => ['integer', 'max_length[3]'],
        'id_alternativa' => ['is_natural_no_zero', 'max_length[11]'],
        'valor' => ['integer', 'max_length[11]'],
        'resposta' => [],
        'nota' => ['integer', 'max_length[2]'],
        'data_avaliacao' => ['valid_date'],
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
