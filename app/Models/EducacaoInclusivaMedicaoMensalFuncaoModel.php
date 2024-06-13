<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMedicaoMensalFuncaoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMedicaoMensalFuncaoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMedicaoMensalFuncaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMedicaoMensalFuncaoEntity|array|null|object first()
 */
class EducacaoInclusivaMedicaoMensalFuncaoModel extends Model
{
    protected $table            = 'ei_medicoes_mensais_funcoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMedicaoMensalFuncaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_medicao_mensal',
        'cargo',
        'funcao',
        'total_pessoas',
        'total_horas',
        'receita_efetuada',
        'pagamentos_efetuados',
        'resultado_monetario',
        'resultado_percentual',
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
        'id_medicao_mensal' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'cargo' => ['required', 'max_length[255]'],
        'funcao' => ['required', 'max_length[255]'],
        'total_pessoas' => ['required', 'integer', 'max_length[11]'],
        'total_horas' => ['required', 'max_length[9]'],
        'receita_efetuada' => ['required', 'decimal', 'max_length[10]'],
        'pagamentos_efetuados' => ['required', 'decimal', 'max_length[10]'],
        'resultado_monetario' => ['required', 'decimal', 'max_length[10]'],
        'resultado_percentual' => ['required', 'decimal', 'max_length[4]'],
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
