<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaLogDesalocacaoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaLogDesalocacaoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaLogDesalocacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaLogDesalocacaoEntity|array|null|object first()
 */
class EducacaoInclusivaLogDesalocacaoModel extends Model
{
    protected $table            = 'ei_log_desalocacao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaLogDesalocacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'data',
        'id_usuario',
        'nome_usuario',
        'operacao',
        'nome_escola',
        'opcao',
        'id_alocado',
        'nome_cuidador',
        'periodo',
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
        'data' => ['required', 'valid_date'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome_usuario' => ['required', 'string', 'max_length[255]'],
        'operacao' => ['required', 'max_length[255]'],
        'nome_escola' => ['required', 'string', 'max_length[255]'],
        'opcao' => ['required', 'max_length[6]'],
        'id_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome_cuidador' => ['required', 'string', 'max_length[255]'],
        'periodo' => ['required', 'max_length[9]'],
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
