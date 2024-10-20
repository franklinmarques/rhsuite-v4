<?php

namespace App\Models;

use App\Entities\RequisicaoDePessoalBancoGoogleEntity;
use CodeIgniter\Model;

/**
 * @method RequisicaoDePessoalBancoGoogleEntity|array|null|object find($id = null)
 * @method RequisicaoDePessoalBancoGoogleEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RequisicaoDePessoalBancoGoogleEntity|array|null|object first()
 */
class RequisicaoDePessoalBancoGoogleModel extends Model
{
    protected $table            = 'requisicoes_pessoal_banco_google';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RequisicaoDePessoalBancoGoogleEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_requisicao',
        'cliente',
        'nome_candidato',
        'cargo',
        'cidade',
        'deficiencia',
        'telefone',
        'fonte_contratacao',
        'data_captacao',
        'data_entrevista_rh',
        'resultado_entrevista_rh',
        'data_entrevista_cliente',
        'resultado_entrevista_cliente',
        'status',
        'observacoes',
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
        'id_requisicao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'cliente' => ['required', 'integer', 'max_length[11]'],
        'nome_candidato' => ['required', 'string', 'max_length[255]'],
        'cargo' => ['required', 'integer', 'max_length[11]'],
        'cidade' => ['required', 'integer', 'max_length[11]'],
        'deficiencia' => ['integer', 'max_length[11]'],
        'telefone' => ['max_length[50]'],
        'fonte_contratacao' => ['integer', 'max_length[11]'],
        'data_captacao' => ['valid_date'],
        'data_entrevista_rh' => ['valid_date'],
        'resultado_entrevista_rh' => ['integer', 'max_length[11]'],
        'data_entrevista_cliente' => ['valid_date'],
        'resultado_entrevista_cliente' => ['integer', 'max_length[11]'],
        'status' => ['integer', 'max_length[11]'],
        'observacoes' => [],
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
