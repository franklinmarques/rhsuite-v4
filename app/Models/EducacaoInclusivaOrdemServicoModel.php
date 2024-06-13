<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaOrdemServicoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaOrdemServicoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaOrdemServicoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaOrdemServicoEntity|array|null|object first()
 */
class EducacaoInclusivaOrdemServicoModel extends Model
{
    protected $table            = 'ei_ordens_servico';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaOrdemServicoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_contrato',
        'nome',
        'numero_empenho',
        'ano',
        'semestre',
        'escolas_nao_cadastradas',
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
        'id_contrato' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'numero_empenho' => ['max_length[255]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'semestre' => ['required', 'integer', 'max_length[1]'],
        'escolas_nao_cadastradas' => [],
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
