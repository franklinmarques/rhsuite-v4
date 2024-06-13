<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaAlunoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaAlunoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaAlunoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaAlunoEntity|array|null|object first()
 */
class EducacaoInclusivaAlunoModel extends Model
{
    protected $table            = 'ei_alunos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaAlunoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_escola',
        'endereco',
        'numero',
        'complemento',
        'municipio',
        'telefone',
        'contato',
        'email',
        'cep',
        'hipotese_diagnostica',
        'nome_responsavel',
        'observacoes',
        'data_matricula',
        'data_afastamento',
        'data_desligamento',
        'status',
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
        'nome' => ['required', 'string', 'max_length[100]'],
        'id_escola' => ['is_natural_no_zero', 'max_length[11]'],
        'endereco' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'municipio' => ['max_length[100]'],
        'telefone' => ['max_length[50]'],
        'contato' => ['max_length[255]'],
        'email' => ['max_length[255]'],
        'cep' => ['max_length[20]'],
        'hipotese_diagnostica' => ['max_length[255]'],
        'nome_responsavel' => ['string', 'max_length[100]'],
        'observacoes' => [],
        'data_matricula' => ['valid_date'],
        'data_afastamento' => ['valid_date'],
        'data_desligamento' => ['valid_date'],
        'status' => ['required', 'exact_length[1]'],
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
