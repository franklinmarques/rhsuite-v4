<?php

namespace App\Models;

use App\Entities\RelatorioDeGestaoEntity;
use CodeIgniter\Model;

/**
 * @method RelatorioDeGestaoEntity|array|null|object find($id = null)
 * @method RelatorioDeGestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RelatorioDeGestaoEntity|array|null|object first()
 */
class RelatorioDeGestaoModel extends Model
{
    protected $table            = 'relatorios_gestao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RelatorioDeGestaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_usuario',
        'id_depto',
        'id_area',
        'id_setor',
        'mes_referencia',
        'ano_referencia',
        'data_fechamento',
        'indicadores',
        'riscos_oportunidades',
        'ocorrencias',
        'necessidades_investimentos',
        'objetivos_imediatos',
        'objetivos_futuros',
        'parecer_final',
        'observacoes',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'mes_referencia' => ['required', 'integer', 'max_length[2]'],
        'ano_referencia' => ['required', 'integer', 'max_length[4]'],
        'data_fechamento' => ['required', 'valid_date'],
        'indicadores' => [],
        'riscos_oportunidades' => [],
        'ocorrencias' => [],
        'necessidades_investimentos' => [],
        'objetivos_imediatos' => [],
        'objetivos_futuros' => [],
        'parecer_final' => [],
        'observacoes' => [],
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
