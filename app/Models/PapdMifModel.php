<?php

namespace App\Models;

use App\Entities\PapdMifEntity;
use CodeIgniter\Model;

/**
 * @method PapdMifEntity|array|null|object find($id = null)
 * @method PapdMifEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PapdMifEntity|array|null|object first()
 */
class PapdMifModel extends Model
{
    protected $table            = 'papd_mif';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PapdMifEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_paciente',
        'avaliador',
        'data_avaliacao',
        'mif',
        'observacoes',
        'alimentacao',
        'arrumacao',
        'banho',
        'vestimenta_superior',
        'vestimenta_inferior',
        'higiene_pessoal',
        'controle_vesical',
        'controle_intestinal',
        'leito_cadeira',
        'sanitario',
        'banheiro_chuveiro',
        'marcha',
        'cadeira_rodas',
        'escadas',
        'compreensao_ambas',
        'compreensao_visual',
        'expressao_verbal',
        'expressao_nao_verbal',
        'interacao_social',
        'resolucao_problemas',
        'memoria',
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
        'id_paciente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'avaliador' => ['required', 'max_length[255]'],
        'data_avaliacao' => ['required', 'valid_date'],
        'mif' => ['integer', 'max_length[3]'],
        'observacoes' => [],
        'alimentacao' => ['integer', 'max_length[1]'],
        'arrumacao' => ['integer', 'max_length[1]'],
        'banho' => ['integer', 'max_length[1]'],
        'vestimenta_superior' => ['integer', 'max_length[1]'],
        'vestimenta_inferior' => ['integer', 'max_length[1]'],
        'higiene_pessoal' => ['integer', 'max_length[1]'],
        'controle_vesical' => ['integer', 'max_length[1]'],
        'controle_intestinal' => ['integer', 'max_length[1]'],
        'leito_cadeira' => ['integer', 'max_length[1]'],
        'sanitario' => ['integer', 'max_length[1]'],
        'banheiro_chuveiro' => ['integer', 'max_length[1]'],
        'marcha' => ['integer', 'max_length[1]'],
        'cadeira_rodas' => ['integer', 'max_length[1]'],
        'escadas' => ['integer', 'max_length[1]'],
        'compreensao_ambas' => ['integer', 'max_length[1]'],
        'compreensao_visual' => ['integer', 'max_length[1]'],
        'expressao_verbal' => ['integer', 'max_length[1]'],
        'expressao_nao_verbal' => ['integer', 'max_length[1]'],
        'interacao_social' => ['integer', 'max_length[1]'],
        'resolucao_problemas' => ['integer', 'max_length[1]'],
        'memoria' => ['integer', 'max_length[1]'],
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
