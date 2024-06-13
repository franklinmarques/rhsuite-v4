<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaApontamentoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaApontamentoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaApontamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaApontamentoEntity|array|null|object first()
 */
class EducacaoInclusivaApontamentoModel extends Model
{
    protected $table            = 'ei_apontamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaApontamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'data',
        'id_horario',
        'periodo',
        'horario_inicio',
        'status',
        'id_usuario',
        'id_alocado_sub1',
        'id_alocado_sub2',
        'horario_entrada_1',
        'horario_saida_1',
        'substituto_horario_1',
        'horario_entrada_2',
        'horario_saida_2',
        'substituto_horario_2',
        'horario_entrada_3',
        'horario_saida_3',
        'substituto_horario_3',
        'desconto',
        'desconto_1',
        'desconto_2',
        'desconto_3',
        'desconto_sub1',
        'desconto_sub2',
        'observacoes',
        'ocorrencia_cuidador_aluno',
        'ocorrencia_professor',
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
        'id_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'id_horario' => ['is_natural_no_zero', 'max_length[11]'],
        'periodo' => ['integer', 'max_length[1]'],
        'horario_inicio' => [],
        'status' => ['required', 'exact_length[2]'],
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'id_alocado_sub1' => ['is_natural_no_zero', 'max_length[11]'],
        'id_alocado_sub2' => ['is_natural_no_zero', 'max_length[11]'],
        'horario_entrada_1' => ['valid_date'],
        'horario_saida_1' => ['valid_date'],
        'substituto_horario_1' => ['integer', 'max_length[4]'],
        'horario_entrada_2' => ['valid_date'],
        'horario_saida_2' => ['valid_date'],
        'substituto_horario_2' => ['integer', 'max_length[4]'],
        'horario_entrada_3' => ['valid_date'],
        'horario_saida_3' => ['valid_date'],
        'substituto_horario_3' => ['integer', 'max_length[4]'],
        'desconto' => [],
        'desconto_1' => [],
        'desconto_2' => [],
        'desconto_3' => [],
        'desconto_sub1' => [],
        'desconto_sub2' => [],
        'observacoes' => [],
        'ocorrencia_cuidador_aluno' => [],
        'ocorrencia_professor' => [],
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
