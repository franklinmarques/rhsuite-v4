<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaUsuarioFrequenciaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaUsuarioFrequenciaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaUsuarioFrequenciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaUsuarioFrequenciaEntity|array|null|object first()
 */
class EducacaoInclusivaUsuarioFrequenciaModel extends Model
{
    protected $table            = 'ei_usuarios_frequencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaUsuarioFrequenciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data_evento',
        'periodo_atual',
        'horario_entrada_1',
        'horario_entrada_real_1',
        'horario_saida_1',
        'horario_saida_real_1',
        'horario_entrada_2',
        'horario_entrada_real_2',
        'horario_saida_2',
        'horario_saida_real_2',
        'horario_entrada_3',
        'horario_entrada_real_3',
        'horario_saida_3',
        'horario_saida_real_3',
        'observacoes',
        'justificativa',
        'avaliacao_justificativa',
        'status_justificativa',
        'id_escola',
        'alunos',
        'status_entrada_1',
        'status_entrada_2',
        'status_entrada_3',
        'status_saida_1',
        'status_saida_2',
        'status_saida_3',
        'automatico_entrada_1',
        'automatico_saida_1',
        'automatico_entrada_2',
        'automatico_saida_2',
        'automatico_entrada_3',
        'automatico_saida_3',
        'criado_em',
        'atualizado_em',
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
        'data_evento' => ['required', 'valid_date'],
        'periodo_atual' => ['required', 'integer', 'max_length[1]'],
        'horario_entrada_1' => [],
        'horario_entrada_real_1' => ['valid_date'],
        'horario_saida_1' => [],
        'horario_saida_real_1' => ['valid_date'],
        'horario_entrada_2' => [],
        'horario_entrada_real_2' => ['valid_date'],
        'horario_saida_2' => [],
        'horario_saida_real_2' => ['valid_date'],
        'horario_entrada_3' => [],
        'horario_entrada_real_3' => ['valid_date'],
        'horario_saida_3' => [],
        'horario_saida_real_3' => ['valid_date'],
        'observacoes' => [],
        'justificativa' => [],
        'avaliacao_justificativa' => ['max_length[255]'],
        'status_justificativa' => ['integer', 'max_length[1]'],
        'id_escola' => ['is_natural_no_zero', 'max_length[11]'],
        'alunos' => ['integer', 'max_length[11]'],
        'status_entrada_1' => ['exact_length[2]'],
        'status_entrada_2' => ['exact_length[2]'],
        'status_entrada_3' => ['exact_length[2]'],
        'status_saida_1' => ['exact_length[2]'],
        'status_saida_2' => ['exact_length[2]'],
        'status_saida_3' => ['exact_length[2]'],
        'automatico_entrada_1' => ['integer', 'max_length[1]'],
        'automatico_saida_1' => ['integer', 'max_length[1]'],
        'automatico_entrada_2' => ['integer', 'max_length[1]'],
        'automatico_saida_2' => ['integer', 'max_length[1]'],
        'automatico_entrada_3' => ['integer', 'max_length[1]'],
        'automatico_saida_3' => ['integer', 'max_length[1]'],
        'criado_em' => ['valid_date'],
        'atualizado_em' => ['valid_date'],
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
