<?php

namespace App\Models;

use App\Entities\RecrutamentoFormacaoAcademicaEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoFormacaoAcademicaEntity|array|null|object find($id = null)
 * @method RecrutamentoFormacaoAcademicaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoFormacaoAcademicaEntity|array|null|object first()
 */
class RecrutamentoFormacaoAcademicaModel extends Model
{
    protected $table            = 'recrutamento_formacoes_academicas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoFormacaoAcademicaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'id_escolaridade',
        'curso',
        'tipo',
        'instituicao',
        'ano_conclusao',
        'status',
        'concluido',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_escolaridade' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'curso' => ['max_length[255]'],
        'tipo' => ['exact_length[1]'],
        'instituicao' => ['required', 'max_length[255]'],
        'ano_conclusao' => ['integer', 'max_length[4]'],
        'status' => ['required', 'integer', 'max_length[1]'],
        'concluido' => ['required', 'integer', 'max_length[1]'],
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
