<?php

namespace App\Models;

use App\Entities\RecrutamentoGoogleEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoGoogleEntity|array|null|object find($id = null)
 * @method RecrutamentoGoogleEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoGoogleEntity|array|null|object first()
 */
class RecrutamentoGoogleModel extends Model
{
    protected $table            = 'recrutamento_google';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoGoogleEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cliente',
        'cargo',
        'cidade',
        'nome',
        'data_nascimento',
        'deficiencia',
        'telefone',
        'email',
        'fonte_contratacao',
        'status',
        'data_entrevista_rh',
        'resultado_entrevista_rh',
        'data_entrevista_cliente',
        'resultado_entrevista_cliente',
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
        'cliente' => ['max_length[255]'],
        'cargo' => ['max_length[200]'],
        'cidade' => ['max_length[200]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'data_nascimento' => ['valid_date'],
        'deficiencia' => ['max_length[255]'],
        'telefone' => ['max_length[255]'],
        'email' => ['max_length[255]'],
        'fonte_contratacao' => ['max_length[200]'],
        'status' => ['max_length[200]'],
        'data_entrevista_rh' => ['max_length[200]'],
        'resultado_entrevista_rh' => ['max_length[200]'],
        'data_entrevista_cliente' => ['max_length[200]'],
        'resultado_entrevista_cliente' => ['max_length[200]'],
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
