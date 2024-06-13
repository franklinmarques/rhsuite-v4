<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaLivroAtaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaLivroAtaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaLivroAtaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaLivroAtaEntity|array|null|object first()
 */
class EducacaoInclusivaLivroAtaModel extends Model
{
    protected $table            = 'ei_livros_ata';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaLivroAtaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario_frequencia',
        'id_usuario',
        'data',
        'periodo',
        'periodo_relatorio',
        'data_inicio_periodo',
        'data_termino_periodo',
        'profissional',
        'alunos',
        'curso',
        'modulo',
        'escola',
        'atividades_realizadas',
        'dificuldades_encontradas',
        'sugestoes_observacoes',
        'id_alocado',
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
        'id_usuario_frequencia' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'periodo' => ['integer', 'max_length[1]'],
        'periodo_relatorio' => ['max_length[255]'],
        'data_inicio_periodo' => ['valid_date'],
        'data_termino_periodo' => ['valid_date'],
        'profissional' => ['max_length[255]'],
        'alunos' => ['max_length[255]'],
        'curso' => ['max_length[255]'],
        'modulo' => ['max_length[255]'],
        'escola' => ['max_length[255]'],
        'atividades_realizadas' => [],
        'dificuldades_encontradas' => [],
        'sugestoes_observacoes' => [],
        'id_alocado' => ['is_natural_no_zero', 'max_length[11]'],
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
